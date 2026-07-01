<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GateAuthorization;
use App\Jobs\SendEmailNotification;
use Illuminate\Http\Request;

class GateAuthorizationsController extends Controller
{
    public function index(Request $request)
    {
        $auths = GateAuthorization::with(['user', 'gate'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(25);

        return view('admin.gate-authorizations.index', compact('auths'));
    }

    public function approve(GateAuthorization $gateAuthorization)
    {
        $gate         = $gateAuthorization->gate;
        $requiresCode = $gate && $gate->requires_code;
        $code         = $requiresCode ? GateAuthorization::generateCode() : null;

        $gateAuthorization->update([
            'status'             => 'approved',
            'authorization_code' => $code,
            'expires_at'         => now()->addDays(30),
        ]);

        if ($requiresCode && $code) {
            dispatch(new SendEmailNotification($gateAuthorization->user, 'gate_authorization', [
                'gate_label' => $gate->label,
                'code'       => $code,
                'amount'     => $gateAuthorization->gate->amount_usd ?? 0,
                'reference'  => 'Pre-Authorization',
            ]));
            return back()->with('success', "Approved. Code {$code} sent to {$gateAuthorization->user->email}.");
        }

        return back()->with('success', 'Gate fee approved. User can now proceed with withdrawal.');
    }

    public function reject(Request $request, GateAuthorization $gateAuthorization)
    {
        $request->validate(['note' => ['required', 'string']]);
        $gateAuthorization->update(['status' => 'rejected', 'admin_note' => $request->note]);
        return back()->with('success', 'Gate authorization rejected.');
    }

    public function destroy(GateAuthorization $gateAuthorization)
    {
        $gateAuthorization->delete();
        return back()->with('success', 'Gate authorization record deleted.');
    }

    public function sendCode(GateAuthorization $gateAuthorization)
    {
        $code = GateAuthorization::generateCode();
        $gateAuthorization->update(['authorization_code' => $code]);

        dispatch(new SendEmailNotification($gateAuthorization->user, 'gate_authorization', [
            'gate_label' => $gateAuthorization->gate->label ?? 'Gate Fee',
            'code'       => $code,
            'amount'     => $gateAuthorization->gate->amount_usd ?? 0,
            'reference'  => 'Pre-Authorization',
        ]));

        return back()->with('success', "New code {$code} sent to {$gateAuthorization->user->email}.");
    }
}
