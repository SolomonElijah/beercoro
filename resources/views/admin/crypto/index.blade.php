@extends('layouts.admin')
@section('title','Crypto Wallets')
@section('page-title','Crypto Wallets')
@section('content')

<div style="display:grid;grid-template-columns:340px 1fr;gap:20px">

    {{-- Add Wallet Form --}}
    <div class="a-card" style="padding:20px;align-self:start">
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:16px">Add Wallet</div>
        <form method="POST" action="{{ route('admin.crypto.store') }}" style="display:flex;flex-direction:column;gap:12px">
            @csrf
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Name</label>
                <input type="text" name="name" placeholder="e.g. Tether USDT" class="a-input" style="width:100%" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                <div>
                    <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Symbol</label>
                    <input type="text" name="symbol" placeholder="USDT" class="a-input" style="width:100%" required>
                </div>
                <div>
                    <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Network</label>
                    <input type="text" name="network" placeholder="TRC20" class="a-input" style="width:100%">
                </div>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Wallet Address</label>
                <input type="text" name="wallet_address" placeholder="0x..." class="a-input" style="width:100%" required>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Instructions (optional)</label>
                <textarea name="instructions" placeholder="Any special instructions for users" class="a-input" style="width:100%;resize:none" rows="2"></textarea>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;font-weight:600">
                    <input type="checkbox" name="for_deposit" value="1" checked style="accent-color:#22c55e;width:15px;height:15px">
                    Accept Deposits
                </label>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;font-weight:600">
                    <input type="checkbox" name="for_withdrawal" value="1" checked style="accent-color:#22c55e;width:15px;height:15px">
                    Accept Withdrawals
                </label>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;font-weight:600">
                    <input type="checkbox" name="is_active" value="1" checked style="accent-color:#22c55e;width:15px;height:15px">
                    Active
                </label>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;padding:11px">Add Wallet</button>
        </form>
    </div>

    {{-- Wallet List --}}
    <div>
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:12px">Configured Wallets</div>
        <div style="display:flex;flex-direction:column;gap:10px">
            @forelse($wallets as $w)
            <div class="a-card" style="padding:16px">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px">
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                            <span style="font-size:14px;font-weight:800">{{ $w->name }}</span>
                            <span style="background:rgba(255,255,255,0.06);border:1px solid var(--border);padding:2px 7px;border-radius:6px;font-size:11px;font-weight:700;color:var(--t3);font-family:monospace">{{ $w->symbol }}</span>
                            @if($w->network)<span style="font-size:11px;color:var(--t3)">{{ $w->network }}</span>@endif
                        </div>
                        <div style="font-family:monospace;font-size:11.5px;color:var(--t2);word-break:break-all;margin-bottom:8px;background:rgba(255,255,255,0.03);padding:8px 10px;border-radius:8px;border:1px solid var(--border)">
                            {{ $w->wallet_address }}
                        </div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            @if($w->for_deposit)  <span class="badge badge-green">Deposits</span>@endif
                            @if($w->for_withdrawal)<span class="badge badge-blue">Withdrawals</span>@endif
                            @if($w->is_active)     <span class="badge badge-green">Active</span>@else<span class="badge badge-ghost">Inactive</span>@endif
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;flex-shrink:0">
                        <a href="{{ route('admin.crypto.edit',$w) }}" class="btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.crypto.toggle',$w) }}" style="margin:0">
                            @csrf
                            <button class="btn-ghost btn-sm" style="{{ $w->is_active ? 'color:#fbbf24' : 'color:#4ade80' }}">
                                {{ $w->is_active ? 'Disable' : 'Enable' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.crypto.destroy',$w) }}" style="margin:0">
                            @csrf @method('DELETE')
                            <button class="btn-ghost btn-sm" style="color:#f87171" onclick="return confirm('Delete this wallet?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="a-card" style="padding:32px;text-align:center;color:var(--t3)">No wallets configured yet</div>
            @endforelse
        </div>
    </div>

</div>

@endsection
