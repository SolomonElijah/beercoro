@extends('layouts.app')
@section('title', 'Buy ' . $package->name)
@section('content')

<a href="{{ route('products.index') }}" class="back-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    Back to Plans
</a>

{{-- Plan Summary --}}
<div class="wallet-card" style="margin-bottom:16px">
    <div style="position:relative;z-index:1">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
            <div style="width:48px;height:48px;background:rgba(255,255,255,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0">🍺</div>
            <div>
                <div style="font-size:18px;font-weight:800;letter-spacing:-0.4px">{{ $package->name }}</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.6);margin-top:2px">{{ $package->validity_days }}-day investment plan</div>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
            <div style="background:rgba(255,255,255,0.08);border-radius:12px;padding:12px;text-align:center">
                <div style="font-size:15px;font-weight:800">{{ convertCurrency($package->daily_income_usd) }}</div>
                <div style="font-size:10px;color:rgba(255,255,255,0.55);margin-top:3px;font-weight:500">Daily Income</div>
            </div>
            <div style="background:rgba(255,255,255,0.08);border-radius:12px;padding:12px;text-align:center">
                <div style="font-size:15px;font-weight:800">{{ convertCurrency($package->total_income_usd) }}</div>
                <div style="font-size:10px;color:rgba(255,255,255,0.55);margin-top:3px;font-weight:500">Total Return</div>
            </div>
            <div style="background:rgba(255,255,255,0.08);border-radius:12px;padding:12px;text-align:center">
                <div style="font-size:15px;font-weight:800">{{ $package->validity_days }} days</div>
                <div style="font-size:10px;color:rgba(255,255,255,0.55);margin-top:3px;font-weight:500">Validity</div>
            </div>
            <div style="background:rgba(255,255,255,0.08);border-radius:12px;padding:12px;text-align:center">
                <div style="font-size:15px;font-weight:800">{{ convertCurrency($package->price_usd) }}</div>
                <div style="font-size:10px;color:rgba(255,255,255,0.55);margin-top:3px;font-weight:500">Price</div>
            </div>
        </div>
    </div>
</div>

{{-- Select Deposit --}}
<div class="card" style="padding:20px">
    <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:6px">Select a Deposit</div>
    <div style="font-size:13px;color:var(--t3);margin-bottom:18px">Choose an approved deposit to fund this purchase</div>

    @php $deposits = auth()->user()->deposits()->where('status','approved')->latest()->get(); @endphp

    @if($deposits->isEmpty())
    <div class="info-box info-box-warning" style="margin-bottom:16px">
        <span style="font-size:16px">⚠️</span>
        <div>
            No approved deposits found.
            <a href="{{ route('deposits.create') }}" style="color:#fbbf24;font-weight:700;text-decoration:none">Make a deposit first →</a>
        </div>
    </div>
    <a href="{{ route('deposits.create') }}" class="btn-primary w-full">Make a Deposit</a>
    @else
    <form method="POST" action="{{ route('products.confirm-buy', $package) }}">
        @csrf
        <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px">
            @foreach($deposits as $dep)
            <label class="radio-option">
                <input type="radio" name="deposit_id" value="{{ $dep->id }}" required>
                <div style="flex:1;min-width:0">
                    <div style="font-size:14px;font-weight:700;color:var(--t1)">{{ $dep->reference }}</div>
                    <div style="font-size:12px;color:var(--t3);margin-top:3px">
                        {{ convertCurrency($dep->amount_usd) }} · {{ $dep->crypto_symbol }} · {{ $dep->created_at->format('M d, Y') }}
                    </div>
                </div>
                <span class="badge badge-green">Approved</span>
            </label>
            @endforeach
        </div>
        <button type="submit" class="btn-primary w-full">
            Confirm Purchase · {{ convertCurrency($package->price_usd) }}
        </button>
    </form>
    @endif
</div>

@endsection
