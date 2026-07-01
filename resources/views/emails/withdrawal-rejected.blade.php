@extends('emails.layout')
@section('subject','Withdrawal Rejected — Funds Refunded')
@section('body')
@php $name = $user->name ?? 'Investor'; @endphp

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Withdrawal Rejected ❌</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Hi <strong>{{ $name }}</strong>, unfortunately your withdrawal request could not be processed. The amount has been <strong>refunded back to your wallet</strong>.
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff7f7;border:1px solid #fecdd3;border-radius:12px;margin-bottom:24px">
<tr><td style="padding:20px 24px;text-align:center">
    <div style="font-size:12px;font-weight:700;color:#9f1239;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Refunded Amount</div>
    <div style="font-size:36px;font-weight:900;color:#c8102e;letter-spacing:-1px">${{ number_format($amount ?? 0, 2) }}</div>
    <div style="font-size:13px;color:#e11d48;margin-top:6px">↩ Returned to your wallet</div>
</td></tr>
</table>

@if(!empty($note))
<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;margin-bottom:24px">
<tr><td style="padding:16px 18px">
    <div style="font-size:12px;font-weight:700;color:#9a3412;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Reason for Rejection</div>
    <div style="font-size:14px;color:#7c2d12;line-height:1.65">{{ $note }}</div>
</td></tr>
</table>
@endif

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65">
    Your funds are safe and have been returned to your income wallet. You may submit a new withdrawal request after correcting the issue mentioned above.
</p>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
    <a href="{{ url('/withdrawals/create') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
        Request New Withdrawal →
    </a>
</td></tr></table>
@endsection
