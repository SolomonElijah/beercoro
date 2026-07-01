<?php $__env->startSection('title','Investment Plans'); ?>
<?php $__env->startSection('content'); ?>


<section style="padding:clamp(80px,10vw,130px) clamp(16px,4vw,60px) clamp(50px,6vw,80px);text-align:center;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:50%;transform:translateX(-50%);width:800px;height:500px;background:radial-gradient(ellipse,color-mix(in srgb, var(--red) 18%, transparent) 0%,transparent 65%);pointer-events:none"></div>
    <div class="section-center" style="position:relative;z-index:1">
        <div class="section-label">Investment Plans</div>
        <h1 class="section-title" style="margin-bottom:18px">Choose Your <span class="grad-text">Golden Path</span></h1>
        <p class="section-sub" style="max-width:540px;margin:0 auto 40px">
            Every plan earns you daily income automatically — credited to your account within 24 hours. Pick the one that fits your budget and goals.
        </p>
        
        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
            <?php $__currentLoopData = ['✓ No hidden fees','✓ Daily payouts','✓ Cancel anytime','✓ 24/7 support']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span style="padding:6px 16px;border-radius:99px;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.2);color:#4ade80;font-size:12.5px;font-weight:700"><?php echo e($pill); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section style="padding:0 clamp(16px,4vw,60px) clamp(60px,8vw,100px)">
    <div class="section-center">
        <?php if($packages->isEmpty()): ?>
        <div style="text-align:center;padding:80px 20px;color:var(--t3)">
            <div style="font-size:48px;margin-bottom:16px">🍺</div>
            <div style="font-size:18px;font-weight:700;margin-bottom:8px">Plans Coming Soon</div>
            <div style="font-size:14px">Investment plans are being configured. Check back soon.</div>
        </div>
        <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:22px">
            <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pkg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $featured = ($idx === 1 || $packages->count() === 1); ?>
            <div style="<?php echo e($featured ? 'position:relative;padding-top:22px' : ''); ?>">
                <?php if($featured): ?>
                <div style="position:absolute;top:8px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,var(--red),var(--red2));color:#fff;font-size:11px;font-weight:800;padding:5px 18px;border-radius:99px;white-space:nowrap;letter-spacing:.5px;box-shadow:0 4px 14px color-mix(in srgb, var(--red) 40%, transparent);z-index:1">⭐ BEST VALUE</div>
                <?php endif; ?>
                <div class="pub-card" style="<?php echo e($featured ? 'border-color:color-mix(in srgb, var(--red) 40%, transparent);box-shadow:0 20px 60px color-mix(in srgb, var(--red) 15%, transparent)' : ''); ?>">
                
                <div style="height:4px;background:<?php echo e($featured ? 'linear-gradient(90deg,var(--red),var(--red2))' : 'linear-gradient(90deg,rgba(255,255,255,.1),rgba(255,255,255,.05))'); ?>"></div>

                <div style="padding:28px 24px">
                    
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px">
                        <div>
                            <div style="font-size:11px;font-weight:800;color:var(--t3);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:6px"><?php echo e(strtoupper($pkg->tier ?? 'Plan')); ?></div>
                            <div style="font-size:22px;font-weight:900;letter-spacing:-.5px;color:<?php echo e($featured ? 'var(--red2)' : 'var(--t1)'); ?>"><?php echo e($pkg->name); ?></div>
                        </div>
                        <?php if($pkg->image): ?>
                        <div style="width:56px;height:56px;border-radius:14px;overflow:hidden;border:1px solid var(--border);flex-shrink:0">
                            <img src="<?php echo e(asset('storage/'.$pkg->image)); ?>" alt="<?php echo e($pkg->name); ?>" style="width:100%;height:100%;object-fit:contain">
                        </div>
                        <?php else: ?>
                        <div style="width:56px;height:56px;border-radius:14px;background:color-mix(in srgb, var(--red) 10%, transparent);border:1px solid color-mix(in srgb, var(--red) 20%, transparent);display:flex;align-items:center;justify-content:center;font-size:28px;flex-shrink:0">🍺</div>
                        <?php endif; ?>
                    </div>

                    
                    <div style="margin-bottom:22px;padding-bottom:22px;border-bottom:1px solid var(--border)">
                        <div style="font-size:42px;font-weight:900;letter-spacing:-1.5px;line-height:1"><?php echo e(convertCurrency($pkg->price_usd)); ?></div>
                        <div style="font-size:13px;color:var(--t3);margin-top:6px">one-time investment · <?php echo e($pkg->validity_days); ?>-day plan</div>
                    </div>

                    
                    <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:24px">
                        <?php $__currentLoopData = [
                            ['Daily Income',  convertCurrency($pkg->daily_income_usd), '#4ade80'],
                            ['Total Return',  convertCurrency($pkg->total_income_usd), '#fbbf24'],
                            ['Plan Duration', $pkg->validity_days.' days',              '#818cf8'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label,$val,$color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;border-radius:10px;background:rgba(255,255,255,.03);border:1px solid var(--border)">
                            <span style="font-size:13.5px;color:var(--t2)"><?php echo e($label); ?></span>
                            <span style="font-size:14px;font-weight:800;color:<?php echo e($color); ?>"><?php echo e($val); ?></span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php if($pkg->description): ?>
                    <p style="font-size:12.5px;color:var(--t3);line-height:1.55;margin-bottom:20px"><?php echo e($pkg->description); ?></p>
                    <?php endif; ?>

                    <a href="<?php echo e(route('register')); ?>" class="<?php echo e($featured ? 'btn-primary' : 'btn-outline'); ?>" style="width:100%;font-size:14px;padding:13px;display:flex;justify-content:center;align-items:center;gap:8px">
                        Invest Now
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                    <div style="text-align:center;font-size:11.5px;color:var(--t3);margin-top:10px">No credit card required</div>
                </div>
            </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>
</section>


<section class="section" style="background:var(--card);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="section-center">
        <div class="grid-2" style="gap:clamp(28px,4vw,48px);align-items:center">
            <div>
                <div class="section-label">See It In Action</div>
                <h2 class="section-title" style="margin-bottom:18px">How Our <span class="grad-text">Plans Work</span></h2>
                <p style="font-size:15px;color:var(--t2);line-height:1.75;margin-bottom:20px">
                    Once you purchase a plan, our system automatically calculates your daily earnings and credits them to your income wallet every 24 hours. You can withdraw at any time.
                </p>
                <div style="display:flex;flex-direction:column;gap:14px">
                    <?php $__currentLoopData = ['Purchase any plan with your deposited funds','Daily income auto-credited every 24 hours','Withdraw earnings to your crypto wallet anytime','Earn referral commissions on top of plan income']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="display:flex;align-items:center;gap:14px">
                        <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--red),var(--red2));display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:#fff;flex-shrink:0"><?php echo e($i+1); ?></div>
                        <span style="font-size:14px;color:var(--t2)"><?php echo e($step); ?></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <a href="<?php echo e(route('register')); ?>" class="btn-primary" style="margin-top:30px">Start Today</a>
            </div>
            <div style="position:relative;border-radius:16px;overflow:hidden;aspect-ratio:16/9;background:#0a0a18;border:1px solid var(--border)">
                <iframe src="https://www.youtube.com/embed/sKHagtaKhiI?rel=0&modestbranding=1"
                    title="Investment Returns"
                    style="position:absolute;inset:0;width:100%;height:100%;border:0;display:block"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>


<section class="section">
    <div class="section-center">
        <div style="text-align:center;margin-bottom:52px">
            <div class="section-label">FAQ</div>
            <h2 class="section-title">Common <span class="grad-text">Questions</span></h2>
        </div>
        <div style="max-width:720px;margin:0 auto;display:flex;flex-direction:column;gap:12px">
            <?php $__currentLoopData = [
                ['How soon do I start earning?','Within 24 hours of your plan purchase being approved, daily income begins crediting automatically.'],
                ['Can I have multiple plans?','Yes! You can purchase as many plans as you like. All daily incomes accumulate in your single income wallet.'],
                ['What crypto can I deposit?','We accept USDT (TRC20, ERC20), Bitcoin, and other major cryptocurrencies. Check the deposit page for the full list.'],
                ['Is there a minimum deposit?','The minimum deposit is determined by the plan price. Some plans start at very accessible amounts.'],
                ['When can I withdraw?','You can request withdrawals at any time from your income wallet. Referral wallet requires 5 successful referrals.'],
                ['What is the referral programme?','Share your unique link. When someone joins and buys a plan, you earn a commission — automatically, instantly.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$q,$a]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="pub-card" style="padding:0" x-data="{open:false}">
                <button @click="open=!open" style="width:100%;text-align:left;padding:18px 22px;background:none;border:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:16px">
                    <span style="font-size:15px;font-weight:700;color:var(--t1)"><?php echo e($q); ?></span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.4)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" :style="open ? 'transform:rotate(180deg)' : ''" style="flex-shrink:0;transition:transform .2s"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div x-show="open" x-transition style="padding:0 22px 18px;font-size:14px;color:var(--t2);line-height:1.65"><?php echo e($a); ?></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/public/plans.blade.php ENDPATH**/ ?>