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

        $bank = [
            'name'           => setting('bank_name'),
            'account_name'   => setting('bank_account_name'),
            'account_number' => setting('bank_account_number'),
            'routing_number' => setting('bank_routing_number'),
            'instructions'   => setting('bank_instructions'),
        ];
        $bankEnabled = setting('bank_transfer_enabled') && filled($bank['account_number']);

        $paypalEmail        = setting('paypal_email');
        $paypalInstructions = setting('paypal_instructions');
        $paypalEnabled      = setting('paypal_enabled') && filled($paypalEmail);

        if ($wallets->isEmpty() && !$bankEnabled && !$paypalEnabled) {
            return back()->with('error', 'No payment methods available. Please contact support.');
        }

        return view('user.deposits.create', compact(
            'wallets', 'bank', 'bankEnabled', 'paypalEmail', 'paypalInstructions', 'paypalEnabled'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method'   => ['required', 'in:crypto,bank,paypal'],
            'crypto_wallet_id' => ['required_if:payment_method,crypto', 'nullable', 'exists:crypto_wallets,id'],
            'amount_usd'       => ['required', 'numeric', 'min:1'],
            'proof_image'      => ['required', 'image', 'max:5120'],
            'tx_hash'          => ['nullable', 'string', 'max:255'],
        ]);

        $method = $request->input('payment_method');

        $data = [
            'user_id'     => Auth::id(),
            'method'      => $method,
            'amount_usd'  => $request->amount_usd,
            'proof_image' => $request->file('proof_image')->store('proofs', 'public'),
            'tx_hash'     => $request->tx_hash,
            'status'      => 'pending',
        ];

        $methodLabel = match ($method) {
            'bank'   => 'Bank Transfer',
            'paypal' => 'PayPal',
            default  => null,
        };

        if ($method === 'crypto') {
            $wallet = CryptoWallet::findOrFail($request->crypto_wallet_id);
            if (!$wallet->for_deposit) abort(403);
            $data['crypto_wallet_id'] = $wallet->id;
            $data['crypto_symbol']    = $wallet->symbol;
            $methodLabel = $wallet->symbol;
        } elseif ($method === 'bank') {
            if (!setting('bank_transfer_enabled') || !filled(setting('bank_account_number'))) abort(403);
        } elseif ($method === 'paypal') {
            if (!setting('paypal_enabled') || !filled(setting('paypal_email'))) abort(403);
        }

        $deposit = Deposit::create($data);

        $user = Auth::user();

        dispatch(new SendEmailNotification($user, 'deposit_submitted', [
            'amount'    => $request->amount_usd,
            'crypto'    => $methodLabel,
            'reference' => $deposit->reference,
        ]))->onQueue('emails');

        dispatch(new SendEmailNotification(null, 'admin_deposit_alert', [
            'user'      => $user->name,
            'amount'    => $request->amount_usd,
            'crypto'    => $methodLabel,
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
