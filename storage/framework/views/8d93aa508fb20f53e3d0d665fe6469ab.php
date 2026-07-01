<?php $__env->startSection('title', 'Withdrawals'); ?>
<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px">
    <div>
        <div class="page-title">Withdrawals</div>
        <div class="page-sub">Your withdrawal history</div>
    </div>
    <a href="<?php echo e(route('withdrawals.create')); ?>" class="btn-primary btn-sm">+ Withdraw</a>
</div>

<?php if($withdrawals->isEmpty()): ?>
<div class="card">
    <div class="empty-state">
        <div class="empty-icon">💸</div>
        <div class="empty-title">No Withdrawals Yet</div>
        <div class="empty-sub">Once you have earnings, you can withdraw them here</div>
        <a href="<?php echo e(route('withdrawals.create')); ?>" class="btn-primary btn-sm">Request Withdrawal</a>
    </div>
</div>
<?php else: ?>
<div class="card" style="padding:0 16px">
    <?php $__currentLoopData = $withdrawals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="list-item" style="<?php echo e($w->status === 'gate_pending' ? 'flex-wrap:wrap;' : ''); ?>">
        <div class="list-icon"
             style="background:<?php echo e($w->status==='paid' ? 'rgba(34,197,94,0.1)' : ($w->status==='rejected' ? 'rgba(239,68,68,0.1)' : ($w->status==='gate_pending' ? 'rgba(99,102,241,0.1)' : 'rgba(245,158,11,0.1)'))); ?>;
                    border:1px solid <?php echo e($w->status==='paid' ? 'rgba(34,197,94,0.2)' : ($w->status==='rejected' ? 'rgba(239,68,68,0.2)' : ($w->status==='gate_pending' ? 'rgba(99,102,241,0.2)' : 'rgba(245,158,11,0.2)'))); ?>">
            <?php if($w->status === 'paid'): ?>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            <?php elseif($w->status === 'rejected'): ?>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            <?php elseif($w->status === 'gate_pending'): ?>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
            <?php else: ?>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <?php endif; ?>
        </div>
        <div style="flex:1;min-width:0">
            <div style="font-size:13.5px;font-weight:700;color:var(--t1)"><?php echo e($w->reference); ?></div>
            <div style="font-size:11.5px;color:var(--t3);margin-top:2px">
                <?php echo e(ucfirst($w->wallet_type)); ?> · <?php echo e($w->crypto_symbol); ?> · <?php echo e($w->created_at->format('M d, Y')); ?>

            </div>
            <?php if($w->admin_note): ?>
            <div style="font-size:11px;color:var(--t3);margin-top:4px;background:rgba(255,255,255,0.04);border-radius:6px;padding:4px 8px">
                <?php echo e($w->admin_note); ?>

            </div>
            <?php endif; ?>
        </div>
        <div style="text-align:right;flex-shrink:0;margin-left:10px">
            <div style="font-size:14px;font-weight:800;color:var(--t1);letter-spacing:-0.3px"><?php echo e(convertCurrency($w->amount_usd)); ?></div>
            <div style="margin-top:4px">
                <?php if($w->status === 'paid'): ?>
                <span class="badge badge-green">Paid</span>
                <?php elseif($w->status === 'rejected'): ?>
                <span class="badge badge-red">Rejected</span>
                <?php elseif($w->status === 'gate_pending'): ?>
                <span class="badge badge-blue">Fee Required</span>
                <?php else: ?>
                <span class="badge badge-gold">Pending</span>
                <?php endif; ?>
            </div>
        </div>
        <?php if($w->status === 'gate_pending'): ?>
        <div style="width:100%;margin-top:10px;padding-top:10px;border-top:1px solid var(--border)">
            <a href="<?php echo e(route('withdrawals.gates', $w->id)); ?>"
               style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;border-radius:10px;background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);text-decoration:none;color:#a5b4fc;font-size:13px;font-weight:700">
                Pay Required Fees to Proceed
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div style="margin-top:16px"><?php echo e($withdrawals->links()); ?></div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/user/withdrawals/index.blade.php ENDPATH**/ ?>