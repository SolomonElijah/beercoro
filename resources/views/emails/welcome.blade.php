@extends('emails.layout')
@section('subject','Welcome to '.setting('site_name','BW Beers'))
@section('body')
@php $name = $user->name ?? 'Investor'; $siteName = setting('site_name','BW Beers'); @endphp

<h2 style="margin:0 0 8px;font-size:22px;font-weight:800;color:#1a1a2e;letter-spacing:-0.4px">Welcome, {{ $name }}! 🎉</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Your account has been created successfully. You're now part of the <strong>{{ $siteName }}</strong> investment community — where your money works for you every single day.
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff7f7;border:1px solid #fecdd3;border-radius:12px;margin-bottom:28px">
<tr><td style="padding:22px 24px">
    <p style="margin:0 0 14px;font-size:13px;font-weight:700;color:#9f1239;text-transform:uppercase;letter-spacing:0.6px">Your Next Steps</p>
    @foreach([['💳','Make a Deposit','Fund your account using crypto to get started.'],['🍺','Choose a Plan','Browse investment plans and start earning daily income.'],['🤝','Invite Friends','Share your referral link and earn commissions.'],['💸','Withdraw Anytime','Cash out your earnings whenever you\'re ready.']] as [$icon,$title,$desc])
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:12px"><tr>
        <td style="width:30px;font-size:20px;vertical-align:top;padding-top:1px">{{ $icon }}</td>
        <td style="padding-left:10px"><div style="font-size:13.5px;font-weight:700;color:#1f2937;margin-bottom:2px">{{ $title }}</div><div style="font-size:12.5px;color:#6b7280">{{ $desc }}</div></td>
    </tr></table>
    @endforeach
</td></tr>
</table>

<p style="margin:0 0 6px;font-size:14px;color:#6b7280">Your referral code:</p>
<div style="font-family:monospace;font-size:22px;font-weight:800;color:#c8102e;letter-spacing:4px;text-align:center;margin-bottom:28px">{{ $user->referral_code }}</div>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding-bottom:24px">
    <a href="{{ url('/dashboard') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14.5px;font-weight:700;padding:14px 36px;border-radius:10px">
        Go to My Dashboard →
    </a>
</td></tr></table>

<p style="margin:0;font-size:12.5px;color:#9ca3af;border-top:1px solid #f3f4f6;padding-top:18px">
    If you did not create this account, please ignore this email or contact support immediately.
</p>
@endsection
