@extends('layouts.public')
@section('title','Contact Us')
@section('content')

{{-- ═══ HERO ═══ --}}
<section style="padding:clamp(80px,10vw,130px) clamp(16px,4vw,60px) clamp(50px,6vw,80px);text-align:center;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:50%;transform:translateX(-50%);width:700px;height:400px;background:radial-gradient(ellipse,color-mix(in srgb, var(--red) 15%, transparent) 0%,transparent 65%);pointer-events:none"></div>
    <div class="section-center" style="position:relative;z-index:1">
        <div class="section-label">Get In Touch</div>
        <h1 class="section-title" style="margin-bottom:18px">We'd Love to <span class="grad-text">Hear From You</span></h1>
        <p class="section-sub" style="max-width:500px;margin:0 auto">
            Have questions about our investment plans, deposits, or anything else? Our team is here to help — usually within 24 hours.
        </p>
    </div>
</section>

{{-- ═══ CONTACT SECTION ═══ --}}
<section style="padding:0 clamp(16px,4vw,60px) clamp(70px,9vw,110px)">
    <div class="section-center">
        <div class="grid-2" style="gap:clamp(24px,4vw,48px);align-items:start">

            {{-- Left: info --}}
            <div>
                <h2 style="font-size:24px;font-weight:800;letter-spacing:-.5px;margin-bottom:8px">Contact Information</h2>
                <p style="font-size:14px;color:var(--t2);line-height:1.65;margin-bottom:36px">Reach out through any of these channels. For fastest response, use the contact form or email us directly.</p>

                <div style="display:flex;flex-direction:column;gap:20px;margin-bottom:40px">
                    @foreach([
                        ['📧','Email Us',setting('admin_email','support@beerscorona.com'),'mailto:'.setting('admin_email','support@beerscorona.com')],
                        ['💬','Live Chat','Available in the app dashboard','#'],
                        ['🌐','Website',request()->getHost(),'#'],
                    ] as [$icon,$label,$val,$href])
                    <div style="display:flex;align-items:center;gap:16px;padding:16px 18px;border-radius:14px;background:var(--card);border:1px solid var(--border)">
                        <div style="width:44px;height:44px;border-radius:12px;background:color-mix(in srgb, var(--red) 10%, transparent);border:1px solid color-mix(in srgb, var(--red) 20%, transparent);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">{{ $icon }}</div>
                        <div>
                            <div style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:3px">{{ $label }}</div>
                            <a href="{{ $href }}" style="font-size:14.5px;font-weight:600;color:var(--t1);text-decoration:none">{{ $val }}</a>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Video --}}
                <div>
                    <div style="font-size:13px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.8px;margin-bottom:12px">Featured</div>
                    <div style="position:relative;border-radius:14px;overflow:hidden;aspect-ratio:16/9;background:#0a0a18;border:1px solid var(--border)">
                        <iframe src="https://www.youtube.com/embed/i8P8uN4fdpQ?si=xLT5RUVvuQMpefke"
                            title="{{ $siteName }} video"
                            style="position:absolute;inset:0;width:100%;height:100%;border:0;display:block"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <p style="font-size:12px;color:var(--t3);margin-top:8px;text-align:center">{{ $siteName }} — The spirit behind our platform</p>
                </div>
            </div>

            {{-- Right: form --}}
            <div class="pub-card" style="padding:36px 32px">
                <h3 style="font-size:20px;font-weight:800;letter-spacing:-.4px;margin-bottom:6px">Send a Message</h3>
                <p style="font-size:13.5px;color:var(--t3);margin-bottom:28px">We typically respond within 24 hours on business days.</p>

                @if(session('success'))
                <div style="padding:14px 16px;border-radius:12px;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.22);color:#86efac;font-size:14px;margin-bottom:20px;display:flex;gap:10px;align-items:center">
                    <span>✓</span> {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.22);color:#fca5a5;font-size:13px;margin-bottom:18px">
                    @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" style="display:flex;flex-direction:column;gap:16px">
                    @csrf
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,180px),1fr));gap:14px">
                        <div>
                            <label style="display:block;font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:7px">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Your name"
                                   style="width:100%;padding:12px 15px;border-radius:11px;background:rgba(255,255,255,.04);border:1px solid var(--border);color:#fff;font-size:14.5px;outline:none;transition:border-color .18s"
                                   onfocus="this.style.borderColor='color-mix(in srgb, var(--red) 50%, transparent)'" onblur="this.style.borderColor='rgba(255,255,255,.07)'">
                        </div>
                        <div>
                            <label style="display:block;font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:7px">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                                   style="width:100%;padding:12px 15px;border-radius:11px;background:rgba(255,255,255,.04);border:1px solid var(--border);color:#fff;font-size:14.5px;outline:none;transition:border-color .18s"
                                   onfocus="this.style.borderColor='color-mix(in srgb, var(--red) 50%, transparent)'" onblur="this.style.borderColor='rgba(255,255,255,.07)'">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:7px">Subject</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" placeholder="What is this about?"
                               style="width:100%;padding:12px 15px;border-radius:11px;background:rgba(255,255,255,.04);border:1px solid var(--border);color:#fff;font-size:14.5px;outline:none;transition:border-color .18s"
                               onfocus="this.style.borderColor='color-mix(in srgb, var(--red) 50%, transparent)'" onblur="this.style.borderColor='rgba(255,255,255,.07)'">
                    </div>
                    <div>
                        <label style="display:block;font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:7px">Message *</label>
                        <textarea name="message" required rows="5" placeholder="Tell us how we can help…"
                                  style="width:100%;padding:12px 15px;border-radius:11px;background:rgba(255,255,255,.04);border:1px solid var(--border);color:#fff;font-size:14.5px;outline:none;resize:vertical;transition:border-color .18s;min-height:130px"
                                  onfocus="this.style.borderColor='color-mix(in srgb, var(--red) 50%, transparent)'" onblur="this.style.borderColor='rgba(255,255,255,.07)'">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="width:100%;font-size:15px;padding:14px;cursor:pointer">
                        Send Message
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- ═══ BEER STRIP ═══ --}}
<section style="overflow:hidden;border-top:1px solid var(--border);border-bottom:1px solid var(--border);background:var(--card)">
    <div style="display:flex;gap:0">
        @foreach([
            'https://images.unsplash.com/photo-1608270586620-248524c67de9?w=400&q=70&fit=crop',
            'https://images.unsplash.com/photo-1510972527921-ce03766a1cf1?w=400&q=70&fit=crop',
            
            'https://images.unsplash.com/photo-1559526324-593bc073d938?w=400&q=70&fit=crop',
        ] as $url)
        <div style="flex:1;min-width:0;aspect-ratio:3/2;overflow:hidden">
            <img src="{{ $url }}" alt="{{ $siteName }}" style="width:100%;height:100%;object-fit:cover;opacity:.6" onerror="this.parentElement.style.background='#0c0c1a'">
        </div>
        @endforeach
    </div>
</section>

{{-- ═══ CTA ═══ --}}
<section style="padding:clamp(50px,7vw,90px) clamp(16px,4vw,60px);text-align:center">
    <div class="section-center">
        <h2 style="font-size:clamp(24px,3vw,38px);font-weight:900;letter-spacing:-.6px;margin-bottom:14px">New to {{ $siteName }}?</h2>
        <p style="font-size:14.5px;color:var(--t2);max-width:420px;margin:0 auto 30px;line-height:1.65">Create a free account and explore our investment plans in under 60 seconds.</p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a href="{{ route('register') }}" class="btn-primary">Create Free Account</a>
            <a href="{{ route('plans.public') }}" class="btn-outline">Browse Plans</a>
        </div>
    </div>
</section>

@endsection
