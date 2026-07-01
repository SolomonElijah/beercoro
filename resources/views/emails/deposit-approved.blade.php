@extends('emails.layout')
@section('subject','Your Deposit Has Been Approved ✅')
@section('body')
@php $name = $user->name ?? 'Investor'; @endphp

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Deposit Approved! 🎉</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    Great news, <strong>{{ $name }}</strong>! Your deposit has been verified and approved. The funds have been credited to your income wallet and are ready to use.
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:2px solid #86efac;border-radius:12px;margin-bottom:24px">
<tr><td style="padding:24px;text-align:center">
    <div style="font-size:12px;font-weight:700;color:#166534;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Amount Credited</div>
    <div style="font-size:40px;font-weight:900;color:#15803d;letter-spacing:-1px">${{ number_format($amount ?? 0, 2) }}</div>
    <div style="font-size:13px;color:#16a34a;margin-top:6px">✓ Added to your income wallet</div>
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

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65">
    You can now use your balance to purchase an investment plan and start earning daily income. Alternatively, browse available plans to find the best fit for your goals.
</p>

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
    <td align="center" style="padding-bottom:12px">
        <a href="{{ url('/products') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
            Browse Investment Plans →
        </a>
    </td>
</tr>
<tr>
    <td align="center">
        <a href="{{ url('/dashboard') }}" style="font-size:13px;color:#c8102e;text-decoration:none;font-weight:600">
            Go to Dashboard
        </a>
    </td>
</tr>
</table>
@endsection
