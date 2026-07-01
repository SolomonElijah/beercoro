@extends('emails.layout')
@section('subject','Deposit Could Not Be Approved')
@section('body')
@php $name = $user->name ?? 'Investor'; @endphp

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Deposit Not Approved ❌</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Hi <strong>{{ $name }}</strong>, unfortunately we were unable to approve your recent deposit. Please review the details below and resubmit if needed.
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #f0f0f5;border-radius:10px;overflow:hidden;margin-bottom:20px">
@if(!empty($amount))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;width:40%;background:#fafafa;border-bottom:1px solid #f0f0f5">Deposit Amount</td>
    <td style="padding:11px 16px;font-size:13.5px;color:#111827;font-weight:700;border-bottom:1px solid #f0f0f5">${{ number_format($amount, 2) }}</td>
</tr>
@endif
@if(!empty($reference))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa">Reference</td>
    <td style="padding:11px 16px;font-size:13px;color:#111827;font-family:monospace">{{ $reference }}</td>
</tr>
@endif
</table>

@if(!empty($note))
<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;margin-bottom:24px">
<tr><td style="padding:16px 18px">
    <div style="font-size:12px;font-weight:700;color:#9a3412;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Reason</div>
    <div style="font-size:14px;color:#7c2d12;line-height:1.6">{{ $note }}</div>
</td></tr>
</table>
@endif

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65">
    Common reasons for rejection include incorrect payment proof, wrong amount, or unverifiable transaction. Please ensure your screenshot clearly shows the transaction details and try again.
</p>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
    <a href="{{ url('/deposits/create') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
        Resubmit Deposit →
    </a>
</td></tr></table>
@endsection
