@extends('layouts.admin')
@section('title','Withdrawals')
@section('page-title','Withdrawals')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px">
    <div>
        <h2 style="font-size:20px;font-weight:800;letter-spacing:-0.4px">Withdrawals</h2>
        <p style="font-size:13px;color:var(--t3);margin-top:2px">{{ $withdrawals->total() }} total records</p>
    </div>
    <div style="display:flex;gap:6px;flex-wrap:wrap">
        @foreach([''=>'All','pending'=>'Pending','gate_pending'=>'Fee Pending','paid'=>'Paid','rejected'=>'Rejected'] as $val=>$lbl)
        <a href="{{ request()->fullUrlWithQuery(['status'=>$val]) }}"
           style="display:inline-flex;align-items:center;padding:7px 14px;border-radius:9px;font-size:12.5px;font-weight:700;text-decoration:none;transition:all .15s;
           {{ request('status')===$val
               ? 'background:linear-gradient(135deg,#c8102e,#ff3a58);color:#fff;box-shadow:0 4px 12px rgba(200,16,46,0.3)'
               : 'background:var(--glass);border:1px solid var(--border);color:var(--t2)' }}">{{ $lbl }}</a>
        @endforeach
    </div>
</div>

<div class="a-card">
    <div style="overflow-x:auto">
        <table class="a-table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>User</th>
                    <th>Wallet</th>
                    <th>Amount</th>
                    <th>Crypto</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($withdrawals as $w)
                <tr>
                    <td style="font-family:monospace;font-size:12px;color:var(--t2)">{{ $w->reference }}</td>
                    <td style="font-size:13.5px;font-weight:700">{{ $w->user->name }}</td>
                    <td><span class="badge badge-ghost">{{ $w->wallet_type }}</span></td>
                    <td style="font-weight:800;font-size:14px;color:#f87171">${{ number_format($w->amount_usd,2) }}</td>
                    <td style="font-size:12.5px;color:var(--t2)">{{ $w->crypto_symbol }}</td>
                    <td>
                        @if($w->status==='paid')          <span class="badge badge-green">Paid</span>
                        @elseif($w->status==='rejected')  <span class="badge badge-red">Rejected</span>
                        @elseif($w->status==='gate_pending')<span class="badge badge-blue">Fee Pending</span>
                        @else                              <span class="badge badge-gold">Pending</span>
                        @endif
                    </td>
                    <td style="font-size:12px;color:var(--t3)">{{ $w->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('admin.withdrawals.show',$w) }}" class="btn-ghost btn-sm">Review</a></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--t3)">No withdrawals found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:14px 16px;border-top:1px solid var(--border)">{{ $withdrawals->links() }}</div>
</div>

@endsection
