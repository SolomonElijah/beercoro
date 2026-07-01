<?php

namespace App\Services;

use App\Models\UserPackage;
use App\Models\DailyIncomeLog;
use App\Models\User;
use App\Jobs\SendEmailNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IncomeService
{
    public function processAllDailyIncome(): array
    {
        $results = ['credited' => 0, 'skipped' => 0, 'expired' => 0, 'errors' => 0];

        $packages = UserPackage::where('is_active', true)
            ->where('days_remaining', '>', 0)
            ->with('user')
            ->get();

        foreach ($packages as $package) {
            try {
                $result = $this->processSinglePackage($package);
                $results[$result]++;
            } catch (\Exception $e) {
                Log::error("Daily income error for package {$package->id}: " . $e->getMessage());
                $results['errors']++;
            }
        }

        return $results;
    }

    public function processSinglePackage(UserPackage $package): string
    {
        // Already credited today
        if ($package->hasEarnedTodayAlready()) {
            return 'skipped';
        }

        // Check if expired
        if ($package->expires_at->isPast()) {
            $package->update(['is_active' => false, 'days_remaining' => 0]);
            return 'expired';
        }

        DB::transaction(function () use ($package) {
            $amount = (float) $package->daily_income_usd;
            $user   = $package->user;

            // Log the income
            DailyIncomeLog::create([
                'user_id'         => $user->id,
                'user_package_id' => $package->id,
                'amount_usd'      => $amount,
                'income_date'     => today(),
            ]);

            // Credit wallet
            $user->creditWallet('income', $amount, 'daily_income', $package);

            // Update package
            $package->decrement('days_remaining');
            $package->increment('total_earned_usd', $amount);
            $package->update(['last_income_at' => now()]);

            // Mark expired if done
            if ($package->fresh()->days_remaining <= 0) {
                $package->update(['is_active' => false]);
            }

            // Queue email
            dispatch(new SendEmailNotification($user, 'daily_income', [
                'amount'       => $amount,
                'package_name' => $package->package->name ?? 'Package',
            ]))->onQueue('emails');
        });

        return 'credited';
    }
}
