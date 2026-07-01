@extends('layouts.app')
@section('title', 'Pay Withdrawal Fees')
@section('content')

<a href="{{ route('withdrawals.index') }}" class="back-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    Back to Withdrawals
</a>

<div style="margin-bottom:18px">
    <div class="page-title">Pay Fees</div>
    <div class="page-sub">Complete this fees to release your withdrawal</div>
</div>

{{-- Withdrawal Info --}}
<div class="card" style="padding:14px 16px;margin-bottom:16px">
    <div style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Withdrawal Amount</div>
            <div style="font-size:22px;font-weight:800;letter-spacing:-0.5px">{{ convertCurrency($withdrawal->amount_usd) }}</div>
        </div>
        <span class="badge badge-blue">Fee Pending</span>
    </div>
</div>

<div class="info-box info-box-warning" style="margin-bottom:18px">
    <span style="font-size:16px;flex-shrink:0">⚠️</span>
    <div>Pay each fee below, upload proof, and your withdrawal will be processed after verification.</div>
</div>

{{-- Fee Gates --}}
<div class="section-title">Required Fees</div>
<div style="display:flex;flex-direction:column;gap:12px">
    @foreach($gates as $gate)
    @php $isClear = in_array($gate->gate_type, $cleared ?? []) @endphp
    <div class="card" style="overflow:hidden;border-color:{{ $isClear ? 'rgba(34,197,94,0.25)' : 'rgba(245,158,11,0.2)' }}">
        <div style="padding:16px">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:6px">
                <div>
                    <div style="font-size:15px;font-weight:800;color:var(--t1)">{{ $gate->label }}</div>
                    @if($gate->description)
                    <div style="font-size:12.5px;color:var(--t3);margin-top:3px">{{ $gate->description }}</div>
                    @endif
                </div>
                @if($isClear)
                <span class="badge badge-green">Cleared ✓</span>
                @else
                <span class="badge badge-gold">Pending</span>
                @endif
            </div>
            <div style="font-size:20px;font-weight:800;color:#fbbf24;letter-spacing:-0.5px">{{ convertCurrency($gate->amount_usd) }}</div>
        </div>

        @if(!$isClear)
        <div style="border-top:1px solid var(--border);padding:16px">
            @if($gate->instructions)
            <div style="font-size:12.5px;color:var(--t2);margin-bottom:14px;line-height:1.5;background:rgba(255,255,255,0.03);border-radius:8px;padding:10px 12px">
                {{ $gate->instructions }}
            </div>
            @endif


{{-- Wallet Addresses --}}
<div class="section-title"> Wallet Address</div>
<div class="card" style="padding:14px 16px;margin-bottom:18px">
    @foreach($wallets as $aw)
    <div style="padding:10px 0;border-bottom:1px solid var(--border);{{ $loop->last ? 'border-bottom:none' : '' }}">
        <div style="font-size:12px;font-weight:700;color:var(--t3);margin-bottom:4px">{{ $aw->name }} ({{ $aw->symbol }})</div>
        <div style="font-family:monospace;font-size:12px;color:var(--t2);word-break:break-all">{{ $aw->wallet_address }}</div>
        <button type="button"
                onclick="navigator.clipboard.writeText('{{ $aw->wallet_address }}').then(()=>{this.textContent='✓ Copied';setTimeout(()=>this.textContent='Copy',2000)})"
                style="margin-top:6px;padding:5px 12px;border-radius:7px;background:rgba(255,255,255,0.05);border:1px solid var(--border);color:var(--t3);font-size:12px;font-weight:600;cursor:pointer">
            Copy
        </button>
    </div>
    @endforeach
</div>



            <form method="POST" action="{{ route('withdrawals.submit-gate', [$withdrawal->id, $gate->id]) }}" enctype="multipart/form-data">
                @csrf
                <div style="margin-bottom:14px">
                    <div class="label">Upload Payment Proof</div>
                    <input type="file" name="proof_image" accept="image/*" class="file-input" required>
                </div>
                <button type="submit" class="btn-primary w-full" style="font-size:14px;padding:12px">
                    Submit Proof for {{ $gate->label }}
                </button>
            </form>
        </div>
        @else
        <div style="padding:12px 16px;background:rgba(34,197,94,0.06);border-top:1px solid rgba(34,197,94,0.12);font-size:13px;color:#4ade80;font-weight:600">
            ✓ This fee has been cleared
        </div>
        @endif
    </div>
    @endforeach
</div>

@endsection
