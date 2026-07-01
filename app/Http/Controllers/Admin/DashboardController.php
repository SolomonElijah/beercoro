<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\UserPackage;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'       => User::role('user')->count(),
            'total_deposits'    => Deposit::where('status', 'approved')->sum('amount_usd'),
            'pending_deposits'  => Deposit::where('status', 'pending')->count(),
            'pending_withdrawals' => Withdrawal::whereIn('status', ['pending', 'gate_pending'])->count(),
            'total_packages'    => UserPackage::count(),
            'active_packages'   => UserPackage::where('is_active', true)->count(),
            'total_income_paid' => Transaction::where('type', 'daily_income')->sum('amount_usd'),
            'total_referrals'   => Transaction::where('type', 'referral_commission')->sum('amount_usd'),
        ];

        $recentDeposits = Deposit::with('user', 'cryptoWallet')
            ->where('status', 'pending')->latest()->take(5)->get();

        $recentWithdrawals = Withdrawal::with('user')
            ->whereIn('status', ['pending', 'gate_pending'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentDeposits', 'recentWithdrawals'));
    }
}
