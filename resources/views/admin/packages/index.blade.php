@extends('layouts.admin')
@section('title','Packages')
@section('page-title','Investment Packages')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
    <div>
        <h2 style="font-size:20px;font-weight:800;letter-spacing:-0.4px">Investment Packages</h2>
        <p style="font-size:13px;color:var(--t3);margin-top:2px">{{ $packages->count() }} packages configured</p>
    </div>
    <a href="{{ route('admin.packages.create') }}" class="btn-primary">+ Add Package</a>
</div>

<div class="a-card">
    <div style="overflow-x:auto">
        <table class="a-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Tier</th>
                    <th>Price</th>
                    <th>Daily Income</th>
                    <th>Days</th>
                    <th>Total Return</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($packages as $p)
                <tr>
                    <td style="font-weight:800;font-size:13.5px">{{ $p->name }}</td>
                    <td>
                        <span class="badge {{ $p->tier==='svip' ? 'badge-gold' : 'badge-blue' }}">{{ strtoupper($p->tier) }}</span>
                    </td>
                    <td style="font-weight:700;color:var(--t1)">${{ number_format($p->price_usd,2) }}</td>
                    <td style="color:#4ade80;font-weight:700">${{ number_format($p->daily_income_usd,2) }}</td>
                    <td style="color:var(--t2)">{{ $p->validity_days }}d</td>
                    <td style="color:#fbbf24;font-weight:700">${{ number_format($p->total_income_usd,2) }}</td>
                    <td>
                        @if($p->is_active)
                        <span class="badge badge-green">Active</span>
                        @else
                        <span class="badge badge-ghost">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('admin.packages.edit',$p) }}" class="btn-ghost btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.packages.toggle',$p) }}" style="margin:0">
                                @csrf
                                <button class="btn-ghost btn-sm" style="{{ $p->is_active ? 'color:#fbbf24' : 'color:#4ade80' }}">
                                    {{ $p->is_active ? 'Disable' : 'Enable' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.packages.destroy',$p) }}" style="margin:0">
                                @csrf @method('DELETE')
                                <button class="btn-ghost btn-sm" style="color:#f87171" onclick="return confirm('Delete this package?')">Del</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--t3)">No packages yet. Create your first one.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
