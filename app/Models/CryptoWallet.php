<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CryptoWallet extends Model
{
    protected $fillable = [
        'name', 'symbol', 'network', 'wallet_address',
        'logo', 'is_active', 'for_deposit', 'for_withdrawal', 'instructions',
    ];

    protected $casts = [
        'is_active'      => 'boolean',
        'for_deposit'    => 'boolean',
        'for_withdrawal' => 'boolean',
    ];

    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public static function forDeposit()
    {
        return static::where('is_active', true)->where('for_deposit', true)->get();
    }

    public static function forWithdrawal()
    {
        return static::where('is_active', true)->where('for_withdrawal', true)->get();
    }
}
