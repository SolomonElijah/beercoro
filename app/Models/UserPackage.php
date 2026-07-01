<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserPackage extends Model
{
    protected $fillable = [
        'user_id', 'package_id', 'deposit_id',
        'price_paid_usd', 'daily_income_usd', 'validity_days',
        'days_remaining', 'total_earned_usd', 'total_income_usd',
        'purchased_at', 'expires_at', 'last_income_at', 'is_active',
    ];

    protected $casts = [
        'price_paid_usd'   => 'decimal:8',
        'daily_income_usd' => 'decimal:8',
        'total_income_usd' => 'decimal:8',
        'total_earned_usd' => 'decimal:8',
        'purchased_at'     => 'datetime',
        'expires_at'       => 'datetime',
        'last_income_at'   => 'datetime',
        'is_active'        => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function dailyLogs()
    {
        return $this->hasMany(DailyIncomeLog::class);
    }

    public function progressPercent(): float
    {
        $elapsed = $this->validity_days - $this->days_remaining;
        return $this->validity_days > 0 ? round(($elapsed / $this->validity_days) * 100, 1) : 0;
    }

    public function hasEarnedTodayAlready(): bool
    {
        return DailyIncomeLog::where('user_package_id', $this->id)
            ->whereDate('income_date', today())
            ->exists();
    }
}
