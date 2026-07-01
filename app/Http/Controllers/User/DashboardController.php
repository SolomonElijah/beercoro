<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load(['activePackages.package', 'deposits' => fn($q) => $q->latest()->take(5)]);

        return view('user.dashboard.index', [
            'user'          => $user,
            'notice'        => AdminSetting::get('notice_text'),
            'totalProducts' => $user->packages()->count(),
            'totalBenefit'  => $user->total_earned,
        ]);
    }
}
