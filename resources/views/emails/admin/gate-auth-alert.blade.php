@extends('emails.layout')
@section('subject','[Admin] Gate Authorization Fee Submitted')
@section('body')

<h2 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#1a1a2e">Gate Fee Proof Submitted 🔐</h2>
<p style="margin:0 0 24px;font-size:15px;color:#4b5563;line-height:1.7">
    A user has submitted payment proof(s) for withdrawal gate authorization. Please review and approve or reject each proof.
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #f0f0f5;border-radius:10px;overflow:hidden;margin-bottom:24px">
    @if(!empty($user_name))
    <tr>
        <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;width:40%;background:#fafafa;border-bottom:1px solid #f0f0f5">User</td>
        <td style="padding:11px 16px;font-size:13.5px;color:#111827;font-weight:700;border-bottom:1px solid #f0f0f5">{{ $user_name }}</td>
    </tr>
    @endif
    @if(!empty($user_email))
    <tr>
        <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa;border-bottom:1px solid #f0f0f5">Email</td>
        <td style="padding:11px 16px;font-size:13px;color:#111827;border-bottom:1px solid #f0f0f5">{{ $user_email }}</td>
    </tr>
    @endif
    @if(!empty($gates_submitted))
    <tr>
        <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa;border-bottom:1px solid #f0f0f5">Gates Submitted</td>
        <td style="padding:11px 16px;font-size:13px;color:#111827;border-bottom:1px solid #f0f0f5">{{ $gates_submitted }}</td>
    </tr>
    @endif
    <tr>
        <td style="padding:11px 16px;font-size:13px;color:#6b7280;font-weight:600;background:#fafafa">Submitted At</td>
        <td style="padding:11px 16px;font-size:13px;color:#111827">{{ now()->format('M d, Y H:i') }}</td>
    </tr>
</table>

<p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.65;padding:14px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:10px">
    ⚡ <strong>Action required:</strong> Review the payment proofs in the admin panel. Approving will auto-generate and email an authorization code (for code-required gates) so the user can proceed with their withdrawal.
</p>

<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
    <a href="{{ url('/admin/gate-authorizations') }}" style="display:inline-block;background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 32px;border-radius:10px">
        Review in Admin Panel →
    </a>
</td></tr></table>

@endsection
