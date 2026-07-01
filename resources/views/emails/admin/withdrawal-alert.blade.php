@extends('emails.layout')
@section('subject','[Admin] New Withdrawal Request')
@section('body')

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">New Withdrawal Request 💸</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    A user has submitted a withdrawal request. Please review and process it from the admin panel.
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:#fff7f7;border:1px solid #fecdd3;border-radius:12px;margin-bottom:24px">
<tr><td style="padding:18px 24px;text-align:center">
    <div style="font-size:12px;font-weight:700;color:#9f1239;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Withdrawal Amount</div>
    <div style="font-size:36px;font-weight:900;color:#c8102e;letter-spacing:-1px">${{ number_format($amount ?? 0, 2) }}</div>
</td></tr>
</table>

<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #f0f0f5;border-radius:10px;overflow:hidden;margin-bottom:24px">
@if(!empty($user))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;width:40%;background:#fafafa;border-bottom:1px solid #f0f0f5">User</td>
    <td style="padding:11px 16px;font-size:13.5px;color:#111827;font-weight:700;border-bottom:1px solid #f0f0f5">{{ $user }}</td>
</tr>
@endif
@if(!empty($reference))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa;border-bottom:1px solid #f0f0f5">Reference</td>
    <td style="padding:11px 16px;font-size:13px;color:#111827;font-family:monospace;border-bottom:1px solid #f0f0f5">{{ $reference }}</td>
</tr>
@endif
@if(!empty($crypto))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa;border-bottom:1px solid #f0f0f5">Crypto</td>
    <td style="padding:11px 16px;font-size:13.5px;color:#111827;font-weight:700;border-bottom:1px solid #f0f0f5">{{ $crypto }}</td>
</tr>
@endif
@if(!empty($wallet_type))
<tr>
    <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa">Wallet</td>
    <td style="padding:11px 16px;font-size:13.5px;color:#111827;text-transform:capitalize">{{ $wallet_type }}</td>
</tr>
@endif
</table>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
    <a href="{{ url('/admin/withdrawals') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
        Process in Admin Panel →
    </a>
</td></tr></table>
@endsection
