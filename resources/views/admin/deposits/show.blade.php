@extends('layouts.admin')
@section('title','Deposit Review')
@section('page-title','Deposit Review')
@section('content')

<div style="margin-bottom:20px">
    <a href="{{ route('admin.deposits.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--t3);text-decoration:none">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Deposits
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">

    {{-- Deposit Info --}}
    <div class="a-card" style="padding:20px">
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:16px">Deposit Info</div>
        <div style="display:flex;flex-direction:column;gap:10px">
            @foreach([
                ['Reference',  '<span style="font-family:monospace;font-size:12px">'.$deposit->reference.'</span>'],
                ['User',       $deposit->user->name.' <span style="color:var(--t3);font-size:11px">('.$deposit->user->email.')</span>'],
                ['Amount',     '<span style="color:#4ade80;font-weight:800;font-size:15px">$'.number_format($deposit->amount_usd,2).'</span>'],
                ['Method',     $deposit->method === 'bank' ? 'Bank Transfer' : ($deposit->method === 'paypal' ? 'PayPal' : $deposit->crypto_symbol)],
                ...($deposit->method === 'crypto' ? [['Network', $deposit->cryptoWallet->network ?? '—']] : []),
                ['Payment Ref', '<span style="font-family:monospace;font-size:11px;word-break:break-all;">'.($deposit->tx_hash ?? 'Not provided').'</span>'],
                ['Submitted',  $deposit->created_at->format('M d, Y H:i')],
            ] as [$label, $val])
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;padding-bottom:10px;border-bottom:1px solid var(--border)">
                <span style="font-size:12px;font-weight:700;color:var(--t3);flex-shrink:0;min-width:80px">{{ $label }}</span>
                <span style="font-size:13.5px;text-align:right">{!! $val !!}</span>
            </div>
            @endforeach
            <div style="display:flex;justify-content:space-between;align-items:center">
                <span style="font-size:12px;font-weight:700;color:var(--t3)">Status</span>
                @if($deposit->status==='approved')   <span class="badge badge-green">Approved</span>
                @elseif($deposit->status==='rejected')<span class="badge badge-red">Rejected</span>
                @else                                 <span class="badge badge-gold">Pending</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Payment Proof --}}
    <div class="a-card" style="padding:20px">
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:16px">Payment Proof</div>
        @if($deposit->proof_image)
        <img src="{{ asset('storage/'.$deposit->proof_image) }}" alt="Proof"
             style="width:100%;border-radius:12px;border:1px solid var(--border);cursor:zoom-in"
             onclick="window.open(this.src,'_blank')">
        <div style="font-size:11px;color:var(--t3);margin-top:8px;text-align:center">Click image to open full size</div>
        @else
        <div style="text-align:center;padding:40px 0;color:var(--t3);font-size:13px;background:rgba(255,255,255,0.02);border-radius:12px;border:1px dashed var(--border)">
            No screenshot uploaded
        </div>
        @endif
    </div>
</div>

{{-- Approve / Reject --}}
@if($deposit->isPending())
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <form method="POST" action="{{ route('admin.deposits.approve',$deposit) }}" class="a-card" style="padding:20px">
        @csrf
        <div style="font-size:15px;font-weight:800;color:#4ade80;margin-bottom:12px">✅ Approve Deposit</div>
        <p style="font-size:13px;color:var(--t3);margin-bottom:14px">This will credit <strong style="color:#4ade80">${{ number_format($deposit->amount_usd,2) }}</strong> to <strong>{{ $deposit->user->name }}</strong>'s income wallet.</p>
        <div style="margin-bottom:14px">
            <label style="font-size:11.5px;font-weight:700;color:var(--t3);display:block;margin-bottom:6px">Admin Note (optional)</label>
            <textarea name="note" rows="2" class="a-input" style="width:100%;resize:none" placeholder="e.g. Payment confirmed"></textarea>
        </div>
        <button type="submit" class="btn-primary btn-success" style="width:100%;padding:12px"
                onclick="return confirm('Approve this deposit and credit user wallet?')">Approve & Credit Wallet</button>
    </form>

    <form method="POST" action="{{ route('admin.deposits.reject',$deposit) }}" class="a-card" style="padding:20px">
        @csrf
        <div style="font-size:15px;font-weight:800;color:#f87171;margin-bottom:12px">❌ Reject Deposit</div>
        <p style="font-size:13px;color:var(--t3);margin-bottom:14px">The deposit will be marked rejected and no wallet credit will be issued.</p>
        <div style="margin-bottom:14px">
            <label style="font-size:11.5px;font-weight:700;color:var(--t3);display:block;margin-bottom:6px">Rejection Reason *</label>
            <textarea name="note" rows="2" class="a-input" style="width:100%;resize:none" placeholder="e.g. Payment not received" required></textarea>
        </div>
        <button type="submit" style="width:100%;padding:12px;border-radius:11px;background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.25);color:#f87171;font-size:14px;font-weight:700;cursor:pointer;transition:background .15s"
                onmouseenter="this.style.background='rgba(239,68,68,0.2)'" onmouseleave="this.style.background='rgba(239,68,68,0.12)'"
                onclick="return confirm('Reject this deposit?')">Reject Deposit</button>
    </form>
</div>
@endif

@endsection
