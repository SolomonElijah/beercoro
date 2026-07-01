@extends('layouts.app')
@section('title', 'Make Deposit')
@section('content')

<a href="{{ route('deposits.index') }}" class="back-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    Back
</a>

<div style="margin-bottom:20px">
    <div class="page-title">Make a Deposit</div>
    <div class="page-sub">Send crypto and upload proof to fund your account</div>
</div>

<div class="info-box info-box-info" style="margin-bottom:20px">
    <span style="font-size:16px;flex-shrink:0">ℹ</span>
    <div>Select a wallet below, send the crypto, then upload your payment screenshot as proof. Deposits are typically reviewed within 24 hours.</div>
</div>

<form method="POST" action="{{ route('deposits.store') }}" enctype="multipart/form-data">
    @csrf

    {{-- Step 1: Select Crypto --}}
    <div style="margin-bottom:20px">
        <div class="label" style="margin-bottom:12px">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">01</span> &nbsp;Select Crypto Wallet
        </div>
        <div style="display:flex;flex-direction:column;gap:8px">
            @foreach($wallets as $wallet)
            <div x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                <label class="radio-option" :class="open ? 'selected' : ''"
                       @click="open = true; document.querySelectorAll('[data-wallet-detail]').forEach(el => el.classList.add('hidden')); document.querySelector('[data-wallet-detail=\'{{ $wallet->id }}\']').classList.remove('hidden')">
                    <input type="radio" name="crypto_wallet_id" value="{{ $wallet->id }}"
                           {{ $loop->first ? 'checked' : '' }} required>
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;align-items:center;gap:8px">
                            <span style="font-size:14px;font-weight:700;color:var(--t1)">{{ $wallet->name }}</span>
                            <span style="background:rgba(255,255,255,0.06);border:1px solid var(--border);border-radius:6px;padding:2px 7px;font-size:11px;font-weight:700;color:var(--t3)">{{ $wallet->symbol }}</span>
                        </div>
                        @if($wallet->network)
                        <div style="font-size:11.5px;color:var(--t3);margin-top:3px">Network: {{ $wallet->network }}</div>
                        @endif
                    </div>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--t3);flex-shrink:0" :style="open ? 'transform:rotate(180deg)' : ''"><polyline points="6 9 12 15 18 9"/></svg>
                </label>
                <div data-wallet-detail="{{ $wallet->id }}" {{ $loop->first ? '' : 'class="hidden"' }} style="margin-top:8px;padding:14px;background:rgba(255,255,255,0.03);border:1px solid color-mix(in srgb, var(--red) 20%, transparent);border-radius:12px">
                    <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">Wallet Address</div>
                    <div style="font-family:monospace;font-size:13px;color:var(--t2);word-break:break-all;line-height:1.5;margin-bottom:10px">{{ $wallet->wallet_address }}</div>
                    <button type="button"
                            onclick="navigator.clipboard.writeText('{{ $wallet->wallet_address }}').then(()=>{this.textContent='✓ Copied!';setTimeout(()=>{this.textContent='Copy Address'},2000)})"
                            style="padding:8px 16px;border-radius:8px;background:color-mix(in srgb, var(--red) 12%, transparent);border:1px solid color-mix(in srgb, var(--red) 25%, transparent);color:var(--red-2);font-size:13px;font-weight:700;cursor:pointer;transition:background .15s"
                            onmouseenter="this.style.background='color-mix(in srgb, var(--red) 20%, transparent)'" onmouseleave="this.style.background='color-mix(in srgb, var(--red) 12%, transparent)'">
                        Copy Address
                    </button>
                    @if($wallet->instructions)
                    <div class="info-box info-box-warning" style="margin-top:10px">
                        <span style="font-size:14px;flex-shrink:0">⚠️</span>
                        <div style="font-size:12.5px">{{ $wallet->instructions }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Step 2: Amount --}}
    <div style="margin-bottom:20px">
        <div class="label">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">02</span> &nbsp;Amount (USD Equivalent)
        </div>
        <input type="number" name="amount_usd" step="0.01" min="1" class="input" placeholder="0.00" required>
        <div class="hint">Enter the USD value of the crypto you sent</div>
    </div>

    {{-- Step 3: TX Hash --}}
    <div style="margin-bottom:20px">
        <div class="label">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">03</span> &nbsp;Transaction Hash <span style="font-weight:400;text-transform:none;color:var(--t3)">(Optional)</span>
        </div>
        <input type="text" name="tx_hash" class="input" placeholder="Paste your TX hash for reference">
    </div>

    {{-- Step 4: Proof --}}
    <div style="margin-bottom:24px">
        <div class="label">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">04</span> &nbsp;Payment Proof Screenshot
        </div>
        <input type="file" name="proof_image" accept="image/*" class="file-input" required>
        <div class="hint">Upload a screenshot of your payment confirmation</div>
    </div>

    <button type="submit" class="btn-primary w-full">Submit Deposit</button>
</form>

@endsection
