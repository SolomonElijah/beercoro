@extends('emails.layout')
@section('subject','Daily Income Credited 💰')
@section('body')
@php $name = $user->name ?? 'Investor'; @endphp

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Daily Income Credited! 💰</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Hi <strong>{{ $name }}</strong>, your daily investment income has just been credited to your account. Keep earning every day!
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:2px solid #86efac;border-radius:14px;margin-bottom:24px">
<tr><td style="padding:26px 24px;text-align:center">
    <div style="font-size:13px;font-weight:700;color:#166534;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">Income Credited Today</div>
    <div style="font-size:44px;font-weight:900;color:#15803d;letter-spacing:-1.5px;line-height:1">${{ number_format($amount ?? 0, 2) }}</div>
    @if(!empty($package_name))
    <div style="font-size:13px;color:#16a34a;margin-top:10px;font-weight:600">from {{ $package_name }}</div>
    @endif
</td></tr>
</table>

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65">
    This amount has been added to your income wallet. You can withdraw it at any time or let it grow. Daily income continues to be credited automatically for the remaining duration of your plan.
</p>

{{-- Tip --}}
<table width="100%" cellpadding="0" cellspacing="0" style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;margin-bottom:24px">
<tr><td style="padding:14px 18px">
    <p style="margin:0;font-size:13.5px;color:#92400e;line-height:1.6">
        💡 <strong>Tip:</strong> Invite friends using your referral link and earn a bonus commission on top of your daily income!
    </p>
</td></tr>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
    <td align="center" style="padding-bottom:12px">
        <a href="{{ url('/withdrawals/create') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
            Withdraw Earnings →
        </a>
    </td>
</tr>
<tr>
    <td align="center">
        <a href="{{ url('/dashboard') }}" style="font-size:13px;color:#c8102e;text-decoration:none;font-weight:600">View Dashboard</a>
    </td>
</tr>
</table>
@endsection
