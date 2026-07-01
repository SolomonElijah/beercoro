@extends('layouts.public')
@section('title','About Us')
@section('content')

{{-- ═══ HERO ═══ --}}
<section style="position:relative;padding:clamp(80px,10vw,140px) clamp(16px,4vw,60px) clamp(60px,8vw,100px);overflow:hidden">
    <div style="position:absolute;inset:0;z-index:0">
        <img src="https://images.unsplash.com/photo-1559526324-593bc073d938?w=1600&q=75&fit=crop&auto=format"
             alt="Corona Beer on Beach"
             style="width:100%;height:100%;object-fit:cover;opacity:.2"
             onerror="this.style.display='none'">
        <div style="position:absolute;inset:0;background:linear-gradient(180deg,var(--bg) 0%,rgba(7,7,15,.7) 50%,var(--bg) 100%)"></div>
    </div>
    <div class="section-center" style="position:relative;z-index:1;text-align:center">
        <div class="section-label">Our Story</div>
        <h1 class="section-title" style="margin-bottom:20px">About <span class="grad-text">{{ $siteName }}</span></h1>
        <p class="section-sub" style="max-width:620px;margin:0 auto">
            Born from a love of {{ $siteName }} and a vision for financial freedom — {{ $siteName }} is where premium taste meets premium investment returns.
        </p>
    </div>
</section>

{{-- ═══ MISSION ═══ --}}
<section style="padding:0 clamp(16px,4vw,60px) clamp(60px,8vw,100px)">
    <div class="section-center">
        <div class="grid-2" style="gap:clamp(28px,5vw,60px);align-items:center">
            <div>
                <div class="section-label">Our Mission</div>
                <h2 class="section-title" style="margin-bottom:20px">Democratising <span class="grad-text">Passive Income</span></h2>
                <p style="font-size:15.5px;color:var(--t2);line-height:1.75;margin-bottom:18px">
                    We believe everyone deserves access to wealth-building tools previously reserved for the ultra-rich. {{ $siteName }} was founded to break that barrier — giving everyday people a simple, transparent, and profitable way to earn passive income through smart investment plans.
                </p>
                <p style="font-size:15.5px;color:var(--t2);line-height:1.75;margin-bottom:30px">
                    Inspired by the crisp golden clarity of {{ $siteName }}, we've built a platform that is just as refreshing — clean, honest, and satisfying.
                </p>
                <div style="display:flex;gap:14px;flex-wrap:wrap">
                    <a href="{{ route('register') }}" class="btn-primary">Join Us Today</a>
                    <a href="{{ route('contact') }}"  class="btn-outline">Get in Touch</a>
                </div>
            </div>
            <div style="border-radius:20px;overflow:hidden;aspect-ratio:4/5;background:var(--card);border:1px solid var(--border)">
                <img src="https://images.unsplash.com/photo-1608270586620-248524c67de9?w=600&q=80&fit=crop"
                     alt="Beer bottles golden"
                     style="width:100%;height:100%;object-fit:cover"
                     onerror="this.style.background='linear-gradient(135deg,#1a0010,#3b0020)'">
            </div>
        </div>
    </div>
</section>

{{-- ═══ CORONA GOLDEN LIGHT SECTION ═══ --}}
<section class="section" style="background:var(--card);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="section-center">
        <div style="text-align:center;margin-bottom:52px">
            <div class="section-label">The Inspiration</div>
            <h2 class="section-title"><span class="grad-text">{{ $siteName }}</span></h2>
            <p class="section-sub" style="max-width:560px;margin:0 auto">
                Every great investment platform needs a soul. Ours is {{ $siteName }} — the world's most iconic light beer.
            </p>
        </div>

        {{-- Video + text --}}
        <div class="grid-2" style="gap:clamp(24px,4vw,40px);align-items:center;margin-bottom:52px">
            <div style="position:relative;border-radius:16px;overflow:hidden;aspect-ratio:16/9;background:#0a0a18;border:1px solid var(--border)">
                <iframe src="https://www.youtube.com/embed/Rotlk9dLKJY?si=ayNXJVCsT-l1Tdwt"
                    title="{{ $siteName }} video"
                    style="position:absolute;inset:0;width:100%;height:100%;border:0;display:block"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
            <div>
                <h3 style="font-size:24px;font-weight:800;letter-spacing:-.5px;margin-bottom:18px">Crisp. Refreshing. <span class="grad-text">Golden.</span></h3>
                <p style="font-size:15px;color:var(--t2);line-height:1.75;margin-bottom:14px">
                    {{ $siteName }} is a premium light beer with fewer calories but the same refreshing taste, representing the perfect balance — much like our investment platform balances risk and reward.
                </p>
                <p style="font-size:15px;color:var(--t2);line-height:1.75;margin-bottom:24px">
                    Just as a cold {{ $siteName }} refreshes on a hot day, our daily earnings refresh your financial outlook — every single day.
                </p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    @foreach([['🌾','Premium Ingredients','Only the finest barley, hops and water'],['☀️','Golden Clarity','Crystal-clear golden finish in every glass'],['🌊','Refreshing Taste','Light, crisp and endlessly refreshing'],['🍋','Iconic Experience','Best served with a lime wedge and ice']] as [$icon,$title,$desc])
                    <div style="padding:14px;border-radius:12px;background:rgba(255,255,255,.03);border:1px solid var(--border)">
                        <div style="font-size:20px;margin-bottom:6px">{{ $icon }}</div>
                        <div style="font-size:13px;font-weight:700;margin-bottom:4px">{{ $title }}</div>
                        <div style="font-size:12px;color:var(--t3)">{{ $desc }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Gallery --}}
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px">
            @foreach([
                'https://images.unsplash.com/photo-1608270586620-248524c67de9?w=600&q=80&fit=crop',
                'https://images.unsplash.com/photo-1510972527921-ce03766a1cf1?w=600&q=80&fit=crop',
                'https://images.unsplash.com/photo-1584225064785-c62a8b43d148?w=600&q=80&fit=crop',
            ] as $url)
            <div style="border-radius:14px;overflow:hidden;aspect-ratio:4/3;background:var(--raised);border:1px solid var(--border)">
                <img src="{{ $url }}" alt="{{ $siteName }}" style="width:100%;height:100%;object-fit:cover" onerror="this.style.display='none'">
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══ VALUES ═══ --}}
<section class="section">
    <div class="section-center">
        <div style="text-align:center;margin-bottom:52px">
            <div class="section-label">Our Values</div>
            <h2 class="section-title">What We <span class="grad-text">Stand For</span></h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px">
            @foreach([
                ['🔒','Transparency','No hidden fees, no fine print. Every transaction, every return, visible in real time.','rgba(99,102,241,.12)','rgba(99,102,241,.25)'],
                ['💎','Integrity','We pay what we promise. Our track record speaks louder than marketing.','rgba(245,158,11,.12)','rgba(245,158,11,.25)'],
                ['🚀','Innovation','Constantly improving our platform, adding new plans, and enhancing user experience.','color-mix(in srgb, var(--red) 12%, transparent)','color-mix(in srgb, var(--red) 25%, transparent)'],
                ['🌍','Community','A global family of investors helping each other grow through referrals and shared success.','rgba(34,197,94,.12)','rgba(34,197,94,.25)'],
            ] as [$icon,$title,$desc,$bg,$border])
            <div class="pub-card" style="padding:28px 24px;text-align:center">
                <div style="width:56px;height:56px;border-radius:50%;background:{{ $bg }};border:2px solid {{ $border }};display:flex;align-items:center;justify-content:center;font-size:26px;margin:0 auto 18px">{{ $icon }}</div>
                <div style="font-size:17px;font-weight:800;letter-spacing:-.3px;margin-bottom:10px">{{ $title }}</div>
                <div style="font-size:13.5px;color:var(--t2);line-height:1.65">{{ $desc }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══ CTA ═══ --}}
<section style="padding:clamp(50px,7vw,90px) clamp(16px,4vw,60px);background:linear-gradient(135deg,color-mix(in srgb, var(--red) 15%, transparent),color-mix(in srgb, var(--red) 5%, transparent));border-top:1px solid color-mix(in srgb, var(--red) 20%, transparent)">
    <div class="section-center" style="text-align:center">
        <h2 style="font-size:clamp(26px,3.5vw,42px);font-weight:900;letter-spacing:-.7px;margin-bottom:16px">Ready to Be Part of the Story?</h2>
        <p style="font-size:clamp(14px,1.5vw,16px);color:var(--t2);max-width:440px;margin:0 auto 32px;line-height:1.65">Create your free account today and join thousands of investors earning daily passive income.</p>
        <a href="{{ route('register') }}" class="btn-primary" style="font-size:16px;padding:15px 40px">Start Investing Now</a>
    </div>
</section>

@endsection
