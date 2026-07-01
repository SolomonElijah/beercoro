<?php $__env->startSection('title', 'Deposits'); ?>
<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px">
    <div>
        <div class="page-title">Deposits</div>
        <div class="page-sub">Your payment history</div>
    </div>
    <a href="<?php echo e(route('deposits.create')); ?>" class="btn-primary btn-sm">+ New</a>
</div>

<?php if($deposits->isEmpty()): ?>
<div class="card">
    <div class="empty-state">
        <div class="empty-icon">💳</div>
        <div class="empty-title">No Deposits Yet</div>
        <div class="empty-sub">Make your first deposit to get started with an investment plan</div>
        <a href="<?php echo e(route('deposits.create')); ?>" class="btn-primary btn-sm">Make First Deposit</a>
    </div>
</div>
<?php else: ?>
<div class="card" style="padding:0 16px">
    <?php $__currentLoopData = $deposits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="list-item">
        <div class="list-icon"
             style="background:<?php echo e($d->status==='approved' ? 'rgba(34,197,94,0.1)' : ($d->status==='rejected' ? 'rgba(239,68,68,0.1)' : 'rgba(245,158,11,0.1)')); ?>;
                    border:1px solid <?php echo e($d->status==='approved' ? 'rgba(34,197,94,0.2)' : ($d->status==='rejected' ? 'rgba(239,68,68,0.2)' : 'rgba(245,158,11,0.2)')); ?>">
            <?php if($d->status === 'approved'): ?>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            <?php elseif($d->status === 'rejected'): ?>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            <?php else: ?>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <?php endif; ?>
        </div>
        <div style="flex:1;min-width:0">
            <div style="font-size:13.5px;font-weight:700;color:var(--t1)"><?php echo e($d->reference); ?></div>
            <div style="font-size:11.5px;color:var(--t3);margin-top:2px">
                <?php echo e($d->cryptoWallet->name ?? $d->crypto_symbol); ?> · <?php echo e($d->created_at->format('M d, Y')); ?>

            </div>
            <?php if($d->admin_note): ?>
            <div style="font-size:11px;color:var(--t3);margin-top:4px;background:rgba(255,255,255,0.04);border-radius:6px;padding:4px 8px">
                <?php echo e($d->admin_note); ?>

            </div>
            <?php endif; ?>
        </div>
        <div style="text-align:right;flex-shrink:0;margin-left:10px">
            <div style="font-size:14px;font-weight:800;color:var(--t1);letter-spacing:-0.3px"><?php echo e(convertCurrency($d->amount_usd)); ?></div>
            <div style="margin-top:4px">
                <?php if($d->status === 'approved'): ?>
                <span class="badge badge-green">Approved</span>
                <?php elseif($d->status === 'rejected'): ?>
                <span class="badge badge-red">Rejected</span>
                <?php else: ?>
                <span class="badge badge-gold">Pending</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div style="margin-top:16px"><?php echo e($deposits->links()); ?></div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/user/deposits/index.blade.php ENDPATH**/ ?>