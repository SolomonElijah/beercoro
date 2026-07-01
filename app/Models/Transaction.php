<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'reference', 'user_id', 'type', 'direction',
        'amount_usd', 'wallet', 'balance_before', 'balance_after',
        'description', 'related_type', 'related_id',
    ];

    protected $casts = [
        'amount_usd'     => 'decimal:8',
        'balance_before' => 'decimal:8',
        'balance_after'  => 'decimal:8',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isCredit(): bool { return $this->direction === 'credit'; }
    public function isDebit(): bool { return $this->direction === 'debit'; }
}
