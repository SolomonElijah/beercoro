@extends('layouts.admin')
@section('title','Create User')
@section('page-title','Create User')
@section('content')

<div style="margin-bottom:20px">
    <a href="{{ route('admin.users.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--t3);text-decoration:none">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Users
    </a>
</div>

<div style="max-width:520px">
    <div class="a-card" style="padding:24px">
        <h3 style="font-size:16px;font-weight:800;margin-bottom:20px;letter-spacing:-0.3px">New User Account</h3>

        <form method="POST" action="{{ route('admin.users.store') }}" style="display:flex;flex-direction:column;gap:16px">
            @csrf

            <div>
                <label style="display:block;font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;margin-bottom:7px">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="a-input" style="width:100%" placeholder="John Doe">
            </div>

            <div>
                <label style="display:block;font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;margin-bottom:7px">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="a-input" style="width:100%" placeholder="john@example.com">
            </div>

            <div>
                <label style="display:block;font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;margin-bottom:7px">Phone <span style="font-weight:400;text-transform:none;opacity:.6">(optional)</span></label>
                <input type="tel" name="phone" value="{{ old('phone') }}"
                       class="a-input" style="width:100%" placeholder="+1 234 567 8900">
            </div>

            <div>
                <label style="display:block;font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;margin-bottom:7px">Password</label>
                <input type="password" name="password" required
                       class="a-input" style="width:100%" placeholder="Min. 8 characters">
            </div>

            <div>
                <label style="display:block;font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;margin-bottom:7px">Referral Code <span style="font-weight:400;text-transform:none;opacity:.6">(optional)</span></label>
                <input type="text" name="ref" value="{{ old('ref') }}"
                       class="a-input" style="width:100%" placeholder="Referrer's code">
                <div style="font-size:11px;color:var(--t3);margin-top:5px">Leave blank if no referrer</div>
            </div>

            <div style="padding-top:4px">
                <button type="submit" class="btn-primary" style="width:100%;padding:13px">Create User Account</button>
            </div>
        </form>
    </div>
</div>

@endsection
