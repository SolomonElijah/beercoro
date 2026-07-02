@extends('layouts.app')
@section('title', 'Make Deposit')
@section('content')

<a href="{{ route('deposits.index') }}" class="back-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    Back
</a>

<div style="margin-bottom:20px">
    <div class="page-title">Make a Deposit</div>
    <div class="page-sub">Pay using any available method below and upload proof to fund your account</div>
</div>

@php
    $defaultMethod = $wallets->isNotEmpty() ? 'crypto' : ($bankEnabled ? 'bank' : 'paypal');
@endphp

<form method="POST" action="{{ route('deposits.store') }}" enctype="multipart/form-data" x-data="{ method: '{{ $defaultMethod }}' }">
    @csrf

    {{-- Step 1: Payment Method --}}
    <div style="margin-bottom:20px">
        <div class="label" style="margin-bottom:12px">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">01</span> &nbsp;Choose Payment Method
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            @if($wallets->isNotEmpty())
            <label class="radio-option" style="flex:1;min-width:140px;justify-content:center" :class="method === 'crypto' ? 'selected' : ''">
                <input type="radio" name="payment_method" value="crypto" x-model="method" style="display:none">
                <span style="font-size:13.5px;font-weight:700">₿ Crypto</span>
            </label>
            @endif
            @if($bankEnabled)
            <label class="radio-option" style="flex:1;min-width:140px;justify-content:center" :class="method === 'bank' ? 'selected' : ''">
                <input type="radio" name="payment_method" value="bank" x-model="method" style="display:none">
                <span style="font-size:13.5px;font-weight:700">🏦 Bank Transfer</span>
            </label>
            @endif
            @if($paypalEnabled)
            <label class="radio-option" style="flex:1;min-width:140px;justify-content:center" :class="method === 'paypal' ? 'selected' : ''">
                <input type="radio" name="payment_method" value="paypal" x-model="method" style="display:none">
                <span style="font-size:13.5px;font-weight:700">🅿️ PayPal</span>
            </label>
            @endif
        </div>
    </div>

    {{-- Step 2a: Crypto wallet details --}}
    @if($wallets->isNotEmpty())
    <div x-show="method === 'crypto'" style="margin-bottom:20px">
        <div class="label" style="margin-bottom:12px">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">02</span> &nbsp;Select Crypto Wallet
        </div>
        <div style="display:flex;flex-direction:column;gap:8px">
            @foreach($wallets as $wallet)
            <div x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                <label class="radio-option" :class="open ? 'selected' : ''"
                       @click="open = true; document.querySelectorAll('[data-wallet-detail]').forEach(el => el.classList.add('hidden')); document.querySelector('[data-wallet-detail=\'{{ $wallet->id }}\']').classList.remove('hidden')">
                    <input type="radio" name="crypto_wallet_id" value="{{ $wallet->id }}"
                           {{ $loop->first ? 'checked' : '' }} :required="method === 'crypto'">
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
    @endif

    {{-- Step 2b: Bank transfer details --}}
    @if($bankEnabled)
    <div x-show="method === 'bank'" style="margin-bottom:20px">
        <div class="label" style="margin-bottom:12px">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">02</span> &nbsp;Bank Transfer Details
        </div>
        <div style="padding:14px;background:rgba(255,255,255,0.03);border:1px solid color-mix(in srgb, var(--red) 20%, transparent);border-radius:12px;display:flex;flex-direction:column;gap:10px">
            @foreach([
                ['Bank Name', $bank['name']],
                ['Account Name', $bank['account_name']],
                ['Account Number', $bank['account_number']],
                ['Routing / IBAN', $bank['routing_number']],
            ] as [$label, $val])
            @if(filled($val))
            <div style="display:flex;justify-content:space-between;gap:12px">
                <span style="font-size:11.5px;font-weight:700;color:var(--t3)">{{ $label }}</span>
                <span style="font-size:13px;color:var(--t2);font-family:monospace;text-align:right">{{ $val }}</span>
            </div>
            @endif
            @endforeach
            @if($bank['instructions'])
            <div class="info-box info-box-warning" style="margin-top:4px">
                <span style="font-size:14px;flex-shrink:0">⚠️</span>
                <div style="font-size:12.5px">{{ $bank['instructions'] }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Step 2c: PayPal details --}}
    @if($paypalEnabled)
    <div x-show="method === 'paypal'" style="margin-bottom:20px">
        <div class="label" style="margin-bottom:12px">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">02</span> &nbsp;PayPal Details
        </div>
        <div style="padding:14px;background:rgba(255,255,255,0.03);border:1px solid color-mix(in srgb, var(--red) 20%, transparent);border-radius:12px">
            <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">PayPal Email</div>
            <div style="font-family:monospace;font-size:13px;color:var(--t2);word-break:break-all;line-height:1.5;margin-bottom:10px">{{ $paypalEmail }}</div>
            <button type="button"
                    onclick="navigator.clipboard.writeText('{{ $paypalEmail }}').then(()=>{this.textContent='✓ Copied!';setTimeout(()=>{this.textContent='Copy Email'},2000)})"
                    style="padding:8px 16px;border-radius:8px;background:color-mix(in srgb, var(--red) 12%, transparent);border:1px solid color-mix(in srgb, var(--red) 25%, transparent);color:var(--red-2);font-size:13px;font-weight:700;cursor:pointer;transition:background .15s"
                    onmouseenter="this.style.background='color-mix(in srgb, var(--red) 20%, transparent)'" onmouseleave="this.style.background='color-mix(in srgb, var(--red) 12%, transparent)'">
                Copy Email
            </button>
            @if($paypalInstructions)
            <div class="info-box info-box-warning" style="margin-top:10px">
                <span style="font-size:14px;flex-shrink:0">⚠️</span>
                <div style="font-size:12.5px">{{ $paypalInstructions }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Step 3: Amount --}}
    <div style="margin-bottom:20px">
        <div class="label">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">03</span> &nbsp;Amount (USD Equivalent)
        </div>
        <input type="number" name="amount_usd" step="0.01" min="1" class="input" placeholder="0.00" required>
        <div class="hint">Enter the USD value of the payment you sent</div>
    </div>

    {{-- Step 4: Reference --}}
    <div style="margin-bottom:20px">
        <div class="label">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">04</span> &nbsp;
            <span x-show="method === 'crypto'">Transaction Hash</span>
            <span x-show="method === 'bank'">Transfer Reference</span>
            <span x-show="method === 'paypal'">PayPal Transaction ID</span>
            <span style="font-weight:400;text-transform:none;color:var(--t3)">(Optional)</span>
        </div>
        <input type="text" name="tx_hash" class="input" placeholder="Paste your reference for faster verification">
    </div>

    {{-- Step 5: Proof --}}
    <div style="margin-bottom:24px">
        <div class="label">
            <span style="background:linear-gradient(135deg,var(--red),var(--red-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">05</span> &nbsp;Payment Proof Screenshot
        </div>
        <input type="file" name="proof_image" accept="image/*" class="file-input" required>
        <div class="hint">Upload a screenshot of your payment confirmation</div>
    </div>

    <button type="submit" class="btn-primary w-full">Submit Deposit</button>
</form>

@endsection
