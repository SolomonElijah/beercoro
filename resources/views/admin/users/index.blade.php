@extends('layouts.admin')
@section('title','Users')
@section('page-title','Users')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px">
    <div>
        <h2 style="font-size:20px;font-weight:800;letter-spacing:-0.4px">All Users</h2>
        <p style="font-size:13px;color:var(--t3);margin-top:2px">{{ $users->total() }} total accounts</p>
    </div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <form method="GET" style="display:flex;gap:8px">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email…"
                   class="a-input" style="min-width:200px">
            <button type="submit" class="btn-ghost">Search</button>
        </form>
        <a href="{{ route('admin.users.create') }}" class="btn-primary">+ Create User</a>
    </div>
</div>

<div class="a-card">
    <div style="overflow-x:auto">
        <table class="a-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Income Wallet</th>
                    <th>Referral Wallet</th>
                    <th>Plans</th>
                    <th>Referrals</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#c8102e,#ff3a58);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:#fff;flex-shrink:0">
                                {{ strtoupper(substr($u->name,0,1)) }}
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:13.5px">{{ $u->name }}</div>
                                <div style="font-size:11px;color:var(--t3)">{{ $u->email }}</div>
                                <div style="font-size:10px;color:var(--t3);margin-top:1px">{{ $u->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-weight:800;color:#4ade80;font-size:14px">${{ number_format($u->income_wallet,2) }}</td>
                    <td style="color:#fbbf24;font-weight:700">${{ number_format($u->referral_wallet,2) }}</td>
                    <td style="text-align:center"><span style="background:rgba(139,92,246,0.15);color:#a78bfa;border:1px solid rgba(139,92,246,0.25);padding:2px 10px;border-radius:99px;font-size:12px;font-weight:700">{{ $u->packages_count }}</span></td>
                    <td style="text-align:center;color:var(--t2)">{{ $u->referrals_count }}</td>
                    <td>
                        @if($u->is_active)
                        <span class="badge badge-green">Active</span>
                        @else
                        <span class="badge badge-red">Suspended</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center">
                            <a href="{{ route('admin.users.show',$u) }}" class="btn-ghost btn-sm">View</a>
                            <form method="POST" action="{{ route('admin.users.toggle',$u) }}" style="margin:0">
                                @csrf
                                <button class="btn-ghost btn-sm" style="{{ $u->is_active ? 'color:#fbbf24' : 'color:#4ade80' }}">
                                    {{ $u->is_active ? 'Suspend' : 'Activate' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:var(--t3)">No users found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:14px 16px;border-top:1px solid var(--border)">{{ $users->links() }}</div>
</div>

@endsection
