@extends('emails.layout')
@section('subject', 'Your Gate Authorization Code 🔐')
@section('body')
@php $name = $user->name ?? 'Investor'; @endphp

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Authorization Code 🔐</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Hi <strong>{{ $name }}</strong>, your payment for <strong>{{ $gate_label ?? 'Gate Fee' }}</strong> has been verified and approved. Below is your unique authorization code.
</p>

{{-- Code block --}}
<table width="100%" cellpadding="0" cellspacing="0" style="background:linear-gradient(135deg,#1a0010,#3b0020,#c8102e);border-radius:16px;margin-bottom:24px">
<tr><td style="padding:28px 24px;text-align:center">
    <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:1.5px;margin-bottom:14px">Your Authorization Code</div>
    <div style="font-family:monospace;font-size:32px;font-weight:900;color:#fff;letter-spacing:4px;background:rgba(255,255,255,.1);display:inline-block;padding:14px 24px;border-radius:10px;border:1px solid rgba(255,255,255,.2)">
        {{ $code ?? '—' }}
    </div>
    <div style="font-size:12px;color:rgba(255,255,255,.5);margin-top:12px">Keep this code safe. Do not share it with anyone.</div>
</td></tr>
</table>

{{-- Details --}}
<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #f0f0f5;border-radius:10px;overflow:hidden;margin-bottom:24px">
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;width:40%;background:#fafafa;border-bottom:1px solid #f0f0f5">Gate</td>
    <td style="padding:11px 16px;font-size:13.5px;color:#111827;font-weight:700;border-bottom:1px solid #f0f0f5">{{ $gate_label ?? '—' }}</td>
</tr>
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa;border-bottom:1px solid #f0f0f5">Fee Paid</td>
    <td style="padding:11px 16px;font-size:13.5px;color:#15803d;font-weight:700;border-bottom:1px solid #f0f0f5">${{ number_format($amount ?? 0, 2) }}</td>
</tr>
@if(!empty($reference))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa">Withdrawal Ref</td>
    <td style="padding:11px 16px;font-size:13px;color:#111827;font-family:monospace">{{ $reference }}</td>
</tr>
@endif
</table>

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65;padding:14px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px">
    ✅ Your fee has been cleared. Your withdrawal will be processed once all required authorizations are approved by our team.
</p>

<p style="margin:0 0 24px;font-size:13.5px;color:#9ca3af;line-height:1.6">
    If you did not request this withdrawal or have not paid any fee, please contact our support team immediately.
</p>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
    <a href="{{ url('/withdrawals') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
        Track My Withdrawal →
    </a>
</td></tr></table>
@endsection
