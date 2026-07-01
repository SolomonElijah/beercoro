<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'name', 'tier', 'price_usd', 'daily_income_usd',
        'validity_days', 'total_income_usd', 'image',
        'description', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'price_usd'        => 'decimal:8',
        'daily_income_usd' => 'decimal:8',
        'total_income_usd' => 'decimal:8',
        'is_active'        => 'boolean',
    ];

    public function userPackages()
    {
        return $this->hasMany(UserPackage::class);
    }

    public function priceIn(string $currencyCode = null): string
    {
        return convertCurrency($this->price_usd, $currencyCode);
    }

    public function dailyIncomeIn(string $currencyCode = null): string
    {
        return convertCurrency($this->daily_income_usd, $currencyCode);
    }

    public function totalIncomeIn(string $currencyCode = null): string
    {
        return convertCurrency($this->total_income_usd, $currencyCode);
    }
}
