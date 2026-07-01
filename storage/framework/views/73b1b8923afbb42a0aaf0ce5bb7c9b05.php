<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#07070f">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login — <?php echo e($siteName); ?></title>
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
        html, body { margin: 0; padding: 0; min-height: 100dvh; -webkit-font-smoothing: antialiased; }
        body {
            background: var(--bg);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
            color: var(--t1);
            display: flex; align-items: center; justify-content: center;
            padding: 24px 16px; min-height: 100dvh;
            background-image:
                radial-gradient(ellipse 80% 50% at 50% -10%, color-mix(in srgb, var(--red) 18%, transparent) 0%, transparent 65%),
                radial-gradient(ellipse 60% 40% at 80% 100%, color-mix(in srgb, var(--red) 8%, transparent) 0%, transparent 60%);
        }
        .auth-wrap { width: 100%; max-width: 390px; animation: fadeUp .32s ease; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }

        .brand { text-align: center; margin-bottom: 36px; }
        .brand-icon {
            width: 64px; height: 64px; border-radius: 18px; margin: 0 auto 14px;
            background: linear-gradient(135deg, var(--red), var(--red-2));
            display: flex; align-items: center; justify-content: center; font-size: 26px;
            box-shadow: 0 12px 36px var(--red-glow);
        }
        .brand-name { font-size: 26px; font-weight: 800; letter-spacing: -0.6px; }
        .brand-sub  { font-size: 13.5px; color: var(--t3); margin-top: 4px; }

        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 28px 26px 30px;
            box-shadow: 0 24px 64px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.03) inset;
        }
        .auth-title { font-size: 19px; font-weight: 800; letter-spacing: -0.4px; margin-bottom: 22px; }

        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 12px; font-weight: 700; color: var(--t3); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 8px; }
        .field input {
            width: 100%; padding: 13px 15px; border-radius: 12px;
            background: rgba(255,255,255,0.04); border: 1px solid var(--border);
            color: var(--t1); font-size: 15px; outline: none;
            appearance: none; -webkit-appearance: none;
            transition: border-color .18s, box-shadow .18s;
        }
        .field input::placeholder { color: var(--t3); }
        .field input:focus { border-color: color-mix(in srgb, var(--red) 50%, transparent); box-shadow: 0 0 0 3px color-mix(in srgb, var(--red) 10%, transparent); }

        .remember-row {
            display: flex; align-items: center;
            margin-bottom: 20px;
        }
        .remember-label { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--t2); cursor: pointer; }
        .remember-label input[type=checkbox] { accent-color: var(--red); width: 15px; height: 15px; }

        .btn-submit {
            width: 100%; padding: 14px; border-radius: 13px;
            background: linear-gradient(135deg, var(--red) 0%, var(--red-2) 100%);
            color: #fff; font-size: 15px; font-weight: 700; letter-spacing: -0.2px;
            border: none; cursor: pointer;
            box-shadow: 0 8px 24px var(--red-glow);
            transition: opacity .18s, transform .14s;
        }
        .btn-submit:hover  { opacity: .9; transform: translateY(-1px); }
        .btn-submit:active { opacity: 1; transform: scale(.98); }

        .flash-error {
            background: rgba(239,68,68,0.10); border: 1px solid rgba(239,68,68,0.22);
            color: #fca5a5; border-radius: 12px; padding: 11px 14px;
            font-size: 13px; margin-bottom: 18px;
        }

        @media (min-width: 480px) {
            .auth-card { padding: 34px 32px 36px; }
        }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="brand">
        <?php if($siteLogo): ?>
        <div style="width:64px;height:64px;border-radius:18px;margin:0 auto 14px;overflow:hidden;border:1px solid var(--border)">
            <img src="<?php echo e(asset('storage/'.$siteLogo)); ?>" style="width:100%;height:100%;object-fit:contain">
        </div>
        <?php else: ?>
        <div class="brand-icon">🔐</div>
        <?php endif; ?>
        <div class="brand-name"><?php echo e($siteName); ?></div>
        <div class="brand-sub">Admin Portal</div>
    </div>

    <div class="auth-card">
        <div class="auth-title">Admin Sign In</div>

        <?php if($errors->any()): ?>
        <div class="flash-error"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.login')); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
                       placeholder="admin@example.com" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="••••••••" required>
            </div>

            <div class="remember-row">
                <label class="remember-label">
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn-submit">Sign In</button>
        </form>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>