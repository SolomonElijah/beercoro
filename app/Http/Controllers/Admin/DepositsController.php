<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Jobs\SendEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepositsController extends Controller
{
    public function index(Request $request)
    {
        $deposits = Deposit::with('user', 'cryptoWallet')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()->paginate(20);

        return view('admin.deposits.index', compact('deposits'));
    }

    public function show(Deposit $deposit)
    {
        $deposit->load('user', 'cryptoWallet');
        return view('admin.deposits.show', compact('deposit'));
    }

    public function approve(Request $request, Deposit $deposit)
    {
        if (!$deposit->isPending()) {
            return back()->with('error', 'Deposit is not pending.');
        }

        $deposit->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::guard('admin')->id(),
            'admin_note'  => $request->note,
        ]);

        // Credit income wallet
        $deposit->user->creditWallet('income', (float)$deposit->amount_usd, 'deposit', $deposit);

        dispatch(new SendEmailNotification($deposit->user, 'deposit_approved', [
            'amount'    => $deposit->amount_usd,
            'reference' => $deposit->reference,
        ]))->onQueue('emails');

        return back()->with('success', 'Deposit approved and wallet credited.');
    }

    public function reject(Request $request, Deposit $deposit)
    {
        $request->validate(['note' => ['required', 'string']]);

        $deposit->update([
            'status'     => 'rejected',
            'admin_note' => $request->note,
            'approved_by' => Auth::guard('admin')->id(),
        ]);

        dispatch(new SendEmailNotification($deposit->user, 'deposit_rejected', [
            'amount' => $deposit->amount_usd,
            'note'   => $request->note,
        ]))->onQueue('emails');

        return back()->with('success', 'Deposit rejected.');
    }
}
