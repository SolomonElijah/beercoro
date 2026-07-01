<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Currency;

class ProfileController extends Controller
{
    public function index()
    {
        $user        = Auth::user();
        $currencies  = Currency::where('is_active', true)->orderBy('code')->get();
        $transactions = $user->transactions()->latest()->paginate(15);

        return view('user.profile.index', compact('user', 'currencies', 'transactions'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'preferred_currency' => ['required', 'string', 'exists:currencies,code'],
        ]);

        $user->update($request->only('name', 'phone', 'preferred_currency'));

        return back()->with('success', 'Profile updated.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', 'min:8'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }
}
