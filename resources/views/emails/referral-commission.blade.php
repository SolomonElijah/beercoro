@extends('emails.layout')
@section('subject','You Earned a Referral Commission! 🤝')
@section('body')
@php $name = $user->name ?? 'Investor'; @endphp

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Referral Commission Earned! 🎊</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Excellent work, <strong>{{ $name }}</strong>!
    @if(!empty($referred_name))
    <strong>{{ $referred_name }}</strong> just purchased an investment plan using your referral link, and you've earned a commission!
    @else
    Someone you referred just purchased an investment plan, and you've earned a commission!
    @endif
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:linear-gradient(135deg,#fffbeb,#fef3c7);border:2px solid #fde68a;border-radius:14px;margin-bottom:24px">
<tr><td style="padding:26px 24px;text-align:center">
    <div style="font-size:13px;font-weight:700;color:#92400e;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">Commission Earned</div>
    <div style="font-size:44px;font-weight:900;color:#b45309;letter-spacing:-1.5px;line-height:1">${{ number_format($amount ?? 0, 2) }}</div>
    <div style="font-size:13px;color:#d97706;margin-top:8px">✓ Added to your referral wallet</div>
</td></tr>
</table>

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65">
    This commission has been added to your referral wallet. Keep growing your network — every new referral that purchases a plan earns you another commission!
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;margin-bottom:24px">
<tr><td style="padding:14px 18px">
    <p style="margin:0;font-size:13.5px;color:#166534;line-height:1.6">
        🔓 <strong>Unlock referral withdrawals</strong> by reaching the referral target. Check your team page to see your progress!
    </p>
</td></tr>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
    <td align="center" style="padding-bottom:12px">
        <a href="{{ url('/team') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
            View My Team →
        </a>
    </td>
</tr>
<tr>
    <td align="center">
        <a href="{{ url('/dashboard') }}" style="font-size:13px;color:#c8102e;text-decoration:none;font-weight:600">Go to Dashboard</a>
    </td>
</tr>
</table>
@endsection
