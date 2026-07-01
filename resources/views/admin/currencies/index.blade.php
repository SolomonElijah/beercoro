@extends('layouts.admin')
@section('title','Currencies')
@section('page-title','Multi-Currency')
@section('content')

<div style="display:grid;grid-template-columns:340px 1fr;gap:20px">

    {{-- Add Currency --}}
    <div class="a-card" style="padding:20px;align-self:start">
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:16px">Add Currency</div>
        <form method="POST" action="{{ route('admin.currencies.store') }}" style="display:flex;flex-direction:column;gap:12px">
            @csrf
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Currency Name</label>
                <input type="text" name="name" placeholder="e.g. US Dollar" class="a-input" style="width:100%" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px">
                <div>
                    <label style="font-size:10px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:5px">Code</label>
                    <input type="text" name="code" placeholder="USD" maxlength="3" class="a-input" style="width:100%" required>
                </div>
                <div>
                    <label style="font-size:10px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:5px">Symbol</label>
                    <input type="text" name="symbol" placeholder="$" class="a-input" style="width:100%" required>
                </div>
                <div>
                    <label style="font-size:10px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:5px">Decimals</label>
                    <input type="number" name="decimal_places" placeholder="2" value="2" class="a-input" style="width:100%" required>
                </div>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Rate (1 USD = X)</label>
                <input type="number" step="0.000001" name="rate_to_usd" placeholder="e.g. 1600 for NGN" class="a-input" style="width:100%" required>
                <div style="font-size:11px;color:var(--t3);margin-top:4px">How many units of this currency equal 1 USD</div>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;padding:11px">Add Currency</button>
        </form>
    </div>

    {{-- Currency List --}}
    <div>
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:12px">Active Currencies</div>
        <div style="display:flex;flex-direction:column;gap:10px">
            @forelse($currencies as $c)
            <div class="a-card" style="padding:16px">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px">
                    <div style="display:flex;align-items:center;gap:12px">
                        <div style="font-size:22px;font-weight:800;color:var(--t1);width:36px;text-align:center">{{ $c->symbol }}</div>
                        <div>
                            <div style="font-size:14px;font-weight:800">{{ $c->name }}</div>
                            <div style="font-size:11.5px;color:var(--t3);margin-top:2px">{{ $c->code }} · 1 USD = {{ $c->rate_to_usd }} {{ $c->code }}</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:6px;align-items:center">
                        @if($c->is_default)<span class="badge badge-gold">Default</span>@endif
                        @if($c->is_active)<span class="badge badge-green">Active</span>@else<span class="badge badge-ghost">Off</span>@endif
                    </div>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;padding-top:12px;border-top:1px solid var(--border)">
                    @if(!$c->is_default)
                    <form method="POST" action="{{ route('admin.currencies.default',$c) }}" style="margin:0">
                        @csrf
                        <button class="btn-ghost btn-sm" style="color:#fbbf24">Set Default</button>
                    </form>
                    @endif
                    <form method="POST" action="{{ route('admin.currencies.toggle',$c) }}" style="margin:0">
                        @csrf
                        <button class="btn-ghost btn-sm" style="{{ $c->is_active ? 'color:#fbbf24' : 'color:#4ade80' }}">
                            {{ $c->is_active ? 'Disable' : 'Enable' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.currencies.update',$c) }}" style="margin:0;display:flex;align-items:center;gap:6px">
                        @csrf @method('PUT')
                        <input type="number" step="0.000001" name="rate_to_usd" value="{{ $c->rate_to_usd }}"
                               class="a-input" style="width:100px;padding:6px 10px;font-size:12px"
                               title="Edit rate — loses focus to save">
                        <button type="submit" class="btn-ghost btn-sm">Update Rate</button>
                    </form>
                    @if(!$c->is_default)
                    <form method="POST" action="{{ route('admin.currencies.destroy',$c) }}" style="margin:0">
                        @csrf @method('DELETE')
                        <button class="btn-ghost btn-sm" style="color:#f87171" onclick="return confirm('Delete this currency?')">Delete</button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <div class="a-card" style="padding:32px;text-align:center;color:var(--t3)">No currencies configured</div>
            @endforelse
        </div>
    </div>

</div>

@endsection
