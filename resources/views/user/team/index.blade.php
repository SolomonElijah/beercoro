@extends('layouts.app')
@section('title', 'My Team')
@section('content')

<div style="margin-bottom:18px">
    <div class="page-title">My Team</div>
    <div class="page-sub">Invite friends, earn commissions</div>
</div>

{{-- Referral Link Card --}}
<div class="card" style="padding:18px;margin-bottom:12px">
    <div style="font-size:12px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:10px">Your Referral Link</div>
    <div style="display:flex;gap:8px;margin-bottom:10px">
        <input type="text" id="refLink" value="{{ $referral_link }}" readonly
               style="flex:1;min-width:0;padding:10px 12px;border-radius:10px;background:rgba(255,255,255,0.04);border:1px solid var(--border);color:var(--t2);font-size:12px;font-family:monospace;outline:none">
        <button onclick="navigator.clipboard.writeText(document.getElementById('refLink').value).then(()=>{this.textContent='✓ Copied';setTimeout(()=>this.textContent='Copy',2000)})"
                style="padding:10px 16px;border-radius:10px;background:linear-gradient(135deg,var(--red),var(--red-2));color:#fff;font-size:13px;font-weight:700;border:none;cursor:pointer;flex-shrink:0;transition:opacity .15s"
                onmouseenter="this.style.opacity='.88'" onmouseleave="this.style.opacity='1'">
            Copy
        </button>
    </div>
    <div style="font-size:12px;color:var(--t3)">
        Earn <strong style="color:#fbbf24">{{ convertCurrency(setting('referral_commission_usd', 3)) }}</strong> for each person who purchases a plan
    </div>
</div>

{{-- Stats Grid --}}
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:12px">
    <div class="card stat-tile" style="text-align:center">
        <div class="stat-val" style="color:#818cf8">{{ $total_invited }}</div>
        <div class="stat-lbl">Invited</div>
    </div>
    <div class="card stat-tile" style="text-align:center">
        <div class="stat-val" style="color:#4ade80">{{ $successful_referrals }}</div>
        <div class="stat-lbl">Purchased</div>
    </div>
    <div class="card stat-tile" style="text-align:center">
        <div class="stat-val" style="color:#fbbf24">{{ convertCurrency($total_earned) }}</div>
        <div class="stat-lbl">Earned</div>
    </div>
</div>

{{-- Unlock Progress --}}
<div class="card" style="padding:16px;margin-bottom:18px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <div style="font-size:14px;font-weight:700">Withdrawal Unlock</div>
        <span style="font-size:13px;font-weight:800;color:var(--red-2)">{{ $successful_referrals }}/{{ $unlock_count }}</span>
    </div>
    <div class="progress-track" style="height:6px;margin-bottom:10px">
        <div class="progress-fill progress-fill-green" style="width:{{ min(100, ($successful_referrals/$unlock_count)*100) }}%"></div>
    </div>
    @if($can_withdraw)
    <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#4ade80;font-weight:600">
        <span>✓</span> Referral wallet unlocked! You can now withdraw.
    </div>
    @else
    <div style="font-size:12px;color:var(--t3)">
        {{ $unlock_count - $successful_referrals }} more successful referral{{ ($unlock_count - $successful_referrals) !== 1 ? 's' : '' }} needed to unlock
    </div>
    @endif
</div>

{{-- Team List --}}
<div class="section-title">My Referrals ({{ $total_invited }})</div>

@if(count($referrals) === 0)
<div class="card">
    <div class="empty-state">
        <div class="empty-icon">👥</div>
        <div class="empty-title">No Referrals Yet</div>
        <div class="empty-sub">Share your referral link and start earning commissions when your friends purchase a plan</div>
        <button onclick="navigator.clipboard.writeText(document.getElementById('refLink').value).then(()=>alert('Link copied!'))"
                class="btn-primary btn-sm">Share Link</button>
    </div>
</div>
@else
<div class="card" style="padding:0 16px">
    @foreach($referrals as $r)
    <div class="list-item">
        <div class="list-icon" style="background:{{ $r['purchased'] ? 'rgba(34,197,94,0.1)' : 'rgba(255,255,255,0.05)' }};border:1px solid {{ $r['purchased'] ? 'rgba(34,197,94,0.2)' : 'var(--border)' }}">
            <span style="font-size:14px;font-weight:800;color:{{ $r['purchased'] ? '#4ade80' : 'var(--t3)' }}">
                {{ strtoupper(substr($r['name'], 0, 1)) }}
            </span>
        </div>
        <div style="flex:1;min-width:0">
            <div style="font-size:14px;font-weight:600;color:var(--t1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $r['name'] }}</div>
            <div style="font-size:11.5px;color:var(--t3);margin-top:2px">Joined {{ $r['joined_at'] }}</div>
        </div>
        @if($r['purchased'])
        <span class="badge badge-green">Purchased</span>
        @else
        <span class="badge badge-ghost">Pending</span>
        @endif
    </div>
    @endforeach
</div>
@endif

@endsection
