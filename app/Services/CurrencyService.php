<?php

namespace App\Services;

use App\Models\Currency;
use Illuminate\Support\Facades\Cache;

class CurrencyService
{
    public function getDefault(): Currency
    {
        return Cache::remember('default_currency', 300, fn() => Currency::defaultCurrency());
    }

    public function getUserCurrency(?string $code): Currency
    {
        if (!$code) return $this->getDefault();

        return Cache::remember("currency_{$code}", 300, function () use ($code) {
            return Currency::where('code', $code)->where('is_active', true)->first()
                ?? $this->getDefault();
        });
    }

    public function format(float $amountUsd, ?string $currencyCode = null): string
    {
        $currency = $this->getUserCurrency($currencyCode);
        return $currency->format($amountUsd);
    }

    public function convert(float $amountUsd, ?string $currencyCode = null): float
    {
        $currency = $this->getUserCurrency($currencyCode);
        return $currency->convert($amountUsd);
    }

    public function allActive()
    {
        return Currency::where('is_active', true)->orderBy('code')->get();
    }

    public function setDefault(string $code): void
    {
        Currency::where('is_default', true)->update(['is_default' => false]);
        Currency::where('code', $code)->update(['is_default' => true, 'is_active' => true]);
        Cache::forget('default_currency');
    }
}
