<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#07070f">
    <title>Register — <?php echo e($siteName); ?></title>
    <?php if($siteFavicon): ?><link rel="icon" href="<?php echo e(asset('storage/'.$siteFavicon)); ?>"><?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg: #07070f; --bg-card: #0f0f1e; --glass: rgba(255,255,255,0.04);
            --border: rgba(255,255,255,0.08); --border-md: rgba(255,255,255,0.14);
            --red: <?php echo e($brandColor); ?>; --red-2: <?php echo e($brandColor2); ?>; --red-glow: color-mix(in srgb, var(--red) 25%, transparent);
            --t1:#fff; --t2:rgba(255,255,255,0.6); --t3:rgba(255,255,255,0.32);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
        body {
            background: var(--bg);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
            color: var(--t1);
            display: flex; align-items: flex-start; justify-content: center;
            padding: 24px 16px 48px; min-height: 100dvh;
            background-image: radial-gradient(ellipse 80% 50% at 50% -10%, color-mix(in srgb, var(--red) 15%, transparent) 0%, transparent 60%);
        }
        .auth-wrap { width: 100%; max-width: 420px; animation: fadeUp .32s ease; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }

        .brand { text-align: center; margin-bottom: 28px; margin-top: 8px; }
        .brand-icon {
            width: 52px; height: 52px; border-radius: 15px; margin: 0 auto 12px;
            background: linear-gradient(135deg, var(--red), var(--red-2));
            display: flex; align-items: center; justify-content: center; font-size: 24px;
            box-shadow: 0 10px 28px var(--red-glow);
        }
        .brand-name { font-size: 22px; font-weight: 800; letter-spacing: -0.5px; }

        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 26px 24px 28px;
            box-shadow: 0 24px 64px rgba(0,0,0,0.5);
        }
        .auth-title { font-size: 18px; font-weight: 800; letter-spacing: -0.4px; margin-bottom: 18px; }

        .field { margin-bottom: 14px; }
        .field label {
            display: block; font-size: 12px; font-weight: 700; color: var(--t3);
            text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 7px;
        }
        .field input,
        .field select {
            width: 100%; padding: 12px 15px; border-radius: 12px;
            background: rgba(255,255,255,0.04); border: 1px solid var(--border);
            color: var(--t1); font-size: 15px; outline: none;
            appearance: none; -webkit-appearance: none;
            transition: border-color .18s, box-shadow .18s;
        }
        .field input::placeholder { color: var(--t3); }
        .field input:focus,
        .field select:focus {
            border-color: color-mix(in srgb, var(--red) 50%, transparent);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--red) 10%, transparent);
        }
        .field select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,0.4)' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 38px; }
        .field select option { background: #0f0f1e; color: #fff; }

        .referral-notice {
            display: flex; align-items: center; gap: 9px;
            background: rgba(99,102,241,0.09); border: 1px solid rgba(99,102,241,0.2);
            border-radius: 12px; padding: 11px 14px; margin-bottom: 16px;
            font-size: 13px; color: #a5b4fc;
        }

        .currency-note {
            font-size: 11px; color: var(--t3); margin-top: 5px; line-height: 1.4;
        }

        .btn-submit {
            width: 100%; padding: 14px; border-radius: 13px; margin-top: 6px;
            background: linear-gradient(135deg, var(--red) 0%, var(--red-2) 100%);
            color: #fff; font-size: 15px; font-weight: 700; letter-spacing: -0.2px;
            border: none; cursor: pointer;
            box-shadow: 0 8px 24px var(--red-glow);
            transition: opacity .18s, transform .14s;
        }
        .btn-submit:hover  { opacity: .9; transform: translateY(-1px); }
        .btn-submit:active { opacity: 1; transform: scale(.98); }

        .auth-footer { text-align: center; font-size: 13.5px; color: var(--t3); margin-top: 18px; }
        .auth-footer a { color: var(--red-2); text-decoration: none; font-weight: 600; }
        .auth-footer a:hover { text-decoration: underline; }

        .flash-error {
            background: rgba(239,68,68,0.10); border: 1px solid rgba(239,68,68,0.22);
            color: #fca5a5; border-radius: 12px; padding: 11px 14px;
            font-size: 13px; margin-bottom: 16px;
        }
        .flash-error ul { margin: 0; padding-left: 16px; }

        @media (min-width: 480px) {
            .auth-card { padding: 30px 30px 32px; }
            .auth-wrap  { max-width: 430px; }
        }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="brand">
        <?php if($siteLogo): ?>
        <div style="width:52px;height:52px;border-radius:15px;margin:0 auto 12px;overflow:hidden;border:1px solid var(--border)">
            <img src="<?php echo e(asset('storage/'.$siteLogo)); ?>" style="width:100%;height:100%;object-fit:contain">
        </div>
        <?php else: ?>
        <div class="brand-icon">🍺</div>
        <?php endif; ?>
        <div class="brand-name"><?php echo e($siteName); ?></div>
    </div>

    <div class="auth-card">
        <div class="auth-title">Create your account</div>

        <?php if($errors->any()): ?>
        <div class="flash-error">
            <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('register')); ?>">
            <?php echo csrf_field(); ?>

            <?php if($ref ?? null): ?>
                <input type="hidden" name="ref" value="<?php echo e($ref); ?>">
                <div class="referral-notice">
                    <span>🎉</span>
                    <span>Referral code <strong><?php echo e($ref); ?></strong> applied</span>
                </div>
            <?php endif; ?>

            <div class="field">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>"
                       placeholder="John Doe" required>
            </div>

            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
                       placeholder="you@example.com" required>
            </div>

            <div class="field">
                <label for="phone">Phone <span style="opacity:.5;font-weight:400;text-transform:none">(optional)</span></label>
                <input type="tel" id="phone" name="phone" value="<?php echo e(old('phone')); ?>"
                       placeholder="+1 234 567 8900">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Min. 8 characters" required minlength="8">
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       placeholder="Repeat password" required>
            </div>

            
            <div class="field">
                <label for="preferred_currency">Display Currency</label>
                <select id="preferred_currency" name="preferred_currency">
                    <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->code); ?>"
                        <?php echo e(old('preferred_currency', $c->is_default ? $c->code : '') === $c->code ? 'selected' : ''); ?>>
                        <?php echo e($c->symbol); ?> <?php echo e($c->name); ?> (<?php echo e($c->code); ?>)
                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($currencies->isEmpty()): ?>
                    <option value="USD" selected>$ US Dollar (USD)</option>
                    <?php endif; ?>
                </select>
                <div class="currency-note">Your earnings will be displayed in this currency. You can change it later in your profile.</div>
            </div>

            <button type="submit" class="btn-submit">Create Account</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="<?php echo e(route('login')); ?>">Sign In</a>
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/auth/register.blade.php ENDPATH**/ ?>