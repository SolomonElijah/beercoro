<?php

namespace App\Services;

use App\Models\User;
use App\Models\Withdrawal;
use App\Models\WithdrawalGate;
use App\Models\GatePayment;
use App\Models\GateAuthorization;
use App\Jobs\SendEmailNotification;
use Illuminate\Support\Facades\DB;

class WithdrawalService
{
    /**
     * @param \Illuminate\Support\Collection $gateAuths  approved GateAuthorization records keyed by gate_id
     */
    public function initiateWithdrawal(User $user, array $data, $gateAuths = null): array
    {
        $walletType = $data['wallet_type'];
        $amount     = (float) $data['amount_usd'];

        // Check balance
        $balance = $walletType === 'referral' ? $user->referral_wallet : $user->income_wallet;
        if ($amount > $balance) {
            return ['success' => false, 'message' => 'Insufficient balance.'];
        }

        // Check referral lock
        if ($walletType === 'referral' && !$user->canWithdrawReferral()) {
            $needed = (int) setting('referral_unlock_count', 5);
            return ['success' => false, 'message' => "You need {$needed} successful referrals to withdraw referral earnings."];
        }

        // Get active gates
        $gates   = WithdrawalGate::activeGates();
        $gateIds = $gates->pluck('gate_type')->toArray();

        // If there are gates, proofs are submitted upfront — status starts as gate_pending
        $status = empty($gateIds) ? 'pending' : 'gate_pending';

        $withdrawal = DB::transaction(function () use ($user, $data, $amount, $walletType, $gateIds, $status, $gateAuths) {
            $user->debitWallet($walletType, $amount, 'withdrawal', null);

            $withdrawal = Withdrawal::create([
                'user_id'        => $user->id,
                'wallet_type'    => $walletType,
                'amount_usd'     => $amount,
                'crypto_symbol'  => $data['crypto_symbol'],
                'crypto_address' => $data['crypto_address'],
                'status'         => 'pending', // gates are pre-cleared before submission
                'gates_required' => $gateIds,
                'gates_cleared'  => $gateIds,  // all cleared via pre-authorization
            ]);

            // Link & consume the pre-authorizations
            if ($gateAuths) {
                foreach ($gateAuths as $auth) {
                    $auth->update(['withdrawal_id' => $withdrawal->id, 'status' => 'used']);
                }
            }

            return $withdrawal;
        });

        // Notify user & admin
        dispatch(new SendEmailNotification($user, 'withdrawal_requested', [
            'amount'    => $amount,
            'reference' => $withdrawal->reference,
        ]));

        dispatch(new SendEmailNotification(null, 'admin_withdrawal_alert', [
            'user'      => $user->name,
            'amount'    => $amount,
            'reference' => $withdrawal->reference,
        ]));

        return [
            'success'    => true,
            'withdrawal' => $withdrawal,
        ];
    }

    public function submitGatePayment(Withdrawal $withdrawal, WithdrawalGate $gate, string $proofPath): array
    {
        GatePayment::create([
            'user_id'       => $withdrawal->user_id,
            'withdrawal_id' => $withdrawal->id,
            'gate_id'       => $gate->id,
            'amount_usd'    => $gate->amount_usd,
            'proof_image'   => $proofPath,
            'status'        => 'pending',
        ]);

        return ['success' => true, 'message' => 'Gate payment proof submitted. Awaiting admin review.'];
    }

    public function approveGatePayment(GatePayment $gatePayment): void
    {
        $gate         = $gatePayment->gate;
        $requiresCode = $gate && $gate->requires_code;
        $code         = $requiresCode ? GatePayment::generateCode() : null;

        DB::transaction(function () use ($gatePayment, $code) {
            $gatePayment->update([
                'status'             => 'approved',
                'approved_at'        => now(),
                'authorization_code' => $code,
            ]);

            $withdrawal = $gatePayment->withdrawal;
            $cleared    = $withdrawal->gates_cleared ?? [];
            $cleared[]  = $gatePayment->gate->gate_type;
            $withdrawal->update(['gates_cleared' => array_unique($cleared)]);

            if ($withdrawal->hasAllGatesCleared()) {
                $withdrawal->update(['status' => 'pending']);
            }
        });

        // Only email an authorization code if this gate type requires one
        if ($requiresCode && $code) {
            dispatch(new SendEmailNotification($gatePayment->user, 'gate_authorization', [
                'gate_label' => $gate->label,
                'code'       => $code,
                'amount'     => $gatePayment->amount_usd,
                'reference'  => $gatePayment->withdrawal->reference,
            ]));
        }
    }

    /** Admin manually generates & sends a code — only valid for gates that require_code. */
    public function generateGateCode(GatePayment $gatePayment): string
    {
        $code = GatePayment::generateCode();
        $gatePayment->update(['authorization_code' => $code]);

        dispatch(new SendEmailNotification($gatePayment->user, 'gate_authorization', [
            'gate_label' => $gatePayment->gate->label ?? 'Gate Fee',
            'code'       => $code,
            'amount'     => $gatePayment->amount_usd,
            'reference'  => $gatePayment->withdrawal->reference,
        ]));

        return $code;
    }

    public function approveWithdrawal(Withdrawal $withdrawal, int $adminId): void
    {
        $withdrawal->update([
            'status'      => 'paid',
            'approved_at' => now(),
            'paid_at'     => now(),
            'approved_by' => $adminId,
        ]);

        dispatch(new SendEmailNotification($withdrawal->user, 'withdrawal_approved', [
            'amount'    => $withdrawal->amount_usd,
            'reference' => $withdrawal->reference,
        ]))->onQueue('emails');
    }

    public function rejectWithdrawal(Withdrawal $withdrawal, string $note, int $adminId): void
    {
        DB::transaction(function () use ($withdrawal, $note, $adminId) {
            // Refund wallet
            $withdrawal->user->creditWallet(
                $withdrawal->wallet_type,
                (float) $withdrawal->amount_usd,
                'withdrawal_refund',
                $withdrawal
            );

            $withdrawal->update([
                'status'     => 'rejected',
                'admin_note' => $note,
                'approved_by' => $adminId,
            ]);
        });

        dispatch(new SendEmailNotification($withdrawal->user, 'withdrawal_rejected', [
            'amount' => $withdrawal->amount_usd,
            'note'   => $note,
        ]))->onQueue('emails');
    }
}
