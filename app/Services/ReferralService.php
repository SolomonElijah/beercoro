<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserPackage;
use App\Models\ReferralCommission;
use App\Models\AdminSetting;
use App\Jobs\SendEmailNotification;
use Illuminate\Support\Facades\DB;

class ReferralService
{
    public function processPackagePurchaseReferral(UserPackage $userPackage): void
    {
        $buyer = $userPackage->user;

        if (!$buyer->referred_by) return;

        $referrer = User::find($buyer->referred_by);
        if (!$referrer) return;

        // Already have a commission for this user's first purchase from this referrer?
        $alreadyCommissioned = ReferralCommission::where('referrer_id', $referrer->id)
            ->where('referred_user_id', $buyer->id)
            ->exists();

        if ($alreadyCommissioned) return;

        DB::transaction(function () use ($referrer, $buyer, $userPackage) {
            $commissionUsd = AdminSetting::getFloat('referral_commission_usd', 3.00);

            ReferralCommission::create([
                'referrer_id'      => $referrer->id,
                'referred_user_id' => $buyer->id,
                'user_package_id'  => $userPackage->id,
                'amount_usd'       => $commissionUsd,
                'status'           => 'credited',
                'credited_at'      => now(),
            ]);

            // Credit referral wallet
            $referrer->creditWallet('referral', $commissionUsd, 'referral_commission', $userPackage);

            // Increment successful referrals count
            $referrer->increment('successful_referrals');

            dispatch(new SendEmailNotification($referrer, 'referral_commission', [
                'referred_name' => $buyer->name,
                'amount'        => $commissionUsd,
            ]))->onQueue('emails');
        });
    }

    public function getTeamData(User $user): array
    {
        $referrals = User::where('referred_by', $user->id)
            ->with(['packages' => fn($q) => $q->select('id', 'user_id', 'package_id', 'purchased_at')])
            ->get();

        $unlockCount = (int) AdminSetting::get('referral_unlock_count', 5);

        return [
            'referral_code'         => $user->referral_code,
            'referral_link'         => $user->referral_link,
            'total_invited'         => $referrals->count(),
            'successful_referrals'  => $user->successful_referrals,
            'unlock_count'          => $unlockCount,
            'can_withdraw'          => $user->successful_referrals >= $unlockCount,
            'referrals'             => $referrals->map(fn($r) => [
                'name'      => $r->name,
                'joined_at' => $r->created_at->format('M d, Y'),
                'purchased' => $r->packages->isNotEmpty(),
            ]),
            'commissions'           => $user->referralCommissions()->with('referredUser')->latest()->take(20)->get(),
            'total_earned'          => $user->referralCommissions()->sum('amount_usd'),
        ];
    }
}
