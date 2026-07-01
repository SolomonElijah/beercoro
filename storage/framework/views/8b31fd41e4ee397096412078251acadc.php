<?php $__env->startSection('title','Settings'); ?>
<?php $__env->startSection('page-title','Site Settings'); ?>
<?php $__env->startSection('content'); ?>

<div style="max-width:680px">
    <form method="POST" action="<?php echo e(route('admin.settings.update')); ?>" enctype="multipart/form-data"
          style="display:flex;flex-direction:column;gap:20px">
        <?php echo csrf_field(); ?>

        
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(200,16,46,0.12);border:1px solid rgba(200,16,46,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">🎨</span>
                Branding
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Site Name</label>
                    <input type="text" name="site_name" value="<?php echo e($settings['site_name']->value ?? 'BW Beers'); ?>"
                           class="a-input" style="width:100%" placeholder="BW Beers">
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Admin Email</label>
                    <input type="email" name="admin_email" value="<?php echo e($settings['admin_email']->value ?? ''); ?>"
                           class="a-input" style="width:100%" placeholder="admin@example.com">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Brand Color</label>
                    <div style="display:flex;align-items:center;gap:10px">
                        <input type="color" name="brand_color" value="<?php echo e($settings['brand_color']->value ?? '#c8102e'); ?>"
                               style="width:44px;height:38px;padding:2px;border-radius:8px;border:1px solid var(--border);background:transparent;cursor:pointer">
                        <span style="font-size:12px;color:var(--t3)">Used across the public site, dashboard & buttons</span>
                    </div>
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Brand Accent Color</label>
                    <div style="display:flex;align-items:center;gap:10px">
                        <input type="color" name="brand_color_2" value="<?php echo e($settings['brand_color_2']->value ?? '#ff3a58'); ?>"
                               style="width:44px;height:38px;padding:2px;border-radius:8px;border:1px solid var(--border);background:transparent;cursor:pointer">
                        <span style="font-size:12px;color:var(--t3)">Gradient partner & hover highlight</span>
                    </div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Site Logo</label>
                    <?php $logo = $settings['site_logo']->value ?? null; ?>
                    <?php if($logo): ?>
                    <div style="margin-bottom:8px">
                        <img src="<?php echo e(asset('storage/'.$logo)); ?>" style="height:40px;border-radius:8px;border:1px solid var(--border);object-contain">
                        <div style="font-size:11px;color:var(--t3);margin-top:4px">Current logo</div>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="site_logo" accept="image/*"
                           style="width:100%;padding:10px;border-radius:10px;background:rgba(255,255,255,0.03);border:1px dashed var(--border);color:var(--t2);font-size:12px;cursor:pointer">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">PNG, JPG, SVG. Shown in header & nav.</div>
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Favicon</label>
                    <?php $fav = $settings['site_favicon']->value ?? null; ?>
                    <?php if($fav): ?>
                    <div style="margin-bottom:8px">
                        <img src="<?php echo e(asset('storage/'.$fav)); ?>" style="height:24px;border-radius:4px;border:1px solid var(--border)">
                        <div style="font-size:11px;color:var(--t3);margin-top:4px">Current favicon</div>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="site_favicon" accept=".png,.ico,.jpg,.jpeg"
                           style="width:100%;padding:10px;border-radius:10px;background:rgba(255,255,255,0.03);border:1px dashed var(--border);color:var(--t2);font-size:12px;cursor:pointer">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">PNG or ICO. 32×32 or 64×64 recommended.</div>
                </div>
            </div>
        </div>

        
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(245,158,11,0.12);border:1px solid rgba(245,158,11,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">📢</span>
                Notice Banner
            </div>
            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Banner Text</label>
                <textarea name="notice_text" rows="2" class="a-input" style="width:100%;resize:none"
                          placeholder="Message shown to all users at the top of the app"><?php echo e($settings['notice_text']->value ?? ''); ?></textarea>
                <div style="font-size:11px;color:var(--t3);margin-top:5px">Shown on the notice strip above the user app. Leave blank to disable.</div>
            </div>
        </div>

        
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(99,102,241,0.12);border:1px solid rgba(99,102,241,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">🤝</span>
                Referral System
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Commission per Referral (USD)</label>
                    <input type="number" step="0.01" name="referral_commission_usd"
                           value="<?php echo e($settings['referral_commission_usd']->value ?? 3); ?>"
                           class="a-input" style="width:100%" placeholder="3.00">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">Credited when a referral purchases any plan</div>
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Referrals to Unlock Withdrawal</label>
                    <input type="number" name="referral_unlock_count"
                           value="<?php echo e($settings['referral_unlock_count']->value ?? 5); ?>"
                           class="a-input" style="width:100%" placeholder="5">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">How many successful referrals unlock the referral wallet</div>
                </div>
            </div>
        </div>

        
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">💸</span>
                Withdrawals
            </div>
            <div style="max-width:260px">
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Minimum Withdrawal (USD)</label>
                <input type="number" step="0.01" name="min_withdrawal_usd"
                       value="<?php echo e($settings['min_withdrawal_usd']->value ?? 10); ?>"
                       class="a-input" style="width:100%" placeholder="10.00">
                <div style="font-size:11px;color:var(--t3);margin-top:5px">Users cannot withdraw below this amount</div>
            </div>
        </div>

        
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(99,102,241,0.12);border:1px solid rgba(99,102,241,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">🔐</span>
                Admin Account
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div style="grid-column:1/-1">
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Login Email</label>
                    <input type="email" name="login_email" value="<?php echo e(auth('admin')->user()->email); ?>"
                           class="a-input" style="width:100%" placeholder="admin@example.com">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">Email address used to log in to the admin panel</div>
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">New Password</label>
                    <input type="password" name="new_password"
                           class="a-input" style="width:100%" placeholder="Leave blank to keep current">
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Confirm Password</label>
                    <input type="password" name="new_password_confirmation"
                           class="a-input" style="width:100%" placeholder="Repeat new password">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">Only updated if both fields are filled and match</div>
                </div>
            </div>
        </div>

        <div>
            <button type="submit" class="btn-primary" style="padding:14px 36px;font-size:15px">Save All Settings</button>
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/admin/settings/index.blade.php ENDPATH**/ ?>