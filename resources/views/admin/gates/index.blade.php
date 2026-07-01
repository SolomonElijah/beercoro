@extends('layouts.admin')
@section('title','Withdrawal Gates')
@section('page-title','Withdrawal Gates')
@section('content')

<div style="margin-bottom:18px;padding:14px 16px;border-radius:12px;background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.18);font-size:13px;color:#a5b4fc;display:flex;gap:10px;align-items:flex-start">
    <span style="font-size:16px;flex-shrink:0">⚙️</span>
    <div>
        Gates are fees users must pay before withdrawing. Enable <strong>Requires Code</strong> on gates that should generate a PIN/code (e.g. IMF, COT). Leave it off for plain fees like Withholding Tax.
    </div>
</div>

<div style="display:grid;grid-template-columns:360px 1fr;gap:20px">

    {{-- ── ADD GATE ── --}}
    <div class="a-card" style="padding:20px;align-self:start;position:sticky;top:74px">
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:16px">Add New Gate</div>
        <form method="POST" action="{{ route('admin.gates.store') }}" style="display:flex;flex-direction:column;gap:12px">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                <div>
                    <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Type Key</label>
                    <input type="text" name="gate_type" placeholder="e.g. imf" class="a-input" style="width:100%;font-family:monospace" required>
                </div>
                <div>
                    <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Display Label</label>
                    <input type="text" name="label" placeholder="IMF Clearance" class="a-input" style="width:100%" required>
                </div>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Fee Amount (USD)</label>
                <input type="number" step="0.01" name="amount_usd" placeholder="0.00" class="a-input" style="width:100%" required>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Description</label>
                <textarea name="description" placeholder="Short description shown to user" class="a-input" style="width:100%;resize:none" rows="2"></textarea>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Payment Instructions</label>
                <textarea name="instructions" placeholder="How to pay this fee" class="a-input" style="width:100%;resize:none" rows="2"></textarea>
            </div>
            <div>
                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Sort Order</label>
                <input type="number" name="sort_order" value="0" class="a-input" style="width:100%">
            </div>
            <div style="padding:13px 14px;border-radius:11px;background:rgba(255,255,255,0.03);border:1px solid var(--border)">
                <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer">
                    <input type="checkbox" name="requires_code" value="1" style="accent-color:#c8102e;width:16px;height:16px;margin-top:2px;flex-shrink:0">
                    <div>
                        <div style="font-size:13.5px;font-weight:700;color:var(--t1);margin-bottom:3px">Requires Authorization Code</div>
                        <div style="font-size:12px;color:var(--t3);line-height:1.5">
                            When approved, generate a unique PIN/code and email it to the user.<br>
                            Use for <strong style="color:var(--t2)">IMF, COT, PIN</strong>. Leave off for <strong style="color:var(--t2)">Withholding Tax</strong> etc.
                        </div>
                    </div>
                </label>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;padding:11px">Add Gate</button>
        </form>
    </div>

    {{-- ── GATE LIST ── --}}
    <div>
        <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;margin-bottom:12px">
            Configured Gates <span style="font-size:13px;font-weight:400;color:var(--t3)">({{ $gates->count() }})</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px">
            @forelse($gates as $g)
            <div class="a-card" style="border-left:3px solid {{ $g->is_active ? 'var(--red)' : 'var(--border)' }};overflow:hidden">

                {{-- ── Card header ── --}}
                <div style="padding:16px 16px 0">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:12px">
                        <div>
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:5px;flex-wrap:wrap">
                                <span style="font-size:14px;font-weight:800;color:var(--t1)">{{ $g->label }}</span>
                                <span style="font-family:monospace;font-size:10px;color:var(--t3);background:rgba(255,255,255,0.05);padding:2px 6px;border-radius:5px;border:1px solid var(--border)">{{ $g->gate_type }}</span>
                                @if($g->requires_code)
                                <span style="font-size:10.5px;font-weight:700;padding:2px 9px;border-radius:99px;background:rgba(200,16,46,0.1);border:1px solid rgba(200,16,46,0.2);color:#ff3a58">🔐 Generates Code</span>
                                @else
                                <span style="font-size:10.5px;font-weight:700;padding:2px 9px;border-radius:99px;background:rgba(255,255,255,0.05);border:1px solid var(--border);color:var(--t3)">💳 Fee Only</span>
                                @endif
                            </div>
                            @if($g->description)<div style="font-size:12.5px;color:var(--t3);margin-bottom:5px">{{ $g->description }}</div>@endif
                            <div style="font-size:20px;font-weight:900;color:#fbbf24;letter-spacing:-.5px">${{ number_format($g->amount_usd,2) }}</div>
                        </div>
                        @if($g->is_active)
                        <span class="badge badge-red" style="flex-shrink:0">🔴 ACTIVE</span>
                        @else
                        <span class="badge badge-ghost" style="flex-shrink:0">Inactive</span>
                        @endif
                    </div>

                    {{-- Actions row --}}
                    <div style="display:flex;gap:8px;padding-top:12px;border-top:1px solid var(--border);margin-bottom:0">
                        {{-- Edit toggle --}}
                        <button onclick="toggleEdit({{ $g->id }})"
                                id="editBtn{{ $g->id }}"
                                style="flex:1;padding:9px;border-radius:9px;font-size:13px;font-weight:700;cursor:pointer;background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.2);color:#818cf8;transition:all .15s">
                            ✏️ Edit
                        </button>
                        <form method="POST" action="{{ route('admin.gates.toggle',$g) }}" style="flex:1;margin:0">
                            @csrf
                            <button style="width:100%;padding:9px;border-radius:9px;font-size:13px;font-weight:700;cursor:pointer;border:none;
                                {{ $g->is_active ? 'background:rgba(239,68,68,0.12);color:#f87171;border:1px solid rgba(239,68,68,0.2)' : 'background:rgba(34,197,94,0.12);color:#4ade80;border:1px solid rgba(34,197,94,0.2)' }}">
                                {{ $g->is_active ? 'Turn OFF' : 'Turn ON' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.gates.destroy',$g) }}" style="margin:0">
                            @csrf @method('DELETE')
                            <button class="btn-ghost" onclick="return confirm('Delete this gate?')" style="padding:9px 14px;color:#f87171">Delete</button>
                        </form>
                    </div>
                </div>

                {{-- ── INLINE EDIT FORM (hidden by default) ── --}}
                <div id="editForm{{ $g->id }}" style="display:none;padding:16px;border-top:1px solid var(--border);margin-top:14px;background:rgba(255,255,255,.02)">
                    <div style="font-size:13px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px">Edit Gate</div>

                    <form method="POST" action="{{ route('admin.gates.update',$g) }}" style="display:flex;flex-direction:column;gap:13px">
                        @csrf @method('PUT')

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                            <div>
                                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Display Label *</label>
                                <input type="text" name="label" value="{{ old('label', $g->label) }}" required class="a-input" style="width:100%">
                            </div>
                            <div>
                                <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Fee Amount (USD) *</label>
                                <input type="number" step="0.01" min="0" name="amount_usd" value="{{ old('amount_usd', $g->amount_usd) }}" required class="a-input" style="width:100%">
                            </div>
                        </div>

                        <div>
                            <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Description</label>
                            <textarea name="description" rows="2" class="a-input" style="width:100%;resize:none" placeholder="Short description shown to user">{{ old('description', $g->description) }}</textarea>
                        </div>

                        <div>
                            <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Payment Instructions</label>
                            <textarea name="instructions" rows="3" class="a-input" style="width:100%;resize:none" placeholder="Step-by-step payment instructions">{{ old('instructions', $g->instructions) }}</textarea>
                        </div>

                        <div>
                            <label style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Sort Order</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $g->sort_order) }}" class="a-input" style="width:100px">
                        </div>

                        <div style="padding:13px 14px;border-radius:11px;background:rgba(255,255,255,.03);border:1px solid var(--border)">
                            <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer">
                                <input type="checkbox" name="requires_code" value="1"
                                       {{ $g->requires_code ? 'checked' : '' }}
                                       style="accent-color:#c8102e;width:16px;height:16px;margin-top:2px;flex-shrink:0">
                                <div>
                                    <div style="font-size:13.5px;font-weight:700;color:var(--t1);margin-bottom:3px">Requires Authorization Code</div>
                                    <div style="font-size:12px;color:var(--t3);line-height:1.5">
                                        When approved, generate a unique PIN/code and email it to the user.
                                        Use for <strong style="color:var(--t2)">IMF, COT, PIN</strong>. Leave off for plain fee gates.
                                    </div>
                                </div>
                            </label>
                        </div>

                        <div style="display:flex;gap:8px">
                            <button type="submit" class="btn-primary" style="flex:1;padding:11px;font-size:13px">Save Changes</button>
                            <button type="button" onclick="toggleEdit({{ $g->id }})" class="btn-ghost" style="padding:11px 18px;font-size:13px">Cancel</button>
                        </div>
                    </form>
                </div>

            </div>
            @empty
            <div class="a-card" style="padding:40px;text-align:center;color:var(--t3)">
                <div style="font-size:32px;margin-bottom:10px">🔐</div>
                <div style="font-size:15px;font-weight:700;margin-bottom:6px">No Gates Configured</div>
                <div style="font-size:13px">Create your first withdrawal gate using the form on the left.</div>
            </div>
            @endforelse
        </div>
    </div>

</div>

<script>
function toggleEdit(id) {
    const form = document.getElementById('editForm' + id);
    const btn  = document.getElementById('editBtn' + id);
    const open = form.style.display === 'none' || form.style.display === '';
    form.style.display = open ? 'block' : 'none';
    btn.style.background = open ? 'rgba(99,102,241,.2)' : 'rgba(99,102,241,.1)';
    btn.textContent = open ? '✕ Close' : '✏️ Edit';
    if (open) form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
</script>

@endsection
