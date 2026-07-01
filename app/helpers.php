<?php

use App\Models\AdminSetting;
use App\Services\CurrencyService;

if (!function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return AdminSetting::get($key, $default);
    }
}

if (!function_exists('convertCurrency')) {
    function convertCurrency(float $amountUsd, ?string $currencyCode = null): string
    {
        $code = $currencyCode ?? auth()->user()?->preferred_currency ?? null;
        return app(CurrencyService::class)->format($amountUsd, $code);
    }
}

if (!function_exists('fmt')) {
    function fmt(float $amount, int $decimals = 2): string
    {
        return number_format($amount, $decimals);
    }
}

if (!function_exists('statusBadge')) {
    function statusBadge(string $status): string
    {
        return match ($status) {
            'approved', 'paid', 'credited' => 'badge-success',
            'pending'                       => 'badge-warning',
            'gate_pending'                  => 'badge-info',
            'rejected'                      => 'badge-error',
            default                         => 'badge-ghost',
        };
    }
}
