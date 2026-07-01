@extends('emails.layout')
@section('subject','Investment Plan Activated 🍺')
@section('body')
@php $name = $user->name ?? 'Investor'; @endphp

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Plan Activated! 🚀</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Congratulations, <strong>{{ $name }}</strong>! Your investment plan is now active. Daily income will be automatically credited to your account every 24 hours.
</p>

{{-- Plan card --}}
<table width="100%" cellpadding="0" cellspacing="0" style="background:linear-gradient(135deg,#1a0010,#3b0020,#c8102e);border-radius:14px;margin-bottom:24px">
<tr><td style="padding:24px;text-align:center">
    <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,0.65);text-transform:uppercase;letter-spacing:1px;margin-bottom:8px">Active Plan</div>
    <div style="font-size:24px;font-weight:900;color:#fff;letter-spacing:-0.5px;margin-bottom:16px">{{ $package_name ?? 'Investment Plan' }}</div>
    <table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td style="text-align:center;padding:0 8px">
            <div style="font-size:10px;font-weight:700;color:rgba(255,255,255,0.55);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Daily Income</div>
            <div style="font-size:22px;font-weight:800;color:#4ade80">${{ number_format($daily_income ?? 0, 2) }}</div>
        </td>
        <td style="text-align:center;padding:0 8px;border-left:1px solid rgba(255,255,255,0.15)">
            <div style="font-size:10px;font-weight:700;color:rgba(255,255,255,0.55);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Duration</div>
            <div style="font-size:22px;font-weight:800;color:#fbbf24">{{ $validity_days ?? '—' }} days</div>
        </td>
        <td style="text-align:center;padding:0 8px;border-left:1px solid rgba(255,255,255,0.15)">
            <div style="font-size:10px;font-weight:700;color:rgba(255,255,255,0.55);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Invested</div>
            <div style="font-size:22px;font-weight:800;color:#fff">${{ number_format($amount ?? 0, 2) }}</div>
        </td>
    </tr>
    </table>
</td></tr>
</table>

<p style="margin:0 0 20px;font-size:14px;color:#4b5563;line-height:1.65;padding:14px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px">
    💰 Your first daily income of <strong style="color:#15803d">${{ number_format($daily_income ?? 0, 2) }}</strong> will be credited within 24 hours. Sit back and watch your balance grow!
</p>

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65">
    Want to earn even more? Share your referral link with friends — you'll earn a commission every time someone purchases a plan.
</p>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
    <a href="{{ url('/dashboard') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
        View My Dashboard →
    </a>
</td></tr></table>
@endsection
