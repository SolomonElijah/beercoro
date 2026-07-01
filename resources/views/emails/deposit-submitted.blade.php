@extends('emails.layout')
@section('subject','Deposit Received — Under Review')
@section('body')
@php $name = $user->name ?? 'Investor'; @endphp

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Deposit Received ✅</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Hi <strong>{{ $name }}</strong>, we've received your deposit and our team is reviewing it. You'll receive a confirmation once approved — usually within 24 hours.
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;margin-bottom:24px">
<tr><td style="padding:20px 24px;text-align:center">
    <div style="font-size:12px;font-weight:700;color:#166534;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Deposit Amount</div>
    <div style="font-size:36px;font-weight:900;color:#15803d;letter-spacing:-1px">${{ number_format($amount ?? 0, 2) }}</div>
</td></tr>
</table>

<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #f0f0f5;border-radius:10px;overflow:hidden;margin-bottom:24px">
@if(!empty($reference))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;width:40%;background:#fafafa;border-bottom:1px solid #f0f0f5">Reference</td>
    <td style="padding:11px 16px;font-size:13px;color:#111827;font-family:monospace;border-bottom:1px solid #f0f0f5">{{ $reference }}</td>
</tr>
@endif
@if(!empty($crypto_symbol))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa">Crypto</td>
    <td style="padding:11px 16px;font-size:13px;color:#111827;font-weight:700">{{ $crypto_symbol }}</td>
</tr>
@endif
</table>

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65;padding:14px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:10px">
    ⏳ <strong>What's next?</strong> Our team will verify your payment proof and approve your deposit. Once approved, the funds will appear in your income wallet instantly.
</p>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
    <a href="{{ url('/deposits') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
        View My Deposits →
    </a>
</td></tr></table>
@endsection
