@extends('layouts.admin')
@section('title','Withdrawal Review')
@section('page-title','Withdrawal Review')
@section('content')

<div style="margin-bottom:20px">
    <a href="{{ route('admin.withdrawals.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--t3);text-decoration:none">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Withdrawals
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">

    {{-- Withdrawal Info --}}
    <div class="a-card" style="padding:20px">
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:16px">Withdrawal Info</div>
        <div style="display:flex;flex-direction:column;gap:10px">
            @foreach([
                ['Reference',   '<span style="font-family:monospace;font-size:12px">'.$withdrawal->reference.'</span>'],
                ['User',        $withdrawal->user->name],
                ['Wallet',      ucfirst($withdrawal->wallet_type)],
                ['Amount',      '<span style="color:#f87171;font-weight:800;font-size:15px">$'.number_format($withdrawal->amount_usd,2).'</span>'],
                ['Crypto',      $withdrawal->crypto_symbol],
                ['Address',     '<span style="font-family:monospace;font-size:11px;word-break:break-all">'.$withdrawal->crypto_address.'</span>'],
                ['Submitted',   $withdrawal->created_at->format('M d, Y H:i')],
            ] as [$label,$val])
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;padding-bottom:10px;border-bottom:1px solid var(--border)">
                <span style="font-size:12px;font-weight:700;color:var(--t3);flex-shrink:0;min-width:80px">{{ $label }}</span>
                <span style="font-size:13.5px;text-align:right">{!! $val !!}</span>
            </div>
            @endforeach
            <div style="display:flex;justify-content:space-between;align-items:center">
                <span style="font-size:12px;font-weight:700;color:var(--t3)">Status</span>
                @if($withdrawal->status==='paid')           <span class="badge badge-green">Paid</span>
                @elseif($withdrawal->status==='rejected')   <span class="badge badge-red">Rejected</span>
                @elseif($withdrawal->status==='gate_pending')<span class="badge badge-blue">Fee Pending</span>
                @else                                        <span class="badge badge-gold">Pending</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Fee Payments & Authorization Codes --}}
    @if($withdrawal->gatePayments->count() > 0)
    <div class="a-card" style="padding:20px">
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:16px">Fee Payments & Authorization Codes</div>
        <div style="display:flex;flex-direction:column;gap:14px">
            @foreach($withdrawal->gatePayments as $gp)
            <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:12px;padding:16px">

                {{-- Header --}}
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px">
                    <div>
                        <div style="font-size:14px;font-weight:800">{{ $gp->gate->label ?? 'Fee' }}</div>
                        <div style="font-size:13px;font-weight:800;color:#fbbf24;margin-top:2px">${{ number_format($gp->amount_usd,2) }}</div>
                    </div>
                    @if($gp->status==='approved')   <span class="badge badge-green">Approved</span>
                    @elseif($gp->status==='rejected')<span class="badge badge-red">Rejected</span>
                    @else                            <span class="badge badge-gold">Pending</span>
                    @endif
                </div>

                {{-- Proof image --}}
                @if($gp->proof_image)
                <img src="{{ asset('storage/'.$gp->proof_image) }}" alt="Proof"
                     style="width:100%;height:110px;object-fit:cover;border-radius:8px;border:1px solid var(--border);margin-bottom:12px;cursor:zoom-in"
                     onclick="window.open(this.src,'_blank')">
                @endif

                {{-- Authorization code (only for gates that require one) --}}
                @if($gp->gate && $gp->gate->requires_code)
                    @if($gp->authorization_code)
                    <div style="background:rgba(200,16,46,0.08);border:1px solid rgba(200,16,46,0.2);border-radius:10px;padding:12px 14px;margin-bottom:12px">
                        <div style="font-size:10.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:6px">Authorization Code — Sent to User</div>
                        <div style="font-family:monospace;font-size:20px;font-weight:900;color:#ff3a58;letter-spacing:3px">{{ $gp->authorization_code }}</div>
                    </div>
                    @endif
                @else
                {{-- No code needed — just a fee payment --}}
                <div style="padding:8px 12px;border-radius:8px;background:rgba(99,102,241,0.07);border:1px solid rgba(99,102,241,0.15);font-size:12px;color:#818cf8;margin-bottom:12px">
                    ℹ️ This gate is a fee payment only — no authorization code is generated.
                </div>
                @endif

                {{-- Actions --}}
                <div style="display:flex;flex-direction:column;gap:8px">
                    @if($gp->status === 'pending')
                    <div style="display:flex;gap:8px">
                        <form method="POST" action="{{ route('admin.withdrawals.gate.approve',$gp) }}" style="flex:1;margin:0">
                            @csrf
                            <button class="btn-primary btn-success" style="width:100%;padding:9px;font-size:12px">
                                ✅ Approve{{ ($gp->gate && $gp->gate->requires_code) ? ' + Generate Code' : '' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.withdrawals.gate.reject',$gp) }}" style="flex:1;margin:0">
                            @csrf
                            <input type="hidden" name="note" value="Rejected by admin">
                            <button style="width:100%;padding:9px;font-size:12px;border-radius:8px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);color:#f87171;font-weight:700;cursor:pointer">❌ Reject</button>
                        </form>
                    </div>
                    @endif

                    {{-- Manual code send — only show if gate requires a code --}}
                    @if($gp->gate && $gp->gate->requires_code)
                    <form method="POST" action="{{ route('admin.withdrawals.gate.send-code',$gp) }}" style="margin:0"
                          onsubmit="return confirm('Generate a NEW code and email it to {{ addslashes($gp->user->email) }}?')">
                        @csrf
                        <button class="btn-ghost" style="width:100%;padding:9px;font-size:12.5px;color:#818cf8">
                            {{ $gp->authorization_code ? '🔄 Regenerate & Resend Code' : '📧 Generate & Send Code Manually' }}
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

{{-- Final Action --}}
@if($withdrawal->status === 'pending')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <form method="POST" action="{{ route('admin.withdrawals.approve',$withdrawal) }}" class="a-card" style="padding:20px">
        @csrf
        <div style="font-size:15px;font-weight:800;color:#4ade80;margin-bottom:10px">✅ Approve & Mark Paid</div>
        <p style="font-size:13px;color:var(--t3);margin-bottom:16px">
            Confirm you have sent <strong style="color:#4ade80">${{ number_format($withdrawal->amount_usd,2) }}</strong> in {{ $withdrawal->crypto_symbol }} to:<br>
            <code style="font-size:11px;color:var(--t2);word-break:break-all">{{ $withdrawal->crypto_address }}</code>
        </p>
        <button class="btn-primary btn-success" style="width:100%;padding:12px"
                onclick="return confirm('Confirm payment sent to user?')">Mark as Paid</button>
    </form>

    <form method="POST" action="{{ route('admin.withdrawals.reject',$withdrawal) }}" class="a-card" style="padding:20px">
        @csrf
        <div style="font-size:15px;font-weight:800;color:#f87171;margin-bottom:10px">❌ Reject & Refund</div>
        <p style="font-size:13px;color:var(--t3);margin-bottom:14px">The amount will be refunded to the user's wallet.</p>
        <div style="margin-bottom:14px">
            <label style="font-size:11.5px;font-weight:700;color:var(--t3);display:block;margin-bottom:6px">Rejection Reason *</label>
            <textarea name="note" rows="2" class="a-input" style="width:100%;resize:none" placeholder="Reason for rejection…" required></textarea>
        </div>
        <button style="width:100%;padding:12px;border-radius:11px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);color:#f87171;font-size:14px;font-weight:700;cursor:pointer"
                onclick="return confirm('Reject and refund user?')">Reject & Refund</button>
    </form>
</div>
@endif

@endsection
