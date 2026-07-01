<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\GatePayment;
use App\Services\WithdrawalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalsController extends Controller
{
    public function __construct(private WithdrawalService $service) {}

    public function index(Request $request)
    {
        $withdrawals = Withdrawal::with('user')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()->paginate(20);

        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    public function show(Withdrawal $withdrawal)
    {
        $withdrawal->load('user', 'gatePayments.gate');
        return view('admin.withdrawals.show', compact('withdrawal'));
    }

    public function approve(Request $request, Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'Withdrawal is not in pending state.');
        }
        $this->service->approveWithdrawal($withdrawal, Auth::guard('admin')->id());
        return back()->with('success', 'Withdrawal approved and marked as paid.');
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $request->validate(['note' => ['required', 'string']]);
        $this->service->rejectWithdrawal($withdrawal, $request->note, Auth::guard('admin')->id());
        return back()->with('success', 'Withdrawal rejected and funds refunded.');
    }

    public function approveGatePayment(GatePayment $gatePayment)
    {
        $this->service->approveGatePayment($gatePayment);
        return back()->with('success', 'Gate payment approved. Authorization code generated and emailed to user.');
    }

    public function rejectGatePayment(Request $request, GatePayment $gatePayment)
    {
        $gatePayment->update(['status' => 'rejected']);
        return back()->with('success', 'Gate payment rejected.');
    }

    /** Admin manually generates + sends a code (no proof required). */
    public function sendGateCode(Request $request, GatePayment $gatePayment)
    {
        $code = $this->service->generateGateCode($gatePayment);
        return back()->with('success', "Authorization code {$code} generated and sent to {$gatePayment->user->email}.");
    }
}
