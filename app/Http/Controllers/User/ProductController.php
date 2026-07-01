<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Deposit;
use App\Models\UserPackage;
use App\Jobs\SendEmailNotification;
use App\Services\ReferralService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $packages       = Package::where('is_active', true)->orderBy('sort_order')->get();
        $userPackages   = Auth::user()->activePackages()->with('package')->get();

        return view('user.products.index', compact('packages', 'userPackages'));
    }

    public function buy(Package $package)
    {
        if (!$package->is_active) abort(404);

        return view('user.products.buy', compact('package'));
    }

    public function confirmBuy(Request $request, Package $package, ReferralService $referralService)
    {
        $request->validate([
            'deposit_id' => ['required', 'exists:deposits,id'],
        ]);

        $deposit = Deposit::where('id', $request->deposit_id)
            ->where('user_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();

        // Check deposit covers package price
        if ((float)$deposit->amount_usd < (float)$package->price_usd) {
            return back()->withErrors(['deposit_id' => 'This deposit does not cover the package price.']);
        }

        $userPackage = DB::transaction(function () use ($package, $deposit, $referralService) {
            $user = Auth::user();
            $purchasedAt = now();
            $expiresAt   = $purchasedAt->copy()->addDays($package->validity_days);

            $userPackage = UserPackage::create([
                'user_id'          => $user->id,
                'package_id'       => $package->id,
                'deposit_id'       => $deposit->id,
                'price_paid_usd'   => $package->price_usd,
                'daily_income_usd' => $package->daily_income_usd,
                'validity_days'    => $package->validity_days,
                'days_remaining'   => $package->validity_days,
                'total_income_usd' => $package->total_income_usd,
                'purchased_at'     => $purchasedAt,
                'expires_at'       => $expiresAt,
            ]);

            // Process referral commission
            $referralService->processPackagePurchaseReferral($userPackage);

            // Email
            dispatch(new SendEmailNotification($user, 'package_purchased', [
                'package_name' => $package->name,
                'price'        => $package->price_usd,
                'expires_at'   => $expiresAt->format('M d, Y'),
            ]))->onQueue('emails');

            dispatch(new SendEmailNotification(null, 'admin_package_alert', [
                'user'         => $user->name,
                'package_name' => $package->name,
                'price'        => $package->price_usd,
            ]))->onQueue('emails');

            return $userPackage;
        });

        return redirect()->route('products.index')
            ->with('success', "Successfully purchased {$package->name}! Daily income starts within 24 hours.");
    }
}
