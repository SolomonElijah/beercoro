@extends('layouts.app')
@section('title', 'Withdraw')
@section('content')

<a href="{{ route('withdrawals.index') }}" class="back-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    Back
</a>

<div style="margin-bottom:20px">
    <div class="page-title">Withdraw Funds</div>
    <div class="page-sub">Transfer your earnings to crypto</div>
</div>

{{-- Wallet Balances --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px">
    <div class="card stat-tile">
        <div class="stat-lbl" style="margin-bottom:6px">Income Wallet</div>
        <div class="stat-val" style="color:#4ade80">{{ convertCurrency($user->income_wallet) }}</div>
    </div>
    <div class="card stat-tile" style="{{ !$user->canWithdrawReferral() ? 'opacity:.65' : '' }}">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
            <div class="stat-lbl">Referral Wallet</div>
            @if(!$user->canWithdrawReferral())<span style="font-size:11px">🔒</span>@endif
        </div>
        <div class="stat-val" style="color:#fbbf24">{{ convertCurrency($user->referral_wallet) }}</div>
    </div>
</div>

{{-- WITHDRAWAL FORM (shown only when all gates cleared) --}}
@if($gateStatus->all_cleared)

<form method="POST" action="{{ route('withdrawals.store') }}">
    @csrf

    <div style="margin-bottom:18px">
        <div class="label">Withdraw From</div>
        <select name="wallet_type" class="input" required>
            <option value="income">Income Wallet ({{ convertCurrency($user->income_wallet) }})</option>
            <option value="referral" {{ !$user->canWithdrawReferral() ? 'disabled' : '' }}>
                Referral Wallet ({{ convertCurrency($user->referral_wallet) }}){{ !$user->canWithdrawReferral() ? ' — 🔒 Locked' : '' }}
            </option>
        </select>
    </div>

    <div style="margin-bottom:18px">
        <div class="label">Amount (USD)</div>
        <input type="number" name="amount_usd" step="0.01" min="{{ setting('min_withdrawal_usd', 10) }}" class="input" placeholder="0.00" required>
        <div class="hint">Minimum withdrawal: ${{ setting('min_withdrawal_usd', 10) }}</div>
    </div>

    <div style="margin-bottom:18px">
        <div class="label">Crypto Currency</div>
        <select name="crypto_symbol" class="input" required>
            @foreach($wallets as $w)
            <option value="{{ $w->symbol }}">{{ $w->name }} ({{ $w->symbol }}){{ $w->network ? ' — '.$w->network : '' }}</option>
            @endforeach
        </select>
    </div>

    <div style="margin-bottom:24px">
        <div class="label">Your Receiving Address</div>
        <input type="text" name="crypto_address" class="input" placeholder="Paste your wallet address" required>
        <div class="hint" style="color:#fca5a5">⚠ Double-check your address. Funds sent to a wrong address cannot be recovered.</div>
    </div>

    <button type="submit" class="btn-primary w-full">Request Withdrawal</button>
</form>

@else

{{-- Placeholder behind modal --}}
<div style="opacity:.3;pointer-events:none;filter:blur(2px)">
    <div class="card" style="padding:20px;margin-bottom:14px">
        <div style="height:14px;background:var(--border);border-radius:6px;margin-bottom:10px;width:60%"></div>
        <div style="height:44px;background:var(--border);border-radius:10px;margin-bottom:14px"></div>
        <div style="height:14px;background:var(--border);border-radius:6px;margin-bottom:10px;width:40%"></div>
        <div style="height:44px;background:var(--border);border-radius:10px"></div>
    </div>
    <div style="height:48px;background:var(--border);border-radius:12px"></div>
</div>

@endif

{{-- ═══════════════════════════════════════════
     GATE AUTHORIZATION MODAL
═══════════════════════════════════════════ --}}
@if(!$gateStatus->all_cleared)
<div id="gateModal" style="position:fixed;inset:0;z-index:500;background:rgba(5,5,12,.92);backdrop-filter:blur(8px);display:flex;align-items:flex-end;justify-content:center;padding:0">

    <div id="gateSheet" style="width:100%;max-width:540px;background:var(--bg-card);border:1px solid var(--border);border-radius:20px 20px 0 0;max-height:90dvh;overflow-y:auto;padding-bottom:env(safe-area-inset-bottom,0px);transition:transform .3s ease">

        {{-- Handle --}}
        <div style="width:40px;height:4px;border-radius:99px;background:var(--border-md);margin:12px auto 0"></div>

        @php
            $gates    = $gateStatus->gates;
            $auths    = $gateStatus->auths;
            $hasProofsPending = $auths->contains(fn($a) => in_array($a->status, ['pending']));
            $needsCodes       = $gates->where('requires_code', true)
                                      ->filter(fn($g) => isset($auths[$g->id]) && $auths[$g->id]->status === 'approved' && !$auths[$g->id]->code_verified_at)
                                      ->isNotEmpty();
        @endphp

        {{-- ── STATE 1: No proofs submitted yet ── --}}
        @if($auths->isEmpty() || $auths->every(fn($a) => $a->status === 'rejected'))
        <div style="padding:20px 20px 28px">
            <div style="font-size:18px;font-weight:800;letter-spacing:-.3px;margin-bottom:6px">Authorization Required 🔐</div>
            <div style="font-size:13.5px;color:var(--t2);margin-bottom:22px;line-height:1.6">
                Before you can withdraw, you must pay the following authorization fees and upload proof of payment.
            </div>

            {{-- Admin wallet addresses --}}
            <div class="card" style="padding:14px 16px;margin-bottom:18px">
                <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:10px">Send Fees To — Admin Wallets</div>
                @foreach($adminWallets as $aw)
                <div style="padding:9px 0;{{ $loop->last ? '' : 'border-bottom:1px solid var(--border)' }}">
                    <div style="font-size:12.5px;font-weight:700;color:var(--t1);margin-bottom:3px">{{ $aw->name }} ({{ $aw->symbol }})@if($aw->network) — {{ $aw->network }}@endif</div>
                    <div style="font-family:monospace;font-size:11.5px;color:var(--t2);word-break:break-all;background:rgba(255,255,255,.03);padding:7px 9px;border-radius:7px;border:1px solid var(--border);margin-bottom:5px">{{ $aw->wallet_address }}</div>
                    <button type="button"
                            onclick="navigator.clipboard.writeText('{{ $aw->wallet_address }}').then(()=>{this.textContent='✓ Copied';setTimeout(()=>this.textContent='Copy',2000)})"
                            style="padding:4px 12px;border-radius:6px;background:rgba(255,255,255,.05);border:1px solid var(--border);color:var(--t3);font-size:11.5px;font-weight:600;cursor:pointer">
                        Copy
                    </button>
                </div>
                @endforeach
            </div>

            {{-- Proof upload form --}}
            <form method="POST" action="{{ route('gate-auth.submit') }}" enctype="multipart/form-data">
                @csrf
                @foreach($gates as $gate)
                <div style="margin-bottom:16px;padding:14px 16px;border-radius:13px;background:rgba(245,158,11,.05);border:1px solid rgba(245,158,11,.18)">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
                        <div>
                            <div style="font-size:14px;font-weight:800;color:var(--t1)">{{ $gate->label }}</div>
                            @if($gate->description)<div style="font-size:12px;color:var(--t3);margin-top:2px">{{ $gate->description }}</div>@endif
                        </div>
                        <div style="font-size:18px;font-weight:900;color:#fbbf24;letter-spacing:-.5px">{{ convertCurrency($gate->amount_usd) }}</div>
                    </div>
                    @if($gate->instructions)
                    <div style="font-size:12px;color:var(--t2);margin-bottom:10px;padding:8px 10px;background:rgba(255,255,255,.03);border-radius:7px;border:1px solid var(--border);line-height:1.5">{{ $gate->instructions }}</div>
                    @endif
                    <div class="label" style="margin-bottom:6px">Upload Proof *</div>
                    <input type="file" name="proof_{{ $gate->id }}" accept="image/*" class="file-input" required>
                    @if($gate->requires_code)
                    <div style="font-size:11px;color:var(--red-2);margin-top:5px;font-weight:600">🔐 An authorization code will be emailed to you once approved</div>
                    @endif
                </div>
                @endforeach
                <button type="submit" class="btn-primary w-full" style="margin-top:4px">Submit Fee Proofs</button>
            </form>
        </div>

        {{-- ── STATE 2: Proofs pending admin review ── --}}
        @elseif($hasProofsPending && !$needsCodes)
        <div style="padding:28px 20px;text-align:center">
            <div style="font-size:40px;margin-bottom:14px">⏳</div>
            <div style="font-size:17px;font-weight:800;letter-spacing:-.3px;margin-bottom:10px">Proofs Under Review</div>
            <div style="font-size:13.5px;color:var(--t2);line-height:1.65;margin-bottom:20px">
                Your fee payment proofs have been submitted and are being reviewed by our team.
                @if($gates->where('requires_code', true)->isNotEmpty())
                Once approved, you'll receive your authorization code(s) by email.
                @else
                Once approved, you'll be able to proceed with your withdrawal.
                @endif
            </div>
            <div style="display:flex;flex-direction:column;gap:10px;text-align:left;margin-bottom:22px">
                @foreach($gates as $gate)
                @php $auth = $auths[$gate->id] ?? null; @endphp
                <div style="padding:12px 14px;border-radius:11px;background:rgba(255,255,255,.03);border:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
                    <div>
                        <div style="font-size:13.5px;font-weight:700">{{ $gate->label }}</div>
                        <div style="font-size:11.5px;color:var(--t3);margin-top:2px">{{ convertCurrency($gate->amount_usd) }}</div>
                    </div>
                    @if(!$auth)    <span class="badge badge-ghost">Not Submitted</span>
                    @elseif($auth->status === 'pending')  <span class="badge badge-gold">Under Review</span>
                    @elseif($auth->status === 'approved') <span class="badge badge-green">Approved ✓</span>
                    @else          <span class="badge badge-red">Rejected</span>
                    @endif
                </div>
                @endforeach
            </div>
            <div style="font-size:12.5px;color:var(--t3)">Check your email inbox for updates. You can close this and come back later.</div>
        </div>

        {{-- ── STATE 3: Enter authorization codes ── --}}
        @elseif($needsCodes)
        <div style="padding:20px 20px 28px">
            <div style="font-size:18px;font-weight:800;letter-spacing:-.3px;margin-bottom:6px">Enter Authorization Codes 🔐</div>
            <div style="font-size:13.5px;color:var(--t2);margin-bottom:22px;line-height:1.6">
                Your fee payments have been approved! Enter the authorization code(s) you received by email to unlock your withdrawal.
            </div>

            @if($errors->any())
            <div style="padding:11px 14px;border-radius:11px;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);color:#fca5a5;font-size:13px;margin-bottom:16px">
                @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('gate-auth.verify-code') }}">
                @csrf
                @foreach($gates->where('requires_code', true) as $gate)
                @php $auth = $auths[$gate->id] ?? null; @endphp
                @if($auth && $auth->status === 'approved' && !$auth->code_verified_at)
                <div style="margin-bottom:16px">
                    <div class="label">{{ $gate->label }} — Authorization Code *</div>
                    <input type="text"
                           name="code_{{ $gate->id }}"
                           class="input"
                           placeholder="e.g. BW-XXXX-XXXX"
                           style="font-family:monospace;font-size:16px;letter-spacing:2px;text-transform:uppercase"
                           oninput="this.value=this.value.toUpperCase()"
                           required>
                    <div class="hint">Check your email for the code sent by our team</div>
                </div>
                @elseif($auth && $auth->code_verified_at)
                <div style="padding:11px 14px;border-radius:11px;background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.18);color:#4ade80;font-size:13px;margin-bottom:12px;display:flex;align-items:center;gap:8px">
                    <span>✓</span> {{ $gate->label }} — Code verified
                </div>
                @endif
                @endforeach
                <button type="submit" class="btn-primary w-full">Verify & Unlock Withdrawal</button>
            </form>
        </div>
        @endif

    </div>
</div>
@endif

@endsection
