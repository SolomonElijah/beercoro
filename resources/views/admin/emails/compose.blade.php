@extends('layouts.admin')
@section('title','Send Email')
@section('page-title','Send Email')
@section('content')

{{-- Quill CSS --}}
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
/* ── Quill dark-theme overrides ── */
.ql-toolbar.ql-snow {
    background: var(--raised, #151528);
    border: 1px solid var(--border) !important;
    border-bottom: none !important;
    border-radius: 11px 11px 0 0 !important;
    padding: 10px 12px !important;
    flex-wrap: wrap;
    gap: 4px;
}
.ql-container.ql-snow {
    background: rgba(255,255,255,.03);
    border: 1px solid var(--border) !important;
    border-radius: 0 0 11px 11px !important;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14.5px;
    min-height: 240px;
}
.ql-editor { color: #e5e7eb; min-height: 220px; line-height: 1.7; padding: 16px; }
.ql-editor.ql-blank::before { color: rgba(255,255,255,.25); font-style: normal; }
.ql-toolbar .ql-stroke { stroke: rgba(255,255,255,.55) !important; }
.ql-toolbar .ql-fill   { fill:   rgba(255,255,255,.55) !important; }
.ql-toolbar .ql-picker-label { color: rgba(255,255,255,.55) !important; }
.ql-toolbar button:hover .ql-stroke,
.ql-toolbar .ql-active .ql-stroke { stroke: #ff3a58 !important; }
.ql-toolbar button:hover .ql-fill,
.ql-toolbar .ql-active .ql-fill   { fill:   #ff3a58 !important; }
.ql-toolbar button:hover,
.ql-toolbar .ql-active { background: rgba(200,16,46,.1) !important; border-radius: 5px; }
.ql-toolbar .ql-picker-options {
    background: #0f0f1e !important;
    border: 1px solid var(--border) !important;
    border-radius: 8px !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.4) !important;
}
.ql-toolbar .ql-picker-item { color: rgba(255,255,255,.7) !important; }
.ql-toolbar .ql-picker-item:hover { color: #fff !important; background: rgba(200,16,46,.1) !important; }
.ql-snow .ql-tooltip {
    background: #0f0f1e !important; color: #fff !important;
    border: 1px solid var(--border) !important; border-radius: 8px !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.5) !important;
}
.ql-snow .ql-tooltip input {
    background: rgba(255,255,255,.06) !important; color: #fff !important;
    border: 1px solid var(--border) !important; border-radius: 6px !important;
}
.ql-snow a { color: #ff3a58 !important; }
/* word count strip */
.editor-footer { display:flex; justify-content:space-between; align-items:center; margin-top:6px; }
.editor-footer span { font-size:11.5px; color:var(--t3); }
</style>

<div style="max-width:760px">

    {{-- Info bar --}}
    <div style="display:flex;align-items:center;gap:10px;padding:13px 16px;border-radius:12px;background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.2);color:#a5b4fc;font-size:13px;margin-bottom:24px">
        <span style="font-size:16px;flex-shrink:0">📧</span>
        <span>Emails are sent directly via your configured mail driver. Make sure SMTP is set up in your <code style="background:rgba(255,255,255,.08);padding:1px 6px;border-radius:4px">.env</code> file.</span>
    </div>

    <div class="a-card" style="padding:28px">
        <h3 style="font-size:16px;font-weight:800;letter-spacing:-.3px;margin-bottom:22px">Compose Message</h3>

        <form method="POST" action="{{ route('admin.emails.send') }}" id="emailForm"
              style="display:flex;flex-direction:column;gap:18px"
              onsubmit="return prepareSubmit()">
            @csrf

            {{-- Recipient type --}}
            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:10px">Send To</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <label style="display:flex;align-items:center;gap:10px;padding:13px 16px;border-radius:12px;cursor:pointer;background:rgba(200,16,46,.1);border:1.5px solid rgba(200,16,46,.35)"
                           id="lblAll">
                        <input type="radio" name="recipient" value="all" checked
                               style="accent-color:#c8102e;width:16px;height:16px"
                               onchange="toggleRecipient(this.value)">
                        <div>
                            <div style="font-size:14px;font-weight:700;color:var(--t1)">All Users</div>
                            <div style="font-size:11.5px;color:var(--t3);margin-top:2px">Send to every registered user</div>
                        </div>
                    </label>
                    <label style="display:flex;align-items:center;gap:10px;padding:13px 16px;border-radius:12px;cursor:pointer;background:var(--glass);border:1.5px solid var(--border)"
                           id="lblSingle">
                        <input type="radio" name="recipient" value="single"
                               style="accent-color:#c8102e;width:16px;height:16px"
                               onchange="toggleRecipient(this.value)">
                        <div>
                            <div style="font-size:14px;font-weight:700;color:var(--t1)">Specific User</div>
                            <div style="font-size:11.5px;color:var(--t3);margin-top:2px">Pick one recipient</div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- User dropdown --}}
            <div id="userPickerWrap" style="display:none">
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:8px">Select User</label>
                <select name="user_id" class="a-input" style="width:100%" id="userPicker"
                        onchange="updatePreview()">
                    <option value="">— Choose a user —</option>
                    @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} &lt;{{ $u->email }}&gt;</option>
                    @endforeach
                </select>
                <div style="font-size:11.5px;color:var(--t3);margin-top:5px">{{ $users->count() }} users available</div>
            </div>

            {{-- Subject --}}
            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:8px">Subject *</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required
                       placeholder="e.g. Important Update from {{ setting('site_name','BW Beers') }}"
                       class="a-input" style="width:100%"
                       oninput="updatePreview()">
            </div>

            {{-- ── RICH TEXT EDITOR ── --}}
            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;display:block;margin-bottom:8px">Message *</label>

                {{-- Quill editor mount point --}}
                <div id="quillEditor">
                    {!! old('message') !!}
                </div>

                {{-- Hidden textarea that gets populated on submit --}}
                <textarea name="message" id="msgHidden" style="display:none" required>{{ old('message') }}</textarea>

                <div class="editor-footer">
                    <span>Bold, italic, lists, links, colours & more supported</span>
                    <span id="wordCount">0 words</span>
                </div>
            </div>

            {{-- Preview strip --}}
            <div id="previewStrip" style="padding:14px 16px;border-radius:12px;background:rgba(255,255,255,.03);border:1px solid var(--border);display:none">
                <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:8px">Summary</div>
                <div style="font-size:13px;color:var(--t2)">
                    <span style="color:var(--t3)">To:</span> <span id="previewTo" style="color:var(--t1);font-weight:600"></span><br>
                    <span style="color:var(--t3)">Subject:</span> <span id="previewSubject" style="color:var(--t1)"></span>
                </div>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:10px;padding-top:4px">
                <button type="submit" class="btn-primary" style="padding:12px 28px">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Send Email
                </button>
                <button type="button" class="btn-ghost" style="padding:12px 20px" onclick="clearEditor()">Clear</button>
            </div>
        </form>
    </div>

    {{-- Tips --}}
    <div style="margin-top:28px">
        <div style="font-size:11px;font-weight:800;color:var(--t3);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:12px">Tips</div>
        <div class="a-card" style="padding:0">
            @foreach([
                ['✅','All Users','Sends to every registered user. Large lists may take a moment.'],
                ['👤','Specific User','Select one user from the dropdown for a targeted message.'],
                ['🎨','Rich Formatting','Use bold, italic, headings, bullet lists, links and colours in the editor.'],
                ['⚠️','Mail Config','If emails fail, check MAIL_* settings in your .env file.'],
            ] as [$icon,$title,$desc])
            <div style="display:flex;gap:12px;padding:13px 16px;border-bottom:1px solid var(--border)">
                <span style="font-size:17px;flex-shrink:0;margin-top:1px">{{ $icon }}</span>
                <div>
                    <div style="font-size:13px;font-weight:700;color:var(--t1);margin-bottom:2px">{{ $title }}</div>
                    <div style="font-size:12.5px;color:var(--t3)">{{ $desc }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Quill JS --}}
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

@push('scripts')
<script>
/* ── Init Quill ─────────────────────────────── */
const quill = new Quill('#quillEditor', {
    theme: 'snow',
    placeholder: 'Write your email message here…',
    modules: {
        toolbar: [
            [{ header: [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ color: [] }, { background: [] }],
            [{ list: 'ordered' }, { list: 'bullet' }],
            [{ align: [] }],
            ['link', 'blockquote'],
            ['clean'],
        ]
    }
});

/* Word counter */
quill.on('text-change', () => {
    const text  = quill.getText().trim();
    const words = text ? text.split(/\s+/).length : 0;
    document.getElementById('wordCount').textContent = words + (words === 1 ? ' word' : ' words');
});

/* ── Form submit: copy HTML to hidden textarea ── */
function prepareSubmit() {
    const html = quill.root.innerHTML;

    // Reject empty (Quill puts <p><br></p> when empty)
    const stripped = quill.getText().trim();
    if (!stripped) {
        quill.root.style.border = '1.5px solid rgba(239,68,68,.6)';
        quill.root.focus();
        alert('Please write a message before sending.');
        return false;
    }

    document.getElementById('msgHidden').value = html;

    const recipient = document.querySelector('input[name="recipient"]:checked')?.value;
    const count     = {{ $users->count() }};
    const msg       = recipient === 'all'
        ? `Send this email to ALL ${count} users? This cannot be undone.`
        : 'Send this email to the selected user?';

    return confirm(msg);
}

/* ── Clear editor ── */
function clearEditor() {
    quill.setContents([]);
    document.querySelector('input[name="subject"]').value = '';
    document.getElementById('wordCount').textContent = '0 words';
    document.getElementById('previewStrip').style.display = 'none';
}

/* ── Recipient toggle ── */
const totalUsers = {{ $users->count() }};

function toggleRecipient(val) {
    const wrap = document.getElementById('userPickerWrap');
    const lblA = document.getElementById('lblAll');
    const lblS = document.getElementById('lblSingle');

    if (val === 'single') {
        wrap.style.display = 'block';
        lblA.style.background = 'var(--glass)';
        lblA.style.border     = '1.5px solid var(--border)';
        lblS.style.background = 'rgba(200,16,46,.1)';
        lblS.style.border     = '1.5px solid rgba(200,16,46,.35)';
    } else {
        wrap.style.display = 'none';
        lblA.style.background = 'rgba(200,16,46,.1)';
        lblA.style.border     = '1.5px solid rgba(200,16,46,.35)';
        lblS.style.background = 'var(--glass)';
        lblS.style.border     = '1.5px solid var(--border)';
    }
    updatePreview();
}

/* ── Live preview ── */
function updatePreview() {
    const subject = document.querySelector('input[name="subject"]')?.value?.trim();
    const strip   = document.getElementById('previewStrip');
    if (!subject) { strip.style.display = 'none'; return; }

    const recipient = document.querySelector('input[name="recipient"]:checked')?.value;
    let toText = '';
    if (recipient === 'all') {
        toText = `All Users (${totalUsers} recipients)`;
    } else {
        const sel = document.getElementById('userPicker');
        toText = sel.options[sel.selectedIndex]?.text || '—';
    }

    document.getElementById('previewTo').textContent      = toText;
    document.getElementById('previewSubject').textContent = subject;
    strip.style.display = 'block';
}

document.querySelectorAll('input[name="recipient"]')
    .forEach(r => r.addEventListener('change', updatePreview));
</script>
@endpush

@endsection
