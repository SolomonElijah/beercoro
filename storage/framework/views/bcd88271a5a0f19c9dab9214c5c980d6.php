<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#07070f">
    <?php $siteName = setting('site_name','BW Beers'); $siteLogo = setting('site_logo'); $siteFavicon = setting('site_favicon'); ?>
    <title><?php echo $__env->yieldContent('title', $siteName); ?> — <?php echo e($siteName); ?></title>
    <?php if($siteFavicon): ?><link rel="icon" href="<?php echo e(asset('storage/'.$siteFavicon)); ?>"><?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root{
            --bg:#07070f; --card:#0f0f1e; --raised:#151528;
            --glass:rgba(255,255,255,.04); --glass-md:rgba(255,255,255,.07);
            --border:rgba(255,255,255,.07); --border-md:rgba(255,255,255,.14);
            --red:<?php echo e($brandColor); ?>; --red2:<?php echo e($brandColor2); ?>; --glow:color-mix(in srgb, var(--red) 25%, transparent);
            --gold:#f59e0b; --gold2:#fbbf24;
            --t1:#fff; --t2:rgba(255,255,255,.65); --t3:rgba(255,255,255,.32);
            --nav-h:68px;
        }
        *,*::before,*::after{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
        html{scroll-behavior:smooth}
        body{background:var(--bg);color:var(--t1);font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',system-ui,sans-serif;min-height:100dvh;-webkit-font-smoothing:antialiased}
        ::-webkit-scrollbar{width:4px}
        ::-webkit-scrollbar-track{background:transparent}
        ::-webkit-scrollbar-thumb{background:rgba(255,255,255,.12);border-radius:99px}

        /* ── NAV ── */
        .pub-nav{
            position:fixed;top:0;left:0;right:0;z-index:300;
            height:var(--nav-h);
            display:flex;align-items:center;justify-content:space-between;
            padding:0 clamp(16px,4vw,60px);
            background:rgba(7,7,15,.85);
            backdrop-filter:blur(24px) saturate(1.8);
            border-bottom:1px solid var(--border);
            transition:background .3s;
        }
        .nav-brand{display:flex;align-items:center;gap:10px;text-decoration:none}
        .nav-logo-icon{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--red),var(--red2));display:flex;align-items:center;justify-content:center;font-size:18px;box-shadow:0 4px 14px var(--glow);flex-shrink:0}
        .nav-brand-text{font-size:17px;font-weight:800;letter-spacing:-.4px;color:var(--t1)}
        .nav-links{display:flex;align-items:center;gap:4px}
        .nav-link{padding:8px 14px;border-radius:9px;font-size:14px;font-weight:600;color:var(--t2);text-decoration:none;transition:color .15s,background .15s}
        .nav-link:hover{color:var(--t1);background:var(--glass-md)}
        .nav-link.active{color:var(--t1)}
        .nav-auth{display:flex;align-items:center;gap:8px}
        .btn-nav-in{padding:8px 18px;border-radius:9px;font-size:13.5px;font-weight:700;color:var(--t2);background:var(--glass);border:1px solid var(--border-md);text-decoration:none;transition:all .15s}
        .btn-nav-in:hover{color:var(--t1);background:var(--glass-md)}
        .btn-nav-up{padding:8px 20px;border-radius:9px;font-size:13.5px;font-weight:700;color:#fff;background:linear-gradient(135deg,var(--red),var(--red2));text-decoration:none;box-shadow:0 4px 14px var(--glow);transition:opacity .15s,transform .14s}
        .btn-nav-up:hover{opacity:.88;transform:translateY(-1px)}
        .nav-ham{display:none;background:none;border:none;cursor:pointer;color:var(--t2);padding:6px}
        .mob-menu{display:none;position:fixed;top:var(--nav-h);left:0;right:0;z-index:290;background:#0c0c1a;border-bottom:1px solid var(--border);padding:12px 20px 20px;flex-direction:column;gap:4px}
        .mob-menu.open{display:flex}
        .mob-nav-link{padding:11px 14px;border-radius:10px;font-size:15px;font-weight:600;color:var(--t2);text-decoration:none;transition:all .15s;display:block}
        .mob-nav-link:hover,.mob-nav-link.active{background:color-mix(in srgb, var(--red) 10%, transparent);color:var(--t1)}
        .mob-auth{display:flex;gap:8px;margin-top:10px;padding-top:12px;border-top:1px solid var(--border)}

        /* ── SECTIONS ── */
        .section{padding:clamp(60px,8vw,120px) clamp(16px,4vw,60px)}
        .section-center{max-width:1180px;margin:0 auto}
        .section-label{font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:var(--red2);margin-bottom:12px}
        .section-title{font-size:clamp(28px,4vw,48px);font-weight:800;letter-spacing:-.8px;line-height:1.12}
        .section-sub{font-size:clamp(14px,1.6vw,17px);color:var(--t2);line-height:1.7;margin-top:14px}

        /* ── CARDS ── */
        .pub-card{background:var(--card);border:1px solid var(--border);border-radius:18px;overflow:hidden;transition:border-color .2s,box-shadow .2s}
        .pub-card:hover{border-color:color-mix(in srgb, var(--red) 30%, transparent);box-shadow:0 12px 40px color-mix(in srgb, var(--red) 10%, transparent)}

        /* ── BUTTONS ── */
        .btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 32px;border-radius:13px;background:linear-gradient(135deg,var(--red),var(--red2));color:#fff;font-size:15px;font-weight:700;text-decoration:none;border:none;cursor:pointer;box-shadow:0 6px 20px var(--glow);transition:opacity .18s,transform .14s;letter-spacing:-.2px}
        .btn-primary:hover{opacity:.9;transform:translateY(-2px)}
        .btn-outline{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:13px 30px;border-radius:13px;background:var(--glass);border:1px solid var(--border-md);color:var(--t1);font-size:15px;font-weight:700;text-decoration:none;transition:all .18s}
        .btn-outline:hover{background:var(--glass-md);border-color:var(--border-md)}

        /* ── BADGE ── */
        .pub-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 14px;border-radius:99px;font-size:12px;font-weight:700;letter-spacing:.3px}
        .badge-gold{background:rgba(245,158,11,.12);color:var(--gold2);border:1px solid rgba(245,158,11,.25)}
        .badge-red{background:color-mix(in srgb, var(--red) 12%, transparent);color:var(--red2);border:1px solid color-mix(in srgb, var(--red) 25%, transparent)}
        .badge-green{background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.25)}

        /* ── GRADIENT TEXT ── */
        .grad-text{background:linear-gradient(135deg,var(--gold2),var(--red2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}

        /* ── DIVIDER LINE ── */
        .pub-divider{height:1px;background:var(--border);margin:0}

        /* ── FOOTER ── */
        .pub-footer{background:#0a0a18;border-top:1px solid var(--border);padding:48px clamp(16px,4vw,60px) 28px}
        .footer-inner{max-width:1180px;margin:0 auto}
        .footer-bottom{border-top:1px solid var(--border);padding-top:22px;margin-top:36px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}

        /* ── FLASH ── */
        .pub-flash{padding:13px 16px;border-radius:12px;font-size:14px;margin-bottom:16px;display:flex;gap:10px;align-items:center}
        .pub-flash-success{background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.22);color:#86efac}
        .pub-flash-error{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.22);color:#fca5a5}

        @media(max-width:768px){
            .nav-links,.nav-auth{display:none}
            .nav-ham{display:flex}
        }
        /* ── Responsive helpers ── */
        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px}
        .grid-footer{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px}
        @media(max-width:900px){
            .grid-2{grid-template-columns:1fr !important}
            .grid-footer{grid-template-columns:1fr 1fr !important;gap:28px !important}
        }
        @media(max-width:540px){
            .grid-footer{grid-template-columns:1fr !important}
        }
    </style>
</head>
<body>


<nav class="pub-nav" id="pubNav">
    <a class="nav-brand" href="<?php echo e(route('home')); ?>">
        <?php if($siteLogo): ?>
        <img src="<?php echo e(asset('storage/'.$siteLogo)); ?>" style="height:32px;width:32px;border-radius:9px;object-fit:contain">
        <?php else: ?>
        <div class="nav-logo-icon">🍺</div>
        <?php endif; ?>
        <span class="nav-brand-text"><?php echo e($siteName); ?></span>
    </a>

    <div class="nav-links">
        <a href="<?php echo e(route('home')); ?>"          class="nav-link <?php echo e(request()->routeIs('home')         ? 'active' : ''); ?>">Home</a>
        <a href="<?php echo e(route('about')); ?>"         class="nav-link <?php echo e(request()->routeIs('about')        ? 'active' : ''); ?>">About</a>
        <a href="<?php echo e(route('plans.public')); ?>"  class="nav-link <?php echo e(request()->routeIs('plans.public') ? 'active' : ''); ?>">Plans</a>
        <a href="<?php echo e(route('contact')); ?>"       class="nav-link <?php echo e(request()->routeIs('contact')      ? 'active' : ''); ?>">Contact</a>
    </div>

    <div class="nav-auth">
        <a href="<?php echo e(route('login')); ?>"    class="btn-nav-in">Sign In</a>
        <a href="<?php echo e(route('register')); ?>" class="btn-nav-up">Get Started</a>
    </div>

    <button class="nav-ham" id="navHam" onclick="toggleMobMenu()" aria-label="Menu">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="hamIcon">
            <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>
</nav>


<div class="mob-menu" id="mobMenu">
    <a href="<?php echo e(route('home')); ?>"          class="mob-nav-link <?php echo e(request()->routeIs('home')         ? 'active' : ''); ?>">🏠 Home</a>
    <a href="<?php echo e(route('about')); ?>"         class="mob-nav-link <?php echo e(request()->routeIs('about')        ? 'active' : ''); ?>">📖 About</a>
    <a href="<?php echo e(route('plans.public')); ?>"  class="mob-nav-link <?php echo e(request()->routeIs('plans.public') ? 'active' : ''); ?>">🍺 Investment Plans</a>
    <a href="<?php echo e(route('contact')); ?>"       class="mob-nav-link <?php echo e(request()->routeIs('contact')      ? 'active' : ''); ?>">✉️ Contact</a>
    <div class="mob-auth">
        <a href="<?php echo e(route('login')); ?>"    style="flex:1;text-align:center;padding:11px;border-radius:10px;background:var(--glass);border:1px solid var(--border-md);color:var(--t2);font-size:14px;font-weight:700;text-decoration:none">Sign In</a>
        <a href="<?php echo e(route('register')); ?>" style="flex:1;text-align:center;padding:11px;border-radius:10px;background:linear-gradient(135deg,var(--red),var(--red2));color:#fff;font-size:14px;font-weight:700;text-decoration:none;box-shadow:0 4px 12px var(--glow)">Get Started</a>
    </div>
</div>


<?php if(session('success') || session('error')): ?>
<div style="position:fixed;top:calc(var(--nav-h) + 12px);left:50%;transform:translateX(-50%);z-index:280;width:min(90vw,480px)">
    <?php if(session('success')): ?><div class="pub-flash pub-flash-success"><span>✓</span><?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if(session('error')): ?>  <div class="pub-flash pub-flash-error">  <span>✕</span><?php echo e(session('error')); ?></div><?php endif; ?>
</div>
<?php endif; ?>


<div style="padding-top:var(--nav-h)">
    <?php echo $__env->yieldContent('content'); ?>
</div>


<footer class="pub-footer">
    <div class="footer-inner">
        <div class="grid-footer">
            <div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
                    <?php if($siteLogo): ?>
                    <img src="<?php echo e(asset('storage/'.$siteLogo)); ?>" style="height:32px;width:32px;border-radius:9px;object-fit:contain">
                    <?php else: ?>
                    <div style="width:32px;height:32px;border-radius:9px;background:linear-gradient(135deg,var(--red),var(--red2));display:flex;align-items:center;justify-content:center;font-size:16px">🍺</div>
                    <?php endif; ?>
                    <span style="font-size:16px;font-weight:800;letter-spacing:-.3px"><?php echo e($siteName); ?></span>
                </div>
                <p style="font-size:13.5px;color:var(--t3);line-height:1.7;max-width:280px">Premium investment platform inspired by the crisp, refreshing spirit of <?php echo e($siteName); ?>.</p>
            </div>
            <div>
                <div style="font-size:11px;font-weight:800;color:var(--t3);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:14px">Company</div>
                <?php $__currentLoopData = ['Home'=>'home','About'=>'about','Plans'=>'plans.public','Contact'=>'contact']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label=>$route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($route)); ?>" style="display:block;font-size:14px;color:var(--t2);text-decoration:none;margin-bottom:9px;transition:color .15s" onmouseenter="this.style.color='#fff'" onmouseleave="this.style.color='rgba(255,255,255,.65)'"><?php echo e($label); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div>
                <div style="font-size:11px;font-weight:800;color:var(--t3);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:14px">Account</div>
                <a href="<?php echo e(route('login')); ?>"    style="display:block;font-size:14px;color:var(--t2);text-decoration:none;margin-bottom:9px">Sign In</a>
                <a href="<?php echo e(route('register')); ?>" style="display:block;font-size:14px;color:var(--t2);text-decoration:none;margin-bottom:9px">Register</a>
                <a href="<?php echo e(route('dashboard')); ?>" style="display:block;font-size:14px;color:var(--t2);text-decoration:none;margin-bottom:9px">Dashboard</a>
            </div>
            <div>
                <div style="font-size:11px;font-weight:800;color:var(--t3);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:14px">Legal</div>
                <a href="#" style="display:block;font-size:14px;color:var(--t2);text-decoration:none;margin-bottom:9px">Privacy Policy</a>
                <a href="#" style="display:block;font-size:14px;color:var(--t2);text-decoration:none;margin-bottom:9px">Terms of Service</a>
                <a href="#" style="display:block;font-size:14px;color:var(--t2);text-decoration:none;margin-bottom:9px">Risk Disclosure</a>
            </div>
        </div>
        <div class="footer-bottom">
            <div style="font-size:13px;color:var(--t3)">© <?php echo e(date('Y')); ?> <?php echo e($siteName); ?>. All rights reserved.</div>
            <div style="font-size:12px;color:var(--t3)">Invest responsibly. Past returns do not guarantee future results.</div>
        </div>
    </div>
</footer>

<script>
let menuOpen = false;
function toggleMobMenu() {
    menuOpen = !menuOpen;
    document.getElementById('mobMenu').classList.toggle('open', menuOpen);
    const icon = document.getElementById('hamIcon');
    icon.innerHTML = menuOpen
        ? '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>'
        : '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>';
}
window.addEventListener('scroll', () => {
    const nav = document.getElementById('pubNav');
    nav.style.background = window.scrollY > 40 ? 'rgba(7,7,15,0.98)' : 'rgba(7,7,15,0.85)';
});
</script>


<div id="google_translate_element"
     style="position:fixed;bottom:16px;right:16px;z-index:1000"></div>

<style>
/* Override Google Translate default widget styles */
#google_translate_element .goog-te-gadget {
    font-family: inherit !important;
    font-size: 0 !important;
}
#google_translate_element .goog-te-gadget-simple {
    background: rgba(10,10,20,0.92) !important;
    border: 1px solid rgba(255,255,255,0.12) !important;
    border-radius: 10px !important;
    padding: 7px 12px !important;
    backdrop-filter: blur(16px) !important;
}
#google_translate_element .goog-te-gadget-simple .goog-te-menu-value span {
    color: rgba(255,255,255,0.75) !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
}
#google_translate_element .goog-te-gadget-simple img { display:none !important; }
/* Hide Google Translate top banner */
.goog-te-banner-frame { display: none !important; }
body { top: 0 !important; }
</style>

<script type="text/javascript">
/* ─── GOOGLE TRANSLATE ──────────────────────────── */
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        autoDisplay: false,
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        multilanguagePage: true,
    }, 'google_translate_element');
}
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>


<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/layouts/public.blade.php ENDPATH**/ ?>