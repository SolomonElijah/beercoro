<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $users = User::role('user')
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%"))
            ->withCount(['packages', 'deposits', 'referrals'])
            ->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'password' => ['required', Password::min(8)],
            'ref'      => ['nullable', 'string', 'exists:users,referral_code'],
        ]);

        $referrer = null;
        if ($request->ref) {
            $referrer = User::where('referral_code', $request->ref)->first();
        }

        $user = User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'password'   => Hash::make($request->password),
            'referred_by'=> $referrer?->id,
            'is_active'  => true,
        ]);

        $user->assignRole('user');

        return redirect(route('admin.users.show', $user))->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->load(['packages.package', 'deposits', 'withdrawals', 'referrals', 'transactions' => fn($q) => $q->latest()->take(20)]);
        return view('admin.users.show', compact('user'));
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated.');
    }

    public function adjustWallet(Request $request, User $user)
    {
        $request->validate([
            'wallet' => ['required', 'in:income,referral'],
            'type'   => ['required', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'note'   => ['nullable', 'string'],
        ]);

        if ($request->type === 'credit') {
            $user->creditWallet($request->wallet, $request->amount, 'admin_credit');
        } else {
            $success = $user->debitWallet($request->wallet, $request->amount, 'admin_debit');
            if (!$success) {
                return back()->withErrors(['amount' => 'Insufficient balance in this wallet.']);
            }
        }

        return back()->with('success', 'Wallet adjusted successfully.');
    }
}
