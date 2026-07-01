<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $guard_name = 'web';

    protected $fillable = [
        'name', 'email', 'phone', 'password',
        'referral_code', 'referred_by',
        'income_wallet', 'referral_wallet', 'total_earned',
        'successful_referrals', 'is_active', 'preferred_currency',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'income_wallet' => 'decimal:8',
        'referral_wallet' => 'decimal:8',
        'total_earned' => 'decimal:8',
        'is_active' => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($user) {
            if (!$user->referral_code) {
                $user->referral_code = strtoupper(Str::random(8));
            }
        });
    }

    // Relationships
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function referralCommissions()
    {
        return $this->hasMany(ReferralCommission::class, 'referrer_id');
    }

    public function packages()
    {
        return $this->hasMany(UserPackage::class);
    }

    public function activePackages()
    {
        return $this->hasMany(UserPackage::class)->where('is_active', true);
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Helpers
    public function getReferralLinkAttribute(): string
    {
        return url('/register?ref=' . $this->referral_code);
    }

    public function canWithdrawReferral(): bool
    {
        return $this->successful_referrals >= (int) setting('referral_unlock_count', 5);
    }

    public function totalWalletBalance(): float
    {
        return (float)$this->income_wallet + (float)$this->referral_wallet;
    }

    public function creditWallet(string $type, float $amount, string $description = '', $related = null): void
    {
        $walletField = $type === 'referral' ? 'referral_wallet' : 'income_wallet';
        $before = (float)$this->{$walletField};
        $this->increment($walletField, $amount);
        $this->increment('total_earned', $amount);

        Transaction::create([
            'reference'    => 'TXN-' . strtoupper(Str::random(12)),
            'user_id'      => $this->id,
            'type'         => $description ?: 'admin_credit',
            'direction'    => 'credit',
            'amount_usd'   => $amount,
            'wallet'       => $type,
            'balance_before' => $before,
            'balance_after'  => $before + $amount,
            'description'  => $description,
            'related_type' => $related ? get_class($related) : null,
            'related_id'   => $related?->id,
        ]);
    }

    public function debitWallet(string $type, float $amount, string $description = '', $related = null): bool
    {
        $walletField = $type === 'referral' ? 'referral_wallet' : 'income_wallet';
        $before = (float)$this->{$walletField};

        if ($before < $amount) return false;

        $this->decrement($walletField, $amount);

        Transaction::create([
            'reference'    => 'TXN-' . strtoupper(Str::random(12)),
            'user_id'      => $this->id,
            'type'         => $description ?: 'admin_debit',
            'direction'    => 'debit',
            'amount_usd'   => $amount,
            'wallet'       => $type,
            'balance_before' => $before,
            'balance_after'  => $before - $amount,
            'description'  => $description,
            'related_type' => $related ? get_class($related) : null,
            'related_id'   => $related?->id,
        ]);

        return true;
    }
}
