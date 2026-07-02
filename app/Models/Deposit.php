<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Deposit extends Model
{
    protected $fillable = [
        'reference', 'user_id', 'method', 'crypto_wallet_id',
        'amount_usd', 'amount_crypto', 'crypto_symbol',
        'proof_image', 'tx_hash', 'status', 'admin_note',
        'approved_at', 'approved_by',
    ];

    protected $casts = [
        'amount_usd'    => 'decimal:8',
        'amount_crypto' => 'decimal:8',
        'approved_at'   => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->reference) {
                $model->reference = 'DEP-' . strtoupper(Str::random(10));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cryptoWallet()
    {
        return $this->belongsTo(CryptoWallet::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isPending(): bool { return $this->status === 'pending'; }
    public function isApproved(): bool { return $this->status === 'approved'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }
}
