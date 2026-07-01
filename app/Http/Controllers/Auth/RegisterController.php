<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\User;
use App\Jobs\SendEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showForm(Request $request)
    {
        $currencies = Currency::where('is_active', true)->orderByDesc('is_default')->orderBy('code')->get();

        return view('auth.register', [
            'ref'        => $request->query('ref'),
            'currencies' => $currencies,
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'email'              => ['required', 'email', 'unique:users'],
            'phone'              => ['nullable', 'string', 'max:20'],
            'password'           => ['required', 'confirmed', Password::min(8)],
            'preferred_currency' => ['nullable', 'string', 'exists:currencies,code'],
        ]);

        $referredBy = null;
        if ($request->ref) {
            $referrer   = User::where('referral_code', $request->ref)->first();
            $referredBy = $referrer?->id;
        }

        // Default to the platform's default currency if none selected
        $currency = $request->preferred_currency
            ?? Currency::where('is_default', true)->value('code')
            ?? 'USD';

        $user = User::create([
            'name'               => $request->name,
            'email'              => $request->email,
            'phone'              => $request->phone,
            'password'           => Hash::make($request->password),
            'referred_by'        => $referredBy,
            'preferred_currency' => $currency,
        ]);

        $user->assignRole('user');

        Auth::login($user);

        dispatch(new SendEmailNotification($user, 'welcome', []))->onQueue('emails');

        return redirect()->route('dashboard')->with('success', 'Welcome! Your account has been created.');
    }
}
