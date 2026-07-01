@extends('layouts.admin')
@section('title','User Detail')
@section('page-title','User Detail')
@section('content')

<div style="margin-bottom:20px">
    <a href="{{ route('admin.users.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--t3);text-decoration:none">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Users
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:16px;margin-bottom:16px" class="user-grid">

    {{-- Profile Card --}}
    <div class="a-card" style="padding:22px">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
            <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#c8102e,#ff3a58);display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:800;color:#fff;flex-shrink:0;box-shadow:0 6px 20px rgba(200,16,46,0.3)">
                {{ strtoupper(substr($user->name,0,1)) }}
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-size:18px;font-weight:800;letter-spacing:-0.4px">{{ $user->name }}</div>
                <div style="font-size:13px;color:var(--t3);margin-top:3px">{{ $user->email }}</div>
                <div style="font-size:11px;color:var(--t3);margin-top:2px">
                    {{ $user->phone ?? 'No phone' }} · Joined {{ $user->created_at->format('M d, Y') }}
                </div>
            </div>
            <div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end">
                @if($user->is_active)
                <span class="badge badge-green">Active</span>
                @else
                <span class="badge badge-red">Suspended</span>
                @endif
                <span style="font-size:11px;color:var(--t3);font-family:monospace">{{ $user->referral_code }}</span>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:20px">
            <div style="background:rgba(34,197,94,0.06);border:1px solid rgba(34,197,94,0.15);border-radius:12px;padding:12px;text-align:center">
                <div style="font-size:17px;font-weight:800;color:#4ade80">${{ number_format($user->income_wallet,2) }}</div>
                <div style="font-size:10px;color:var(--t3);margin-top:3px;font-weight:600">Income Wallet</div>
            </div>
            <div style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.15);border-radius:12px;padding:12px;text-align:center">
                <div style="font-size:17px;font-weight:800;color:#fbbf24">${{ number_format($user->referral_wallet,2) }}</div>
                <div style="font-size:10px;color:var(--t3);margin-top:3px;font-weight:600">Referral Wallet</div>
            </div>
            <div style="background:rgba(139,92,246,0.06);border:1px solid rgba(139,92,246,0.15);border-radius:12px;padding:12px;text-align:center">
                <div style="font-size:17px;font-weight:800;color:#a78bfa">{{ $user->successful_referrals }}</div>
                <div style="font-size:10px;color:var(--t3);margin-top:3px;font-weight:600">Referrals</div>
            </div>
        </div>

        <div style="display:flex;gap:8px">
            <form method="POST" action="{{ route('admin.users.toggle',$user) }}" style="margin:0">
                @csrf
                <button class="btn-ghost" style="{{ $user->is_active ? 'color:#fbbf24' : 'color:#4ade80' }}">
                    {{ $user->is_active ? 'Suspend User' : 'Activate User' }}
                </button>
            </form>
        </div>
    </div>

    {{-- Credit / Debit Wallet --}}
    <div class="a-card" style="padding:20px">
        <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:16px">
            💳 Adjust Wallet
        </div>
        <form method="POST" action="{{ route('admin.users.wallet',$user) }}" style="display:flex;flex-direction:column;gap:12px">
            @csrf
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Wallet</label>
                <select name="wallet" class="a-input" style="width:100%">
                    <option value="income">Income Wallet (${{ number_format($user->income_wallet,2) }})</option>
                    <option value="referral">Referral Wallet (${{ number_format($user->referral_wallet,2) }})</option>
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                <label style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:10px;background:rgba(34,197,94,0.08);border:1.5px solid rgba(34,197,94,0.2);cursor:pointer">
                    <input type="radio" name="type" value="credit" checked style="accent-color:#22c55e">
                    <span style="font-size:13px;font-weight:700;color:#4ade80">Credit (+)</span>
                </label>
                <label style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:10px;background:rgba(239,68,68,0.08);border:1.5px solid rgba(239,68,68,0.2);cursor:pointer">
                    <input type="radio" name="type" value="debit" style="accent-color:#ef4444">
                    <span style="font-size:13px;font-weight:700;color:#f87171">Debit (−)</span>
                </label>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Amount (USD)</label>
                <input type="number" name="amount" step="0.01" min="0.01" placeholder="0.00" required
                       class="a-input" style="width:100%">
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Note (optional)</label>
                <input type="text" name="note" placeholder="Reason for adjustment"
                       class="a-input" style="width:100%">
            </div>
            <button type="submit" class="btn-primary" style="width:100%;padding:11px"
                    onclick="return confirm('Adjust this user\'s wallet?')">
                Apply Adjustment
            </button>
        </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">

    {{-- Active Packages --}}
    <div class="a-card">
        <div class="a-card-head">Active Packages</div>
        <div style="padding:0 16px">
            @forelse($user->packages as $up)
            <div style="padding:12px 0;border-bottom:1px solid var(--border){{ $loop->last ? ';border-bottom:none' : '' }}">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
                    <span style="font-size:13.5px;font-weight:700">{{ $up->package->name ?? 'Package' }}</span>
                    @if($up->is_active)
                    <span class="badge badge-green">Active</span>
                    @else
                    <span class="badge badge-ghost">Expired</span>
                    @endif
                </div>
                <div style="font-size:11.5px;color:var(--t3)">
                    {{ $up->days_remaining }} days left · ${{ number_format($up->daily_income_usd,2) }}/day
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:28px 0;color:var(--t3);font-size:13px">No packages</div>
            @endforelse
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="a-card">
        <div class="a-card-head">Recent Transactions</div>
        <div style="padding:0 16px">
            @forelse($user->transactions->take(10) as $t)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border){{ $loop->last ? ';border-bottom:none' : '' }}">
                <div>
                    <div style="font-size:13px;font-weight:600;text-transform:capitalize">{{ ucfirst(str_replace('_',' ',$t->type)) }}</div>
                    <div style="font-size:11px;color:var(--t3);margin-top:2px">{{ $t->created_at->format('M d, Y H:i') }}</div>
                </div>
                <div style="font-size:14px;font-weight:800;color:{{ $t->direction==='credit' ? '#4ade80' : '#f87171' }}">
                    {{ $t->direction==='credit' ? '+' : '−' }}${{ number_format($t->amount_usd,2) }}
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:28px 0;color:var(--t3);font-size:13px">No transactions</div>
            @endforelse
        </div>
    </div>

</div>

<style>
@media (max-width:900px) {
    .user-grid { grid-template-columns: 1fr !important; }
}
</style>

@endsection
