@extends('emails.layout')
@section('subject','Withdrawal Request Received')
@section('body')
@php $name = $user->name ?? 'Investor'; @endphp

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Withdrawal Request Submitted ✅</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Hi <strong>{{ $name }}</strong>, we've received your withdrawal request. Our team will process it shortly and send the funds to your specified crypto address.
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff7f7;border:1px solid #fecdd3;border-radius:12px;margin-bottom:24px">
<tr><td style="padding:20px 24px;text-align:center">
    <div style="font-size:12px;font-weight:700;color:#9f1239;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Withdrawal Amount</div>
    <div style="font-size:36px;font-weight:900;color:#c8102e;letter-spacing:-1px">${{ number_format($amount ?? 0, 2) }}</div>
</td></tr>
</table>

@if(!empty($reference))
<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #f0f0f5;border-radius:10px;overflow:hidden;margin-bottom:24px">
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;width:40%;background:#fafafa">Reference</td>
    <td style="padding:11px 16px;font-size:13px;color:#111827;font-family:monospace">{{ $reference }}</td>
</tr>
</table>
@endif

<p style="margin:0 0 20px;font-size:14px;color:#4b5563;line-height:1.65;padding:14px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:10px">
    ⏳ <strong>Processing time:</strong> Withdrawals are typically processed within 24–48 hours. You'll receive a confirmation email once payment is sent.
</p>

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65">
    If you did not request this withdrawal, please contact our support team immediately to secure your account.
</p>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
    <a href="{{ url('/withdrawals') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
        Track My Withdrawal →
    </a>
</td></tr></table>
@endsection
