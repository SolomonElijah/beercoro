<?php $__env->startSection('title', 'Plans'); ?>
<?php $__env->startSection('content'); ?>

<div style="margin-bottom:18px">
    <div class="page-title">Investment Plans</div>
    <div class="page-sub">Choose a plan and start earning daily</div>
</div>


<div style="display:flex;flex-direction:column;gap:12px;margin-bottom:28px">
    <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pkg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card" style="overflow:hidden;transition:border-color .2s,box-shadow .2s"
         onmouseenter="this.style.borderColor='color-mix(in srgb, var(--red) 35%, transparent)';this.style.boxShadow='0 8px 32px color-mix(in srgb, var(--red) 10%, transparent)'"
         onmouseleave="this.style.borderColor='var(--border)';this.style.boxShadow='none'">

        
        <div style="padding:16px 16px 0;display:flex;align-items:center;gap:14px">
            <div style="width:62px;height:62px;border-radius:14px;background:color-mix(in srgb, var(--red) 8%, transparent);border:1px solid color-mix(in srgb, var(--red) 15%, transparent);display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden">
                <?php if($pkg->image): ?>
                <img src="<?php echo e(asset('storage/'.$pkg->image)); ?>" alt="<?php echo e($pkg->name); ?>"
                     style="width:100%;height:100%;object-fit:contain"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <div style="display:none;align-items:center;justify-content:center;width:100%;height:100%;font-size:24px">🍺</div>
                <?php else: ?>
                <span style="font-size:26px">🍺</span>
                <?php endif; ?>
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-size:16px;font-weight:800;letter-spacing:-0.3px;color:var(--red-2)"><?php echo e($pkg->name); ?></div>
                <div style="font-size:12px;color:var(--t3);margin-top:3px"><?php echo e($pkg->validity_days); ?>-day plan</div>
            </div>
            <div style="text-align:right;flex-shrink:0">
                <div style="font-size:18px;font-weight:800;color:var(--t1);letter-spacing:-0.4px"><?php echo e(convertCurrency($pkg->price_usd)); ?></div>
                <div style="font-size:11px;color:var(--t3);margin-top:2px">Price</div>
            </div>
        </div>

        
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0;margin:14px 0 0;border-top:1px solid var(--border)">
            <div style="padding:12px;text-align:center;border-right:1px solid var(--border)">
                <div style="font-size:13px;font-weight:800;color:#4ade80"><?php echo e(convertCurrency($pkg->daily_income_usd)); ?></div>
                <div style="font-size:10px;color:var(--t3);margin-top:2px;font-weight:500">Daily Income</div>
            </div>
            <div style="padding:12px;text-align:center;border-right:1px solid var(--border)">
                <div style="font-size:13px;font-weight:800;color:#fbbf24"><?php echo e(convertCurrency($pkg->total_income_usd)); ?></div>
                <div style="font-size:10px;color:var(--t3);margin-top:2px;font-weight:500">Total Income</div>
            </div>
            <div style="padding:12px;text-align:center">
                <div style="font-size:13px;font-weight:800;color:#818cf8"><?php echo e($pkg->validity_days); ?>d</div>
                <div style="font-size:10px;color:var(--t3);margin-top:2px;font-weight:500">Duration</div>
            </div>
        </div>
            <div style="padding:12px;text-align:center">
                <div style="font-size:13px;font-weight:400;color:#818cf8">After the Purchase, the profit will be automatically credited to your account within 24 hours</div>
               
            </div>
        
        <div style="padding:12px 16px">
            <a href="<?php echo e(route('products.buy', $pkg)); ?>" class="btn-primary w-full" style="font-size:14px;padding:11px 20px">
                Buy Plan — <?php echo e(convertCurrency($pkg->price_usd)); ?>

            </a>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<?php if($userPackages->count() > 0): ?>
<div class="section-title">My Purchases</div>
<div style="display:flex;flex-direction:column;gap:10px">
    <?php $__currentLoopData = $userPackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $up): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card" style="padding:14px 16px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--t1)"><?php echo e($up->package->name); ?></div>
                <div style="font-size:11px;color:var(--t3);margin-top:2px">
                    Purchased <?php echo e($up->purchased_at->format('M d, Y')); ?> · <?php echo e($up->days_remaining); ?> days left
                </div>
            </div>
            <span class="badge badge-green">Active</span>
        </div>
        <div class="progress-track">
            <div class="progress-fill" style="width:<?php echo e($up->progressPercent()); ?>%"></div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/user/products/index.blade.php ENDPATH**/ ?>