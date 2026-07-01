<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>


<div style="margin-bottom:18px">
    <div style="font-size:13px;color:var(--t3);font-weight:500">Good day 👋</div>
    <div style="font-size:20px;font-weight:800;letter-spacing:-0.4px;margin-top:2px"><?php echo e(explode(' ', $user->name)[0]); ?></div>
</div>


<div class="wallet-card" style="margin-bottom:16px">
    <div style="position:relative;z-index:1">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <div style="font-size:12px;font-weight:600;color:rgba(255,255,255,0.65);letter-spacing:0.3px;text-transform:uppercase">Account Balance</div>
            <div style="font-size:11px;color:rgba(255,255,255,0.45);background:rgba(255,255,255,0.08);padding:3px 9px;border-radius:99px;font-weight:600">
                <?php echo e($user->preferred_currency ?? 'USD'); ?>

            </div>
        </div>
        <div style="font-size:36px;font-weight:800;letter-spacing:-1px;line-height:1;margin-bottom:14px">
            <?php echo e(convertCurrency($user->income_wallet)); ?>

        </div>
        <div style="height:1px;background:rgba(255,255,255,0.12);margin-bottom:14px"></div>
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-size:11px;color:rgba(255,255,255,0.5);font-weight:500;margin-bottom:2px">Total Earned</div>
                <div style="font-size:15px;font-weight:700;color:rgba(255,255,255,0.9)"><?php echo e(convertCurrency($user->total_earned)); ?></div>
            </div>
            <?php if($user->referral_wallet > 0): ?>
            <div style="text-align:right">
                <div style="font-size:11px;color:rgba(255,255,255,0.5);font-weight:500;margin-bottom:2px">Referral Wallet</div>
                <div style="font-size:15px;font-weight:700;color:#fcd34d"><?php echo e(convertCurrency($user->referral_wallet)); ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px">
    <a href="<?php echo e(route('deposits.create')); ?>" class="action-tile">
        <div class="action-icon" style="background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.2)">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>
            </svg>
        </div>
        <div class="action-label" style="font-size:13px;font-weight:700;color:var(--t1)">Deposit</div>
        <div style="font-size:11px;color:var(--t3)">Add Funds</div>
    </a>
    <a href="<?php echo e(route('withdrawals.create')); ?>" class="action-tile">
        <div class="action-icon" style="background:color-mix(in srgb, var(--red) 12%, transparent);border:1px solid color-mix(in srgb, var(--red) 20%, transparent)">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--red-2)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12l7 7 7-7"/>
            </svg>
        </div>
        <div class="action-label" style="font-size:13px;font-weight:700;color:var(--t1)">Withdraw</div>
        <div style="font-size:11px;color:var(--t3)">Cash Out</div>
    </a>
</div>


<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px">
    <div class="card stat-tile">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
            <div style="width:28px;height:28px;border-radius:8px;background:color-mix(in srgb, var(--red) 12%, transparent);border:1px solid color-mix(in srgb, var(--red) 20%, transparent);display:flex;align-items:center;justify-content:center">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
            </div>
        </div>
        <div class="stat-val" style="color:var(--red-2)"><?php echo e($totalProducts); ?></div>
        <div class="stat-lbl">Active Plans</div>
    </div>
    <div class="card stat-tile">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
            <div style="width:28px;height:28px;border-radius:8px;background:rgba(245,158,11,0.12);border:1px solid rgba(245,158,11,0.2);display:flex;align-items:center;justify-content:center">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            </div>
        </div>
        <div class="stat-val" style="color:#fbbf24"><?php echo e(convertCurrency($totalBenefit)); ?></div>
        <div class="stat-lbl">Plan Benefit</div>
    </div>
</div>


<?php if($user->referral_wallet > 0 && !$user->canWithdrawReferral()): ?>
<div class="card" style="padding:14px 16px;margin-bottom:16px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
        <div style="font-size:13px;font-weight:700">Referral Wallet</div>
        <span class="badge badge-gold"><?php echo e($user->successful_referrals); ?>/5</span>
    </div>
    <div style="font-size:22px;font-weight:800;color:#fbbf24;margin-bottom:10px"><?php echo e(convertCurrency($user->referral_wallet)); ?></div>
    <div class="progress-track" style="margin-bottom:7px">
        <div class="progress-fill" style="width:<?php echo e(($user->successful_referrals/5)*100); ?>%;background:linear-gradient(90deg,#f59e0b,#fbbf24)"></div>
    </div>
    <div style="font-size:11px;color:var(--t3)">
        <?php echo e(5 - $user->successful_referrals); ?> more referrals needed to unlock withdrawal
    </div>
</div>
<?php endif; ?>


<?php if($user->activePackages->count() > 0): ?>
<div class="section-title" style="margin-top:4px">My Active Plans</div>
<div style="display:flex;flex-direction:column;gap:10px">
    <?php $__currentLoopData = $user->activePackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $up): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card" style="padding:16px">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px">
            <div>
                <div style="font-size:15px;font-weight:800;letter-spacing:-0.3px;color:var(--red-2)"><?php echo e($up->package->name ?? 'Package'); ?></div>
                <div style="font-size:11.5px;color:var(--t3);margin-top:3px">Expires <?php echo e($up->expires_at->format('M d, Y')); ?></div>
            </div>
            <span class="badge badge-green">Active</span>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px">
            <div style="background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:10px;padding:10px;text-align:center">
                <div style="font-size:14px;font-weight:800;color:var(--red-2)"><?php echo e(convertCurrency($up->daily_income_usd)); ?></div>
                <div style="font-size:10px;color:var(--t3);margin-top:2px;font-weight:500">Daily Income</div>
            </div>
            <div style="background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:10px;padding:10px;text-align:center">
                <div style="font-size:14px;font-weight:800;color:var(--red-2)"><?php echo e(convertCurrency($up->total_income_usd)); ?></div>
                <div style="font-size:10px;color:var(--t3);margin-top:2px;font-weight:500">Total Income</div>
            </div>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--t3);margin-bottom:6px">
            <span>Progress</span>
            <span><?php echo e($up->days_remaining); ?> days left</span>
        </div>
        <div class="progress-track">
            <div class="progress-fill" style="width:<?php echo e($up->progressPercent()); ?>%"></div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php else: ?>
<div class="card" style="margin-top:4px">
    <div class="empty-state">
        <div class="empty-icon">🍺</div>
        <div class="empty-title">No Active Plans</div>
        <div class="empty-sub">Purchase a plan to start earning daily income automatically</div>
        <a href="<?php echo e(route('products.index')); ?>" class="btn-primary btn-sm">Browse Plans</a>
    </div>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/user/dashboard/index.blade.php ENDPATH**/ ?>