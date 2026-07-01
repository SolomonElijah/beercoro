<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = [
        'name', 'code', 'symbol', 'rate_to_usd',
        'is_active', 'is_default', 'decimal_places',
    ];

    protected $casts = [
        'rate_to_usd'    => 'decimal:8',
        'is_active'      => 'boolean',
        'is_default'     => 'boolean',
    ];

    public static function defaultCurrency(): static
    {
        return static::where('is_default', true)->firstOrNew([
            'name' => 'US Dollar', 'code' => 'USD',
            'symbol' => '$', 'rate_to_usd' => 1,
            'is_default' => true, 'is_active' => true,
        ]);
    }

    public function convert(float $amountUsd): float
    {
        return round($amountUsd * (float)$this->rate_to_usd, $this->decimal_places);
    }

    public function format(float $amountUsd): string
    {
        return $this->symbol . number_format($this->convert($amountUsd), $this->decimal_places);
    }
}
