<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralCommission extends Model
{
    protected $fillable = [
        'referrer_id', 'referred_user_id', 'user_package_id',
        'amount_usd', 'status', 'credited_at',
    ];

    protected $casts = [
        'amount_usd'  => 'decimal:8',
        'credited_at' => 'datetime',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referredUser()
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }

    public function userPackage()
    {
        return $this->belongsTo(UserPackage::class);
    }
}
