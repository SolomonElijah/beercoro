@extends('layouts.app')
@section('title', 'Plans')
@section('content')

<div style="margin-bottom:18px">
    <div class="page-title">Investment Plans</div>
    <div class="page-sub">Choose a plan and start earning daily</div>
</div>

{{-- Plan Cards --}}
<div style="display:flex;flex-direction:column;gap:12px;margin-bottom:28px">
    @foreach($packages as $pkg)
    <div class="card" style="overflow:hidden;transition:border-color .2s,box-shadow .2s"
         onmouseenter="this.style.borderColor='color-mix(in srgb, var(--red) 35%, transparent)';this.style.boxShadow='0 8px 32px color-mix(in srgb, var(--red) 10%, transparent)'"
         onmouseleave="this.style.borderColor='var(--border)';this.style.boxShadow='none'">

        {{-- Card Header --}}
        <div style="padding:16px 16px 0;display:flex;align-items:center;gap:14px">
            <div style="width:62px;height:62px;border-radius:14px;background:color-mix(in srgb, var(--red) 8%, transparent);border:1px solid color-mix(in srgb, var(--red) 15%, transparent);display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden">
                @if($pkg->image)
                <img src="{{ asset('storage/'.$pkg->image) }}" alt="{{ $pkg->name }}"
                     style="width:100%;height:100%;object-fit:contain"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <div style="display:none;align-items:center;justify-content:center;width:100%;height:100%;font-size:24px">🍺</div>
                @else
                <span style="font-size:26px">🍺</span>
                @endif
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-size:16px;font-weight:800;letter-spacing:-0.3px;color:var(--red-2)">{{ $pkg->name }}</div>
                <div style="font-size:12px;color:var(--t3);margin-top:3px">{{ $pkg->validity_days }}-day plan</div>
            </div>
            <div style="text-align:right;flex-shrink:0">
                <div style="font-size:18px;font-weight:800;color:var(--t1);letter-spacing:-0.4px">{{ convertCurrency($pkg->price_usd) }}</div>
                <div style="font-size:11px;color:var(--t3);margin-top:2px">Price</div>
            </div>
        </div>

        {{-- Stats --}}
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0;margin:14px 0 0;border-top:1px solid var(--border)">
            <div style="padding:12px;text-align:center;border-right:1px solid var(--border)">
                <div style="font-size:13px;font-weight:800;color:#4ade80">{{ convertCurrency($pkg->daily_income_usd) }}</div>
                <div style="font-size:10px;color:var(--t3);margin-top:2px;font-weight:500">Daily Income</div>
            </div>
            <div style="padding:12px;text-align:center;border-right:1px solid var(--border)">
                <div style="font-size:13px;font-weight:800;color:#fbbf24">{{ convertCurrency($pkg->total_income_usd) }}</div>
                <div style="font-size:10px;color:var(--t3);margin-top:2px;font-weight:500">Total Income</div>
            </div>
            <div style="padding:12px;text-align:center">
                <div style="font-size:13px;font-weight:800;color:#818cf8">{{ $pkg->validity_days }}d</div>
                <div style="font-size:10px;color:var(--t3);margin-top:2px;font-weight:500">Duration</div>
            </div>
        </div>
            <div style="padding:12px;text-align:center">
                <div style="font-size:13px;font-weight:400;color:#818cf8">After the Purchase, the profit will be automatically credited to your account within 24 hours</div>
               
            </div>
        {{-- Footer --}}
        <div style="padding:12px 16px">
            <a href="{{ route('products.buy', $pkg) }}" class="btn-primary w-full" style="font-size:14px;padding:11px 20px">
                Buy Plan — {{ convertCurrency($pkg->price_usd) }}
            </a>
        </div>
    </div>
    @endforeach
</div>

{{-- My Purchases --}}
@if($userPackages->count() > 0)
<div class="section-title">My Purchases</div>
<div style="display:flex;flex-direction:column;gap:10px">
    @foreach($userPackages as $up)
    <div class="card" style="padding:14px 16px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--t1)">{{ $up->package->name }}</div>
                <div style="font-size:11px;color:var(--t3);margin-top:2px">
                    Purchased {{ $up->purchased_at->format('M d, Y') }} · {{ $up->days_remaining }} days left
                </div>
            </div>
            <span class="badge badge-green">Active</span>
        </div>
        <div class="progress-track">
            <div class="progress-fill" style="width:{{ $up->progressPercent() }}%"></div>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
