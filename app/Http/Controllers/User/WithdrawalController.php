<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CryptoWallet;
use App\Models\GateAuthorization;
use App\Models\Withdrawal;
use App\Models\WithdrawalGate;
use App\Services\WithdrawalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{
    public function __construct(private WithdrawalService $service) {}

    public function index()
    {
        $user        = Auth::user();
        $withdrawals = $user->withdrawals()->latest()->paginate(10);
        $gateStatus  = GateAuthorization::statusForUser($user->id);

        return view('user.withdrawals.index', compact('withdrawals', 'user', 'gateStatus'));
    }

    public function create()
    {
        $user         = Auth::user();
        $wallets      = CryptoWallet::forWithdrawal();
        $adminWallets = CryptoWallet::forDeposit();
        $gateStatus   = GateAuthorization::statusForUser($user->id);

        return view('user.withdrawals.create', compact('user', 'wallets', 'adminWallets', 'gateStatus'));
    }

    public function store(Request $request)
    {
        $user       = Auth::user();
        $gateStatus = GateAuthorization::statusForUser($user->id);

        // Block if gates are not all cleared
        if (!$gateStatus->all_cleared) {
            return back()->withErrors(['gate' => 'Please complete all required gate authorizations before withdrawing.']);
        }

        $request->validate([
            'wallet_type'    => ['required', 'in:income,referral'],
            'amount_usd'     => ['required', 'numeric', 'min:0.01'],
            'crypto_symbol'  => ['required', 'string'],
            'crypto_address' => ['required', 'string'],
        ]);

        $result = $this->service->initiateWithdrawal(
            $user,
            $request->only('wallet_type', 'amount_usd', 'crypto_symbol', 'crypto_address'),
            $gateStatus->auths  // pass approved authorizations to link them
        );

        if (!$result['success']) {
            return back()->withErrors(['amount_usd' => $result['message']]);
        }

        return redirect()->route('withdrawals.index')
            ->with('success', 'Withdrawal request submitted successfully! Awaiting admin processing.');
    }

    // Legacy gates page — kept for existing gate_pending withdrawals
    public function gates(Withdrawal $withdrawal)
    {
        if ($withdrawal->user_id !== Auth::id()) abort(403);
        $gates   = WithdrawalGate::whereIn('gate_type', $withdrawal->gates_required ?? [])->get();
        $cleared = $withdrawal->gates_cleared ?? [];
        $wallets = CryptoWallet::forDeposit();
        return view('user.withdrawals.gates', compact('withdrawal', 'gates', 'cleared', 'wallets'));
    }

    public function submitGate(Request $request, Withdrawal $withdrawal, WithdrawalGate $gate)
    {
        if ($withdrawal->user_id !== Auth::id()) abort(403);
        $request->validate(['proof_image' => ['required', 'image', 'max:5120']]);
        $path = $request->file('proof_image')->store('gate_proofs', 'public');
        app(\App\Services\WithdrawalService::class)->submitGatePayment($withdrawal, $gate, $path);
        return back()->with('success', "Payment proof submitted for {$gate->label}.");
    }
}
