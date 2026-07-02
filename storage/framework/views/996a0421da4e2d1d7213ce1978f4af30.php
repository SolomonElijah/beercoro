<?php $__env->startSection('title','Home'); ?>
<?php $__env->startSection('content'); ?>

<?php echo $__env->make('partials.fomo-notifications', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<style>
/* ── Home-page responsive helpers ── */
.video-wrap {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    background: #0a0a18;
    border: 1px solid var(--border);
    aspect-ratio: 16 / 9;
    width: 100%;
}
.video-wrap iframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: 0;
    display: block;
}
.feat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr));
    gap: 16px;
}
.plan-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr));
    gap: 18px;
}
.steps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 200px), 1fr));
    gap: 8px;
}
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
}
@media (max-width: 640px) {
    .gallery-grid { grid-template-columns: repeat(2, 1fr); }
    .steps-grid   { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 380px) {
    .gallery-grid { grid-template-columns: 1fr 1fr; }
    .steps-grid   { grid-template-columns: 1fr; }
}
</style>


<section style="position:relative;min-height:100svh;display:flex;align-items:center;overflow:hidden">
    <div style="position:absolute;inset:0;z-index:0">
        <img src="https://images.unsplash.com/photo-1608270586620-248524c67de9?w=1600&q=80&auto=format&fit=crop"
             alt="<?php echo e($siteName); ?>"
             style="width:100%;height:100%;object-fit:cover;opacity:.35"
             onerror="this.style.display='none'">
        <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(7,7,15,.96) 0%,rgba(30,5,15,.82) 50%,rgba(7,7,15,.93) 100%)"></div>
        <div style="position:absolute;top:30%;left:50%;transform:translate(-50%,-50%);width:min(800px,150vw);height:600px;background:radial-gradient(ellipse,color-mix(in srgb, var(--red) 20%, transparent) 0%,transparent 70%);pointer-events:none"></div>
    </div>

    <div class="section-center" style="position:relative;z-index:1;padding:clamp(40px,8vw,80px) clamp(16px,4vw,60px);width:100%">
        <div style="max-width:780px">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:22px;flex-wrap:wrap">
                <span class="pub-badge badge-gold">🍺 <?php echo e($siteName); ?></span>
                <span class="pub-badge badge-red">Buy Shares and Grow</span>
            </div>
            <h1 style="font-size:clamp(32px,6vw,76px);font-weight:900;letter-spacing:-2px;line-height:1.06;margin-bottom:22px">
                Invest in the<br>
                <span class="grad-text">Golden Light</span><br>
                of Tomorrow by <span class="grad-text"><?php echo e($siteName); ?></span>
            </h1>
            <p style="font-size:clamp(14px,1.8vw,18px);color:var(--t2);line-height:1.7;max-width:540px;margin-bottom:34px">
                Join thousands of investors earning daily passive income through <?php echo e($siteName); ?>'s exclusive investment plans — powered by the spirit of <?php echo e($siteName); ?>.
            </p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center">
                <a href="<?php echo e(route('register')); ?>" class="btn-primary" style="font-size:clamp(14px,2vw,16px);padding:13px 28px">
                    Start Earning Today
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="<?php echo e(route('plans.public')); ?>" class="btn-outline" style="font-size:clamp(13px,1.8vw,15px);padding:12px 22px">View Plans</a>
            </div>

            
            <div style="display:flex;gap:clamp(18px,4vw,36px);margin-top:44px;flex-wrap:wrap">
                <?php $__currentLoopData = [['5,000+','Active Investors'],['$2M+','Total Returns Paid'],['99.8%','Uptime'],['24/7','Support']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$val,$lbl]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <div style="font-size:clamp(18px,3vw,28px);font-weight:800;letter-spacing:-.5px;color:#fff"><?php echo e($val); ?></div>
                    <div style="font-size:11px;color:var(--t3);margin-top:3px;font-weight:500"><?php echo e($lbl); ?></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <div style="position:absolute;bottom:28px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:5px;opacity:.45;animation:bounce 2s ease-in-out infinite">
        <div style="font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:var(--t3)">Scroll</div>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.4)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
    <style>@keyframes bounce{0%,100%{transform:translateX(-50%) translateY(0)}50%{transform:translateX(-50%) translateY(8px)}}</style>
</section>


<section style="padding:clamp(48px,7vw,96px) clamp(16px,4vw,60px);background:var(--card);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="section-center">
        <div style="text-align:center;margin-bottom:36px">
            <div class="section-label">The Essence</div>
            <h2 class="section-title">The Spirit of <span class="grad-text"><?php echo e($siteName); ?></span></h2>
            <p class="section-sub" style="max-width:520px;margin:0 auto">Crisp. Refreshing. Pure golden light in every drop. Experience the beer that inspired a global investment revolution.</p>
        </div>
        <div class="grid-2" style="gap:16px">
            <div class="video-wrap">
                <iframe src="https://www.youtube.com/embed/z5vStfTfRkI?si=zquy8-ncf6_YtYbj"
                    title="<?php echo e($siteName); ?> video"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
            <div class="video-wrap">
                <iframe src="https://www.youtube.com/embed/Rotlk9dLKJY?si=ayNXJVCsT-l1Tdwt"
                    title="<?php echo e($siteName); ?> video 2"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>


<section class="section">
    <div class="section-center">
        <div style="text-align:center;margin-bottom:44px">
            <div class="section-label">Why Choose Us</div>
            <h2 class="section-title">Built for <span class="grad-text">Serious Investors</span></h2>
            <p class="section-sub" style="max-width:500px;margin:0 auto">Everything you need to grow your wealth — transparently, securely, and profitably.</p>
        </div>
        <div class="feat-grid">
            <?php $__currentLoopData = [
                ['🛡️','Military-Grade Security','Your investments are protected by enterprise-level encryption and multi-layer protocols.','rgba(99,102,241,.12)','rgba(99,102,241,.2)'],
                ['📈','Daily Passive Income','Earn returns automatically credited every 24 hours — no active work required.','rgba(34,197,94,.12)','rgba(34,197,94,.2)'],
                ['💸','Fast Withdrawals','Request your earnings anytime. Most withdrawals processed within 24 hours.','rgba(245,158,11,.12)','rgba(245,158,11,.2)'],
                ['🤝','Referral Rewards','Invite friends and earn commissions every time they purchase a plan.','color-mix(in srgb, var(--red) 12%, transparent)','color-mix(in srgb, var(--red) 20%, transparent)'],
                ['🌍','Multi-Currency','View your balance in USD, NGN, EUR and more. Invest globally with ease.','rgba(6,182,212,.12)','rgba(6,182,212,.2)'],
                ['📊','Real-Time Tracking','Monitor plan performance, earning history, and team stats on your dashboard.','rgba(139,92,246,.12)','rgba(139,92,246,.2)'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$title,$desc,$bg,$border]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="pub-card" style="padding:24px 20px">
                <div style="width:48px;height:48px;border-radius:13px;background:<?php echo e($bg); ?>;border:1px solid <?php echo e($border); ?>;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:16px"><?php echo e($icon); ?></div>
                <div style="font-size:15px;font-weight:800;letter-spacing:-.2px;margin-bottom:8px"><?php echo e($title); ?></div>
                <div style="font-size:13px;color:var(--t2);line-height:1.6"><?php echo e($desc); ?></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section style="padding:0 clamp(16px,4vw,60px) clamp(48px,7vw,90px)">
    <div class="section-center">
        <div style="text-align:center;margin-bottom:32px">
            <div class="section-label">Gallery</div>
            <h2 class="section-title">The <span class="grad-text">Golden Experience</span></h2>
        </div>

        
        <div class="video-wrap" style="margin-bottom:16px;border-radius:18px">
            <iframe src="https://www.youtube.com/embed/i8P8uN4fdpQ?si=xLT5RUVvuQMpefke"
                title="<?php echo e($siteName); ?> golden experience"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>

        
        <div class="gallery-grid">
            <?php $__currentLoopData = [
               
              
                ['https://images.unsplash.com/photo-1584225064785-c62a8b43d148?w=500&q=75&fit=crop','Light beer style'],
                ['https://images.unsplash.com/photo-1535958636474-b021ee887b13?w=500&q=75&fit=crop','Beer and sunset'],
                ['https://images.unsplash.com/photo-1608270586620-248524c67de9?w=500&q=75&fit=crop','Beer bottles close'],
                
                ['https://images.unsplash.com/photo-1567696911980-2eed69a46042?w=500&q=75&fit=crop','Craft beer golden'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$url,$alt]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="border-radius:12px;overflow:hidden;aspect-ratio:1;background:var(--card);border:1px solid var(--border)">
                <img src="<?php echo e($url); ?>" alt="<?php echo e($alt); ?>"
                     loading="lazy"
                     style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s"
                     onmouseenter="this.style.transform='scale(1.06)'"
                     onmouseleave="this.style.transform='scale(1)'"
                     onerror="this.parentElement.style.background='linear-gradient(135deg,#1a0010,#3b0020)'">
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<?php if($packages->count()): ?>
<section class="section" style="background:var(--card);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="section-center">
        <div style="text-align:center;margin-bottom:40px">
            <div class="section-label">Investment Plans</div>
            <h2 class="section-title">Start with Any <span class="grad-text">Budget</span></h2>
            <p class="section-sub" style="max-width:460px;margin:0 auto">Pick a plan that fits your goals and start receiving daily income within 24 hours of purchase.</p>
        </div>
        <div class="plan-grid" style="margin-bottom:32px">
            <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pkg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="<?php echo e($idx===1 ? 'position:relative;padding-top:22px' : ''); ?>">
                <?php if($idx===1): ?>
                <div style="position:absolute;top:8px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,var(--red),var(--red2));color:#fff;font-size:11px;font-weight:800;padding:4px 16px;border-radius:99px;white-space:nowrap;letter-spacing:.5px;box-shadow:0 4px 12px color-mix(in srgb, var(--red) 35%, transparent);z-index:1">⭐ MOST POPULAR</div>
                <?php endif; ?>
                <div class="pub-card" style="<?php echo e($idx===1 ? 'border-color:color-mix(in srgb, var(--red) 40%, transparent);box-shadow:0 16px 50px color-mix(in srgb, var(--red) 15%, transparent)' : ''); ?>">
                <div style="padding:22px 20px">
                    <div style="font-size:10px;font-weight:800;color:var(--t3);text-transform:uppercase;letter-spacing:1px;margin-bottom:6px"><?php echo e(strtoupper($pkg->tier ?? 'VIP')); ?></div>
                    <div style="font-size:18px;font-weight:800;letter-spacing:-.3px;margin-bottom:4px;color:<?php echo e($idx===1 ? 'var(--red2)' : 'var(--t1)'); ?>"><?php echo e($pkg->name); ?></div>
                    <div style="font-size:clamp(28px,5vw,36px);font-weight:900;letter-spacing:-1px;margin:12px 0 4px"><?php echo e(convertCurrency($pkg->price_usd)); ?></div>
                    <div style="font-size:11.5px;color:var(--t3);margin-bottom:18px">one-time investment</div>
                    <div style="height:1px;background:var(--border);margin-bottom:16px"></div>
                    <?php $__currentLoopData = [
                        ['Daily Income', convertCurrency($pkg->daily_income_usd)],
                        ['Total Return', convertCurrency($pkg->total_income_usd)],
                        ['Duration',     $pkg->validity_days.' days'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label,$val]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                        <span style="font-size:13px;color:var(--t2)"><?php echo e($label); ?></span>
                        <span style="font-size:13.5px;font-weight:800;color:<?php echo e($idx===1 ? 'var(--red2)' : '#4ade80'); ?>"><?php echo e($val); ?></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('register')); ?>" class="<?php echo e($idx===1 ? 'btn-primary' : 'btn-outline'); ?>" style="width:100%;margin-top:12px;display:flex;justify-content:center;font-size:14px;padding:11px">
                        Get Started
                    </a>
                </div>
            </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div style="text-align:center">
            <a href="<?php echo e(route('plans.public')); ?>" class="btn-outline">View All Plans →</a>
        </div>
    </div>
</section>
<?php endif; ?>


<section class="section">
    <div class="section-center">
        <div style="text-align:center;margin-bottom:44px">
            <div class="section-label">How It Works</div>
            <h2 class="section-title">Four Steps to <span class="grad-text">Daily Earnings</span></h2>
        </div>
        <div class="steps-grid">
            <?php $__currentLoopData = [
                ['01','Create Account','Sign up in 60 seconds. Just your email and password — no paperwork.'],
                ['02','Deposit Funds','Send crypto to our wallet and upload your payment proof for fast verification.'],
                ['03','Choose a Plan','Select a plan that matches your goals and start earning daily returns.'],
                ['04','Withdraw Anytime','Request withdrawals anytime and receive earnings to your crypto wallet.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$num,$title,$desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="text-align:center;padding:18px 14px">
                <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,color-mix(in srgb, var(--red) 20%, transparent),color-mix(in srgb, var(--red) 5%, transparent));border:2px solid color-mix(in srgb, var(--red) 30%, transparent);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:17px;font-weight:900;color:var(--red2)"><?php echo e($num); ?></div>
                <div style="font-size:15px;font-weight:800;letter-spacing:-.2px;margin-bottom:8px"><?php echo e($title); ?></div>
                <div style="font-size:13px;color:var(--t2);line-height:1.6;max-width:180px;margin:0 auto"><?php echo e($desc); ?></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section style="padding:clamp(48px,7vw,88px) clamp(16px,4vw,60px);background:linear-gradient(135deg,#1a0010 0%,#3b0020 40%,var(--red) 80%,var(--red2) 100%);position:relative;overflow:hidden">
    <div style="position:absolute;top:-100px;right:-100px;width:400px;height:400px;border-radius:50%;background:rgba(255,255,255,.04);pointer-events:none"></div>
    <div style="position:absolute;bottom:-150px;left:-80px;width:500px;height:500px;border-radius:50%;background:rgba(255,255,255,.03);pointer-events:none"></div>
    <div class="section-center" style="text-align:center;position:relative;z-index:1">
        <div style="font-size:clamp(24px,4vw,46px);font-weight:900;letter-spacing:-.8px;margin-bottom:14px;line-height:1.1">Ready to Start Earning?</div>
        <p style="font-size:clamp(13px,1.6vw,16px);color:rgba(255,255,255,.8);max-width:460px;margin:0 auto 32px;line-height:1.65">Join 5,000+ investors already earning daily passive income. Create your free account in under a minute.</p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a href="<?php echo e(route('register')); ?>" style="display:inline-flex;align-items:center;gap:8px;padding:13px clamp(20px,4vw,34px);border-radius:13px;background:#fff;color:var(--red);font-size:clamp(13px,1.5vw,15px);font-weight:800;text-decoration:none;box-shadow:0 8px 28px rgba(0,0,0,.3);transition:transform .15s">
                Create Free Account
            </a>
            <a href="<?php echo e(route('plans.public')); ?>" style="display:inline-flex;align-items:center;gap:8px;padding:13px clamp(18px,3vw,28px);border-radius:13px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.28);color:#fff;font-size:clamp(13px,1.5vw,15px);font-weight:700;text-decoration:none">
                Browse Plans
            </a>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/public/home.blade.php ENDPATH**/ ?>