<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyIncomeLog extends Model
{
    protected $fillable = ['user_id', 'user_package_id', 'amount_usd', 'income_date'];
    protected $casts = ['amount_usd' => 'decimal:8', 'income_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function userPackage() { return $this->belongsTo(UserPackage::class); }
}
