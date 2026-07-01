@extends('layouts.app')
@section('title', 'My Profile')
@section('content')

{{-- Profile Header --}}
<div style="text-align:center;padding:8px 0 24px">
    <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--red),var(--red-2));display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;color:#fff;margin:0 auto 14px;box-shadow:0 8px 28px color-mix(in srgb, var(--red) 35%, transparent)">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
    <div style="font-size:20px;font-weight:800;letter-spacing:-0.4px">{{ $user->name }}</div>
    <div style="font-size:13px;color:var(--t3);margin-top:4px">{{ $user->email }}</div>
    <div style="margin-top:10px">
        <span style="background:color-mix(in srgb, var(--red) 10%, transparent);border:1px solid color-mix(in srgb, var(--red) 20%, transparent);color:var(--red-2);font-size:11.5px;font-weight:700;padding:4px 12px;border-radius:99px">
            Code: {{ $user->referral_code }}
        </span>
    </div>
</div>

{{-- Balances --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px">
    <div class="card stat-tile">
        <div class="stat-lbl">Income</div>
        <div class="stat-val" style="color:#4ade80;margin-top:6px">{{ convertCurrency($user->income_wallet) }}</div>
    </div>
    <div class="card stat-tile">
        <div class="stat-lbl">Referral</div>
        <div class="stat-val" style="color:#fbbf24;margin-top:6px">{{ convertCurrency($user->referral_wallet) }}</div>
    </div>
</div>

{{-- Account Info --}}
<div class="section-title">Account Information</div>
<div class="card" style="padding:20px;margin-bottom:14px">
    <form action="{{ route('profile.update') }}" method="POST">
        @csrf @method('PUT')
        <div style="margin-bottom:14px">
            <div class="label">Full Name</div>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input">
        </div>
        <div style="margin-bottom:14px">
            <div class="label">Phone</div>
            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="input" placeholder="Optional">
        </div>
        <div style="margin-bottom:20px">
            <div class="label">Display Currency</div>
            <select name="preferred_currency" class="input">
                @foreach($currencies as $c)
                <option value="{{ $c->code }}" {{ $user->preferred_currency === $c->code ? 'selected' : '' }}>
                    {{ $c->symbol }} {{ $c->name }} ({{ $c->code }})
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary w-full">Save Changes</button>
    </form>
</div>

{{-- Change Password --}}
<div class="section-title">Security</div>
<div class="card" style="padding:20px;margin-bottom:18px">
    <form action="{{ route('profile.password') }}" method="POST">
        @csrf @method('PATCH')
        <div style="margin-bottom:14px">
            <div class="label">Current Password</div>
            <input type="password" name="current_password" required class="input" placeholder="••••••••">
        </div>
        <div style="margin-bottom:14px">
            <div class="label">New Password</div>
            <input type="password" name="password" required minlength="8" class="input" placeholder="Min. 8 characters">
        </div>
        <div style="margin-bottom:20px">
            <div class="label">Confirm New Password</div>
            <input type="password" name="password_confirmation" required class="input" placeholder="Repeat new password">
        </div>
        <button type="submit" class="btn-outline w-full">Update Password</button>
    </form>
</div>

{{-- Transaction History --}}
<div class="section-title">Transaction History</div>
<div class="card" style="padding:0 16px;margin-bottom:18px">
    @forelse($transactions as $tx)
    <div class="list-item">
        <div class="list-icon"
             style="background:{{ $tx->isCredit() ? 'rgba(34,197,94,0.1)' : 'rgba(239,68,68,0.1)' }};border:1px solid {{ $tx->isCredit() ? 'rgba(34,197,94,0.2)' : 'rgba(239,68,68,0.2)' }}">
            @if($tx->isCredit())
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
            @else
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
            @endif
        </div>
        <div style="flex:1;min-width:0">
            <div style="font-size:13.5px;font-weight:600;color:var(--t1);text-transform:capitalize">{{ str_replace('_', ' ', $tx->type) }}</div>
            <div style="font-size:11.5px;color:var(--t3);margin-top:2px">{{ $tx->created_at->format('M d, Y · H:i') }}</div>
        </div>
        <div style="text-align:right;flex-shrink:0">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.3px;color:{{ $tx->isCredit() ? '#4ade80' : '#f87171' }}">
                {{ $tx->isCredit() ? '+' : '−' }}{{ convertCurrency($tx->amount_usd) }}
            </div>
            <div style="font-size:11px;color:var(--t3);margin-top:2px;text-transform:capitalize">{{ $tx->wallet }}</div>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:var(--t3);font-size:13px">No transactions yet</div>
    @endforelse
</div>

@if($transactions->hasPages())
<div style="margin-bottom:18px">{{ $transactions->links() }}</div>
@endif

{{-- Logout --}}
<form action="{{ route('logout') }}" method="POST" style="margin-bottom:4px">
    @csrf
    <button type="submit" class="btn-outline w-full" style="color:#f87171;border-color:rgba(239,68,68,0.25)">
        Sign Out
    </button>
</form>

@endsection
