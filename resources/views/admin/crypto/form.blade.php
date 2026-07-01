@extends('layouts.admin')
@section('title','Edit Wallet')
@section('page-title','Edit Crypto Wallet')
@section('content')

<div style="margin-bottom:20px">
    <a href="{{ route('admin.crypto.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--t3);text-decoration:none">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Wallets
    </a>
</div>

<div style="max-width:520px">
    <div class="a-card" style="padding:24px">
        <form method="POST" action="{{ route('admin.crypto.update',$wallet) }}" style="display:flex;flex-direction:column;gap:14px">
            @csrf @method('PUT')

            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Name</label>
                <input type="text" name="name" value="{{ $wallet->name }}" class="a-input" style="width:100%" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                <div>
                    <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Symbol</label>
                    <input type="text" name="symbol" value="{{ $wallet->symbol }}" class="a-input" style="width:100%" required>
                </div>
                <div>
                    <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Network</label>
                    <input type="text" name="network" value="{{ $wallet->network }}" class="a-input" style="width:100%">
                </div>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Wallet Address</label>
                <input type="text" name="wallet_address" value="{{ $wallet->wallet_address }}" class="a-input" style="width:100%" required>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Instructions</label>
                <textarea name="instructions" class="a-input" style="width:100%;resize:none" rows="2">{{ $wallet->instructions }}</textarea>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;padding:12px;background:rgba(255,255,255,0.03);border-radius:10px;border:1px solid var(--border)">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;font-weight:600">
                    <input type="checkbox" name="for_deposit" value="1" {{ $wallet->for_deposit ? 'checked' : '' }} style="accent-color:#22c55e;width:15px;height:15px">
                    Accept Deposits
                </label>
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;font-weight:600">
                    <input type="checkbox" name="for_withdrawal" value="1" {{ $wallet->for_withdrawal ? 'checked' : '' }} style="accent-color:#22c55e;width:15px;height:15px">
                    Accept Withdrawals
                </label>
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;font-weight:600">
                    <input type="checkbox" name="is_active" value="1" {{ $wallet->is_active ? 'checked' : '' }} style="accent-color:#22c55e;width:15px;height:15px">
                    Active
                </label>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;padding:13px">Save Changes</button>
        </form>
    </div>
</div>

@endsection
