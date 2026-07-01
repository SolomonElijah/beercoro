<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CryptoWallet;
use App\Models\Deposit;
use App\Jobs\SendEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DepositController extends Controller
{
    public function index()
    {
        $deposits = Auth::user()->deposits()->with('cryptoWallet')->latest()->paginate(10);
        return view('user.deposits.index', compact('deposits'));
    }

    public function create()
    {
        $wallets = CryptoWallet::forDeposit();
        if ($wallets->isEmpty()) {
            return back()->with('error', 'No payment methods available. Please contact support.');
        }
        return view('user.deposits.create', compact('wallets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'crypto_wallet_id' => ['required', 'exists:crypto_wallets,id'],
            'amount_usd'       => ['required', 'numeric', 'min:1'],
            'proof_image'      => ['required', 'image', 'max:5120'],
            'tx_hash'          => ['nullable', 'string', 'max:255'],
        ]);

        $wallet = CryptoWallet::findOrFail($request->crypto_wallet_id);
        if (!$wallet->for_deposit) abort(403);

        $path = $request->file('proof_image')->store('proofs', 'public');

        $deposit = Deposit::create([
            'user_id'         => Auth::id(),
            'crypto_wallet_id' => $wallet->id,
            'amount_usd'      => $request->amount_usd,
            'crypto_symbol'   => $wallet->symbol,
            'proof_image'     => $path,
            'tx_hash'         => $request->tx_hash,
            'status'          => 'pending',
        ]);

        $user = Auth::user();

        dispatch(new SendEmailNotification($user, 'deposit_submitted', [
            'amount'    => $request->amount_usd,
            'crypto'    => $wallet->symbol,
            'reference' => $deposit->reference,
        ]))->onQueue('emails');

        dispatch(new SendEmailNotification(null, 'admin_deposit_alert', [
            'user'      => $user->name,
            'amount'    => $request->amount_usd,
            'crypto'    => $wallet->symbol,
            'reference' => $deposit->reference,
        ]))->onQueue('emails');

        return redirect()->route('deposits.index')
            ->with('success', 'Deposit submitted! Awaiting admin approval (usually within 1-24 hours).');
    }

    public function show(Deposit $deposit)
    {
        if ($deposit->user_id !== Auth::id()) abort(403);
        return view('user.deposits.show', compact('deposit'));
    }
}
