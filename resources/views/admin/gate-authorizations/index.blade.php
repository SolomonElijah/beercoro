@extends('layouts.admin')
@section('title','Gate Authorizations')
@section('page-title','Gate Authorizations')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px">
    <div>
        <h2 style="font-size:20px;font-weight:800;letter-spacing:-0.4px">Gate Authorizations</h2>
        <p style="font-size:13px;color:var(--t3);margin-top:2px">Pre-authorization requests users submit before creating a withdrawal</p>
    </div>
    <div style="display:flex;gap:6px;flex-wrap:wrap">
        @foreach([''=>'All','pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected'] as $val=>$lbl)
        <a href="{{ request()->fullUrlWithQuery(['status'=>$val]) }}"
           style="display:inline-flex;align-items:center;padding:7px 14px;border-radius:9px;font-size:12.5px;font-weight:700;text-decoration:none;
           {{ request('status')===$val
               ? 'background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;box-shadow:0 4px 12px rgba(200,16,46,.3)'
               : 'background:var(--glass);border:1px solid var(--border);color:var(--t2)' }}">{{ $lbl }}</a>
        @endforeach
    </div>
</div>

@if($auths->isEmpty())
<div class="a-card" style="padding:48px;text-align:center;color:var(--t3)">
    <div style="font-size:36px;margin-bottom:12px">🔐</div>
    <div style="font-size:16px;font-weight:700;margin-bottom:6px">No Gate Authorizations</div>
    <div style="font-size:13px">Users haven't submitted any gate fee requests yet.</div>
</div>
@else
<div style="display:flex;flex-direction:column;gap:12px">
    @foreach($auths as $auth)
    <div class="a-card" style="padding:20px">
        <div style="display:grid;grid-template-columns:1fr auto;gap:16px;align-items:start;margin-bottom:16px">
            <div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:8px">
                    <div style="font-size:15px;font-weight:800">{{ $auth->user->name }}</div>
                    <div style="font-size:12px;color:var(--t3)">{{ $auth->user->email }}</div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <span style="font-size:13px;font-weight:700;color:var(--t1)">{{ $auth->gate->label ?? '—' }}</span>
                    @if($auth->gate && $auth->gate->requires_code)
                    <span style="font-size:10.5px;font-weight:700;padding:2px 9px;border-radius:99px;background:rgba(200,16,46,.1);border:1px solid rgba(200,16,46,.2);color:#ff3a58">🔐 Code Required</span>
                    @else
                    <span style="font-size:10.5px;font-weight:700;padding:2px 9px;border-radius:99px;background:var(--glass);border:1px solid var(--border);color:var(--t3)">💳 Fee Only</span>
                    @endif
                    <span style="font-size:12px;color:var(--t3)">${{ number_format($auth->gate->amount_usd ?? 0, 2) }}</span>
                    <span style="font-size:12px;color:var(--t3)">{{ $auth->created_at->format('M d, Y H:i') }}</span>
                </div>

                @if($auth->authorization_code)
                <div style="margin-top:10px;padding:8px 12px;border-radius:8px;background:rgba(200,16,46,.08);border:1px solid rgba(200,16,46,.18);display:inline-block">
                    <span style="font-size:11px;color:var(--t3);font-weight:600;text-transform:uppercase;letter-spacing:.5px">Code Sent: </span>
                    <span style="font-family:monospace;font-size:14px;font-weight:800;color:#ff3a58;letter-spacing:2px">{{ $auth->authorization_code }}</span>
                    @if($auth->code_verified_at)
                    <span style="font-size:11px;color:#4ade80;margin-left:8px">✓ Verified {{ $auth->code_verified_at->diffForHumans() }}</span>
                    @endif
                </div>
                @endif
            </div>

            <div>
                @if($auth->status==='approved')   <span class="badge badge-green">Approved</span>
                @elseif($auth->status==='rejected')<span class="badge badge-red">Rejected</span>
                @elseif($auth->status==='used')    <span class="badge badge-ghost">Used</span>
                @else                              <span class="badge badge-gold">Pending</span>
                @endif
            </div>
        </div>

        {{-- Proof image --}}
        @if($auth->proof_image)
        <div style="margin-bottom:14px">
            <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Payment Proof</div>
            <img src="{{ asset('storage/'.$auth->proof_image) }}"
                 style="max-height:120px;border-radius:8px;border:1px solid var(--border);cursor:zoom-in;display:block"
                 onclick="window.open(this.src,'_blank')"
                 alt="Proof">
        </div>
        @endif

        @if($auth->admin_note)
        <div style="margin-bottom:14px;padding:10px 12px;border-radius:8px;background:var(--glass);border:1px solid var(--border);font-size:13px;color:var(--t2)">
            Note: {{ $auth->admin_note }}
        </div>
        @endif

        {{-- Actions --}}
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            @if($auth->status === 'pending')
            <form method="POST" action="{{ route('admin.gate-authorizations.approve',$auth) }}" style="margin:0">
                @csrf
                <button class="btn-primary btn-success" style="padding:9px 20px;font-size:13px">
                    ✅ Approve{{ ($auth->gate && $auth->gate->requires_code) ? ' + Send Code' : '' }}
                </button>
            </form>
            <form method="POST" action="{{ route('admin.gate-authorizations.reject',$auth) }}" style="margin:0;display:flex;gap:6px">
                @csrf
                <input type="text" name="note" placeholder="Rejection reason (required)" required
                       class="a-input" style="width:200px;padding:8px 12px">
                <button style="padding:9px 16px;border-radius:9px;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);color:#f87171;font-size:13px;font-weight:700;cursor:pointer">❌ Reject</button>
            </form>
            @elseif($auth->status === 'approved' && $auth->gate && $auth->gate->requires_code)
            <form method="POST" action="{{ route('admin.gate-authorizations.send-code',$auth) }}" style="margin:0"
                  onsubmit="return confirm('Regenerate and resend code to {{ addslashes($auth->user->email) }}?')">
                @csrf
                <button class="btn-ghost" style="padding:9px 20px;font-size:13px;color:#818cf8">
                    🔄 Resend Code
                </button>
            </form>
            @endif

            {{-- Delete — always available --}}
            <form method="POST" action="{{ route('admin.gate-authorizations.destroy',$auth) }}" style="margin:0;margin-left:auto"
                  onsubmit="return confirm('Delete this gate authorization record? This cannot be undone.')">
                @csrf @method('DELETE')
                <button style="padding:9px 14px;border-radius:9px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);color:#f87171;font-size:13px;font-weight:700;cursor:pointer;transition:background .15s"
                        onmouseenter="this.style.background='rgba(239,68,68,.16)'"
                        onmouseleave="this.style.background='rgba(239,68,68,.08)'">
                    🗑 Delete
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
<div style="margin-top:16px">{{ $auths->links() }}</div>
@endif

@endsection
