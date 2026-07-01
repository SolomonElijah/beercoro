<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\GateAuthorization;
use App\Models\WithdrawalGate;
use App\Jobs\SendEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GateAuthController extends Controller
{
    /** Submit fee proofs for all active gates (modal step 1) */
    public function submit(Request $request)
    {
        $gates = WithdrawalGate::activeGates();
        $user  = Auth::user();

        $rules = [];
        foreach ($gates as $gate) {
            // Only require proof if not already submitted/approved
            $existing = GateAuthorization::where('user_id', $user->id)
                ->where('gate_id', $gate->id)
                ->whereIn('status', ['pending', 'approved'])
                ->whereNull('withdrawal_id')
                ->first();

            if (!$existing) {
                $rules["proof_{$gate->id}"] = ['required', 'image', 'max:5120'];
            }
        }

        if (empty($rules)) {
            return back()->with('info', 'All fee proofs already submitted.');
        }

        $request->validate($rules, array_combine(
            array_map(fn($k) => "$k.required", array_keys($rules)),
            $gates->filter(fn($g) => isset($rules["proof_{$g->id}"]))
                  ->map(fn($g) => "Payment proof for \"{$g->label}\" is required.")
                  ->values()->all()
        ));

        $submittedGates = [];
        foreach ($gates as $gate) {
            $field = "proof_{$gate->id}";
            if (!$request->hasFile($field)) continue;

            GateAuthorization::create([
                'user_id'     => $user->id,
                'gate_id'     => $gate->id,
                'proof_image' => $request->file($field)->store('gate_proofs', 'public'),
                'status'      => 'pending',
            ]);

            $submittedGates[] = $gate->label;
        }

        // Notify admin
        dispatch(new SendEmailNotification(null, 'admin_gate_auth_alert', [
            'user_name'       => $user->name,
            'user_email'      => $user->email,
            'gates_submitted' => implode(', ', $submittedGates),
        ]));

        return back()->with('gate_proofs_submitted', true);
    }

    /** Verify entered codes (modal step 2) */
    public function verifyCode(Request $request)
    {
        $user  = Auth::user();
        $gates = WithdrawalGate::activeGates()->where('requires_code', true);

        $errors = [];
        foreach ($gates as $gate) {
            $enteredCode = strtoupper(trim($request->input("code_{$gate->id}", '')));
            if (!$enteredCode) {
                $errors["code_{$gate->id}"] = "Authorization code for \"{$gate->label}\" is required.";
                continue;
            }

            $auth = GateAuthorization::where('user_id', $user->id)
                ->where('gate_id', $gate->id)
                ->where('status', 'approved')
                ->where('authorization_code', $enteredCode)
                ->whereNull('withdrawal_id')
                ->whereNull('code_verified_at')
                ->first();

            if (!$auth) {
                $errors["code_{$gate->id}"] = "Invalid or already used code for \"{$gate->label}\".";
            } else {
                $auth->update(['code_verified_at' => now()]);
            }
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->with('show_code_modal', true);
        }

        return back()->with('codes_verified', true);
    }
}
