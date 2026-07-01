<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>


<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-bottom:24px">
    <?php $__currentLoopData = [
        ['label'=>'Total Users',        'value'=> number_format($stats['total_users']),              'color'=>'#60a5fa', 'bg'=>'rgba(59,130,246,0.12)',  'border'=>'rgba(59,130,246,0.2)',
         'icon'=>'<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>'],
        ['label'=>'Total Deposits',     'value'=> '$'.number_format($stats['total_deposits'],2),      'color'=>'#4ade80', 'bg'=>'rgba(34,197,94,0.12)',   'border'=>'rgba(34,197,94,0.2)',
         'icon'=>'<rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>'],
        ['label'=>'Pending Deposits',   'value'=> $stats['pending_deposits'],                         'color'=>'#fbbf24', 'bg'=>'rgba(245,158,11,0.12)', 'border'=>'rgba(245,158,11,0.2)',
         'icon'=>'<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
        ['label'=>'Pending Withdrawals','value'=> $stats['pending_withdrawals'],                      'color'=>'#f87171', 'bg'=>'rgba(239,68,68,0.12)',   'border'=>'rgba(239,68,68,0.2)',
         'icon'=>'<path d="M12 5v14M5 12l7 7 7-7"/>'],
        ['label'=>'Active Packages',    'value'=> $stats['active_packages'],                          'color'=>'#a78bfa', 'bg'=>'rgba(139,92,246,0.12)', 'border'=>'rgba(139,92,246,0.2)',
         'icon'=>'<path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>'],
        ['label'=>'Income Paid',        'value'=> '$'.number_format($stats['total_income_paid'],2),  'color'=>'#22d3ee', 'bg'=>'rgba(6,182,212,0.12)',   'border'=>'rgba(6,182,212,0.2)',
         'icon'=>'<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>'],
        ['label'=>'Referral Paid',      'value'=> '$'.number_format($stats['total_referrals'],2),    'color'=>'#f472b6', 'bg'=>'rgba(236,72,153,0.12)',  'border'=>'rgba(236,72,153,0.2)',
         'icon'=>'<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>'],
        ['label'=>'Total Packages',     'value'=> $stats['total_packages'],                           'color'=>'#ff6b6b', 'bg'=>'rgba(200,16,46,0.12)',  'border'=>'rgba(200,16,46,0.2)',
         'icon'=>'<path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/>'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="a-stat">
        <div class="a-stat-icon" style="background:<?php echo e($s['bg']); ?>;border:1px solid <?php echo e($s['border']); ?>">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="<?php echo e($s['color']); ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?php echo $s['icon']; ?></svg>
        </div>
        <div class="a-stat-val" style="color:<?php echo e($s['color']); ?>"><?php echo e($s['value']); ?></div>
        <div class="a-stat-lbl"><?php echo e($s['label']); ?></div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">

    
    <div class="a-card">
        <div class="a-card-head">
            <span>Pending Deposits</span>
            <?php if($recentDeposits->isNotEmpty()): ?>
            <span class="badge badge-gold"><?php echo e($recentDeposits->count()); ?></span>
            <?php endif; ?>
        </div>
        <?php if($recentDeposits->isEmpty()): ?>
        <div style="text-align:center;padding:32px 16px;color:var(--t3);font-size:13px">No pending deposits</div>
        <?php else: ?>
        <div style="padding:0 14px">
            <?php $__currentLoopData = $recentDeposits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)<?php echo e($loop->last ? ';border-bottom:none' : ''); ?>">
                <div>
                    <div style="font-size:13.5px;font-weight:700"><?php echo e($d->user->name); ?></div>
                    <div style="font-size:11px;color:var(--t3);margin-top:2px"><?php echo e($d->reference); ?> · <?php echo e($d->crypto_symbol); ?></div>
                </div>
                <div style="text-align:right">
                    <div style="font-size:14px;font-weight:800;color:#4ade80">$<?php echo e(number_format($d->amount_usd,2)); ?></div>
                    <a href="<?php echo e(route('admin.deposits.show', $d)); ?>" style="font-size:11px;color:#818cf8;text-decoration:none">Review →</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div style="padding:12px 14px;border-top:1px solid var(--border)">
            <a href="<?php echo e(route('admin.deposits.index')); ?>" class="btn-ghost" style="font-size:12px;width:100%;text-align:center">View All Deposits</a>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="a-card">
        <div class="a-card-head">
            <span>Pending Withdrawals</span>
            <?php if($recentWithdrawals->isNotEmpty()): ?>
            <span class="badge badge-red"><?php echo e($recentWithdrawals->count()); ?></span>
            <?php endif; ?>
        </div>
        <?php if($recentWithdrawals->isEmpty()): ?>
        <div style="text-align:center;padding:32px 16px;color:var(--t3);font-size:13px">No pending withdrawals</div>
        <?php else: ?>
        <div style="padding:0 14px">
            <?php $__currentLoopData = $recentWithdrawals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)<?php echo e($loop->last ? ';border-bottom:none' : ''); ?>">
                <div>
                    <div style="font-size:13.5px;font-weight:700"><?php echo e($w->user->name); ?></div>
                    <div style="font-size:11px;color:var(--t3);margin-top:2px"><?php echo e($w->reference); ?> · <?php echo e($w->crypto_symbol); ?></div>
                </div>
                <div style="text-align:right">
                    <div style="font-size:14px;font-weight:800;color:#f87171">$<?php echo e(number_format($w->amount_usd,2)); ?></div>
                    <span style="font-size:11px;color:<?php echo e($w->status==='gate_pending' ? '#fbbf24' : '#a5b4fc'); ?>">
                        <?php echo e($w->status==='gate_pending' ? 'Fee Pending' : 'Awaiting'); ?>

                    </span>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div style="padding:12px 14px;border-top:1px solid var(--border)">
            <a href="<?php echo e(route('admin.withdrawals.index')); ?>" class="btn-ghost" style="font-size:12px;width:100%;text-align:center">View All Withdrawals</a>
        </div>
        <?php endif; ?>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>