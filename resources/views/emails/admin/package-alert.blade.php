@extends('emails.layout')
@section('subject','[Admin] New Package Purchased')
@section('body')

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">New Package Purchased 🍺</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    A user has activated a new investment package. Their daily income will begin crediting automatically.
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:linear-gradient(135deg,#1a0010,#3b0020,#c8102e);border-radius:12px;margin-bottom:24px">
<tr><td style="padding:22px 24px;text-align:center">
    @if(!empty($package_name))
    <div style="font-size:13px;font-weight:700;color:rgba(255,255,255,0.65);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Package</div>
    <div style="font-size:22px;font-weight:900;color:#fff;margin-bottom:4px">{{ $package_name }}</div>
    @endif
    <div style="font-size:36px;font-weight:900;color:#fbbf24;letter-spacing:-1px;margin-top:8px">${{ number_format($amount ?? 0, 2) }}</div>
</td></tr>
</table>

<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #f0f0f5;border-radius:10px;overflow:hidden;margin-bottom:24px">
@if(!empty($user))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;width:40%;background:#fafafa;border-bottom:1px solid #f0f0f5">User</td>
    <td style="padding:11px 16px;font-size:13.5px;color:#111827;font-weight:700;border-bottom:1px solid #f0f0f5">{{ $user }}</td>
</tr>
@endif
@if(!empty($daily_income))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa;border-bottom:1px solid #f0f0f5">Daily Income</td>
    <td style="padding:11px 16px;font-size:13.5px;color:#15803d;font-weight:700;border-bottom:1px solid #f0f0f5">${{ number_format($daily_income, 2) }}/day</td>
</tr>
@endif
@if(!empty($validity_days))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa">Duration</td>
    <td style="padding:11px 16px;font-size:13.5px;color:#111827;font-weight:700">{{ $validity_days }} days</td>
</tr>
@endif
</table>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
    <a href="{{ url('/admin/users') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
        View in Admin Panel →
    </a>
</td></tr></table>
@endsection
