<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#07070f">
    <title><?php echo $__env->yieldContent('title', setting('site_name', 'BW Beers')); ?></title>
    <?php $siteName = setting('site_name', 'BW Beers'); $siteLogo = setting('site_logo'); $siteFavicon = setting('site_favicon'); ?>
    <?php if($siteFavicon): ?><link rel="icon" href="<?php echo e(asset('storage/'.$siteFavicon)); ?>"><?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        :root {
            --bg:        #07070f;
            --bg-card:   #0f0f1e;
            --bg-raised: #151528;
            --glass:     rgba(255,255,255,0.04);
            --glass-md:  rgba(255,255,255,0.07);
            --border:    rgba(255,255,255,0.07);
            --border-md: rgba(255,255,255,0.14);
            --red:       <?php echo e($brandColor); ?>;
            --red-2:     <?php echo e($brandColor2); ?>;
            --red-glow:  color-mix(in srgb, var(--red) 25%, transparent);
            --t1: #ffffff;
            --t2: rgba(255,255,255,0.6);
            --t3: rgba(255,255,255,0.32);
            --green:  #22c55e;
            --gold:   #f59e0b;
            --blue:   #6366f1;

            /* desktop sidebar width */
            --dsw: 220px;
        }
        *, *::before, *::after { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        html { scroll-behavior: smooth; }
        body {
            background: var(--bg);
            color: var(--t1);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, 'Helvetica Neue', sans-serif;
            min-height: 100dvh;
            -webkit-font-smoothing: antialiased;
        }
        ::-webkit-scrollbar { width: 0; height: 0; }

        /* ── HEADER (mobile only) ───────────────────────── */
        .app-header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 200;
            height: 58px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 18px;
            background: rgba(7,7,15,0.88);
            backdrop-filter: blur(24px) saturate(1.8);
            -webkit-backdrop-filter: blur(24px) saturate(1.8);
            border-bottom: 1px solid var(--border);
        }
        .logo-wrap { display: flex; align-items: center; gap: 9px; text-decoration: none; }
        .logo-icon {
            width: 30px; height: 30px; border-radius: 8px;
            background: linear-gradient(135deg, var(--red), var(--red-2));
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
            box-shadow: 0 4px 12px var(--red-glow);
        }
        .logo-text { font-size: 16px; font-weight: 700; letter-spacing: -0.4px; color: var(--t1); }
        .header-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, var(--red), var(--red-2));
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: #fff;
            border: 1.5px solid var(--border-md);
            text-decoration: none; flex-shrink: 0;
        }

        /* ── NOTICE STRIP (mobile) ──────────────────────── */
        .notice-strip {
            position: fixed; top: 58px; left: 0; right: 0; z-index: 190;
            background: linear-gradient(90deg, color-mix(in srgb, var(--red) 12%, transparent), color-mix(in srgb, var(--red) 6%, transparent), color-mix(in srgb, var(--red) 12%, transparent));
            border-bottom: 1px solid color-mix(in srgb, var(--red) 18%, transparent);
            padding: 5px 18px;
            font-size: 11.5px; font-weight: 500; color: var(--t2);
            text-align: center; letter-spacing: 0.1px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        /* ── PAGE CONTENT (mobile) ──────────────────────── */
        .page-wrap {
            padding-top: 88px;
            padding-bottom: calc(80px + env(safe-area-inset-bottom, 0px));
            min-height: 100dvh;
        }
        .page-inner {
            max-width: 520px;
            margin: 0 auto;
            padding: 16px 16px 0;
            animation: fadeUp .28s ease;
        }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(10px); }
            to   { opacity:1; transform:translateY(0); }
        }

        /* ── FLASH ALERTS ───────────────────────────────── */
        .flash-wrap { padding: 0 16px; max-width: 520px; margin: 0 auto 0; }
        .flash {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 11px 14px; border-radius: 12px; margin-bottom: 8px;
            font-size: 13px; font-weight: 500;
        }
        .flash-success { background: rgba(34,197,94,0.10); border: 1px solid rgba(34,197,94,0.22); color: #86efac; }
        .flash-error   { background: rgba(239,68,68,0.10); border: 1px solid rgba(239,68,68,0.22); color: #fca5a5; }
        .flash-warning { background: rgba(245,158,11,0.10); border: 1px solid rgba(245,158,11,0.22); color: #fcd34d; }
        .flash-info    { background: rgba(99,102,241,0.10); border: 1px solid rgba(99,102,241,0.22); color: #a5b4fc; }

        /* ── BOTTOM NAV (mobile only) ───────────────────── */
        .bottom-nav {
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 200;
            background: rgba(10,10,20,0.94);
            backdrop-filter: blur(24px) saturate(1.8);
            -webkit-backdrop-filter: blur(24px) saturate(1.8);
            border-top: 1px solid var(--border);
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
        .bottom-nav-inner {
            display: flex; justify-content: space-around; align-items: center;
            height: 58px; padding: 0 4px;
        }
        .nav-btn {
            display: flex; flex-direction: column; align-items: center; gap: 3px;
            padding: 6px 10px; border-radius: 12px;
            color: var(--t3); text-decoration: none;
            transition: color .18s, background .18s;
            min-width: 52px; position: relative;
            -webkit-tap-highlight-color: transparent;
        }
        .nav-btn:hover  { color: var(--t2); }
        .nav-btn.active { color: var(--red); }
        .nav-btn.active::before {
            content: '';
            position: absolute; top: -1px; left: 50%; transform: translateX(-50%);
            width: 20px; height: 2px;
            background: linear-gradient(90deg, var(--red), var(--red-2));
            border-radius: 0 0 4px 4px;
        }
        .nav-icon { display: flex; }
        .nav-lbl { font-size: 10px; font-weight: 600; letter-spacing: 0.2px; }

        /* ── DESKTOP SIDEBAR ────────────────────────────── */
        /* Mobile: rendered but slid off-screen left */
        .desk-sidebar {
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; bottom: 0; z-index: 400;
            width: 280px;
            background: #0c0c1a;
            border-right: 1px solid var(--border);
            overflow-y: auto;
            transform: translateX(-100%);
            transition: transform .28s cubic-bezier(.4,0,.2,1);
            will-change: transform;
        }
        .desk-sidebar.mob-open { transform: translateX(0); }

        /* Backdrop for mobile sidebar */
        .mob-backdrop {
            display: none; position: fixed; inset: 0; z-index: 390;
            background: rgba(0,0,0,0.65);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
        }
        .mob-backdrop.show { display: block; }

        /* Hamburger button in mobile header */
        .mob-ham {
            background: none; border: none; cursor: pointer; color: var(--t2);
            padding: 6px; border-radius: 8px; display: flex; align-items: center;
            transition: color .15s; flex-shrink: 0;
        }
        .mob-ham:hover { color: var(--t1); }

        /* Desktop topbar hidden on mobile */
        .desk-topbar { display: none; }

        /* ── CARDS ──────────────────────────────────────── */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }
        .card-glass {
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 16px;
            backdrop-filter: blur(12px);
        }
        .card-raised {
            background: var(--bg-raised);
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        /* ── BUTTONS ────────────────────────────────────── */
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 13px 24px; border-radius: 13px;
            background: linear-gradient(135deg, var(--red) 0%, var(--red-2) 100%);
            color: #fff; font-size: 15px; font-weight: 700;
            border: none; cursor: pointer; text-decoration: none;
            transition: opacity .18s, transform .14s;
            box-shadow: 0 6px 20px var(--red-glow);
            letter-spacing: -0.2px;
        }
        .btn-primary:hover  { opacity: .9; transform: translateY(-1px); }
        .btn-primary:active { opacity: 1; transform: scale(.97); }
        .btn-primary.w-full { width: 100%; }

        .btn-outline {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px 22px; border-radius: 13px;
            background: var(--glass); border: 1px solid var(--border-md);
            color: var(--t2); font-size: 14px; font-weight: 600;
            cursor: pointer; text-decoration: none;
            transition: background .18s, color .18s, border-color .18s;
        }
        .btn-outline:hover { background: var(--glass-md); color: var(--t1); border-color: var(--border-md); }
        .btn-outline.w-full { width: 100%; }

        .btn-sm {
            padding: 8px 16px; border-radius: 10px;
            font-size: 13px; font-weight: 600;
        }

        /* ── INPUTS ─────────────────────────────────────── */
        .input {
            width: 100%; padding: 13px 15px; border-radius: 12px;
            background: var(--glass); border: 1px solid var(--border);
            color: var(--t1); font-size: 15px;
            outline: none; appearance: none; -webkit-appearance: none;
            transition: border-color .18s, box-shadow .18s;
        }
        .input::placeholder { color: var(--t3); }
        .input:focus {
            border-color: color-mix(in srgb, var(--red) 50%, transparent);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--red) 10%, transparent);
        }
        select.input option { background: #0f0f1e; color: #fff; }
        .file-input {
            width: 100%; padding: 12px 15px; border-radius: 12px;
            background: var(--glass); border: 1px solid var(--border); border-style: dashed;
            color: var(--t2); font-size: 13px; cursor: pointer;
        }
        .file-input:focus { border-color: color-mix(in srgb, var(--red) 50%, transparent); outline: none; }

        /* ── FORM LABELS ────────────────────────────────── */
        .label { display: block; font-size: 12.5px; font-weight: 600; color: var(--t3); margin-bottom: 7px; letter-spacing: 0.3px; text-transform: uppercase; }
        .hint  { font-size: 11.5px; color: var(--t3); margin-top: 6px; line-height: 1.4; }

        /* ── BADGES ─────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 3px;
            padding: 3px 9px; border-radius: 99px;
            font-size: 11px; font-weight: 700; letter-spacing: 0.2px;
        }
        .badge-green  { background: rgba(34,197,94,0.13);  color: #4ade80;  border: 1px solid rgba(34,197,94,0.22); }
        .badge-red    { background: rgba(239,68,68,0.13);  color: #f87171;  border: 1px solid rgba(239,68,68,0.22); }
        .badge-gold   { background: rgba(245,158,11,0.13); color: #fbbf24;  border: 1px solid rgba(245,158,11,0.22); }
        .badge-blue   { background: rgba(99,102,241,0.13); color: #818cf8;  border: 1px solid rgba(99,102,241,0.22); }
        .badge-ghost  { background: var(--glass);          color: var(--t3); border: 1px solid var(--border); }

        /* ── PROGRESS ───────────────────────────────────── */
        .progress-track { height: 4px; background: rgba(255,255,255,0.07); border-radius: 99px; overflow: hidden; }
        .progress-fill  { height: 100%; border-radius: 99px; transition: width .6s ease;
            background: linear-gradient(90deg, var(--red), var(--red-2)); }
        .progress-fill-green { background: linear-gradient(90deg, #16a34a, #22c55e); }

        /* ── DIVIDER ────────────────────────────────────── */
        .divider { height: 1px; background: var(--border); margin: 20px 0; }

        /* ── SECTION TITLE ──────────────────────────────── */
        .section-title {
            font-size: 11px; font-weight: 700; color: var(--t3);
            text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 12px;
        }

        /* ── BACK LINK ──────────────────────────────────── */
        .back-link {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 13px; font-weight: 600; color: var(--t3);
            text-decoration: none; margin-bottom: 18px;
            transition: color .15s;
        }
        .back-link:hover { color: var(--t2); }

        /* ── PAGE TITLE ─────────────────────────────────── */
        .page-title { font-size: 22px; font-weight: 800; letter-spacing: -0.5px; color: var(--t1); }
        .page-sub   { font-size: 13px; color: var(--t3); margin-top: 3px; }

        /* ── STAT TILE ──────────────────────────────────── */
        .stat-tile { padding: 14px 16px; }
        .stat-val { font-size: 20px; font-weight: 800; letter-spacing: -0.5px; }
        .stat-lbl { font-size: 11px; color: var(--t3); margin-top: 3px; font-weight: 500; }

        /* ── WALLET CARD ────────────────────────────────── */
        .wallet-card {
            background: linear-gradient(140deg, #1d0010 0%, #3b0020 40%, var(--red) 80%, var(--red-2) 100%);
            border-radius: 20px; padding: 24px; position: relative; overflow: hidden;
            box-shadow: 0 16px 48px color-mix(in srgb, var(--red) 28%, transparent), 0 0 0 1px rgba(255,255,255,0.06) inset;
        }
        .wallet-card::before {
            content:''; position:absolute; top:-60px; right:-40px;
            width:220px; height:220px; border-radius:50%;
            background: rgba(255,255,255,0.04);
        }
        .wallet-card::after {
            content:''; position:absolute; bottom:-80px; left:-50px;
            width:260px; height:260px; border-radius:50%;
            background: rgba(255,255,255,0.03);
        }

        /* ── ACTION TILE ────────────────────────────────── */
        .action-tile {
            display: flex; flex-direction: column; align-items: center; gap: 9px;
            padding: 16px 10px; border-radius: 15px;
            background: var(--bg-card); border: 1px solid var(--border);
            text-decoration: none; transition: all .2s; cursor: pointer;
        }
        .action-tile:hover { background: var(--bg-raised); border-color: var(--border-md); transform: translateY(-2px); }
        .action-tile:active { transform: scale(.96); }
        .action-icon {
            width: 46px; height: 46px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center; font-size: 21px;
        }

        /* ── EMPTY STATE ────────────────────────────────── */
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-icon { font-size: 44px; margin-bottom: 14px; }
        .empty-title { font-size: 16px; font-weight: 700; color: var(--t1); margin-bottom: 6px; }
        .empty-sub   { font-size: 13px; color: var(--t3); margin-bottom: 20px; line-height: 1.5; }

        /* ── LIST ITEM ──────────────────────────────────── */
        .list-item {
            display: flex; align-items: center; gap: 13px;
            padding: 13px 0; border-bottom: 1px solid var(--border);
        }
        .list-item:last-child { border-bottom: none; }
        .list-icon {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        /* ── RADIO OPTION ───────────────────────────────── */
        .radio-option {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 14px 16px; border-radius: 13px;
            background: var(--glass); border: 1.5px solid var(--border);
            cursor: pointer; transition: all .18s;
        }
        .radio-option:hover { border-color: var(--border-md); background: var(--glass-md); }
        .radio-option input[type=radio] { margin-top: 2px; accent-color: var(--red); flex-shrink: 0; }
        .radio-option.selected { border-color: color-mix(in srgb, var(--red) 45%, transparent); background: color-mix(in srgb, var(--red) 6%, transparent); }

        /* ── INFO BOX ───────────────────────────────────── */
        .info-box {
            padding: 13px 15px; border-radius: 12px; font-size: 13px; line-height: 1.5;
            display: flex; gap: 10px; align-items: flex-start;
        }
        .info-box-warning { background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.18); color: #fcd34d; }
        .info-box-info    { background: rgba(99,102,241,0.08); border: 1px solid rgba(99,102,241,0.18); color: #a5b4fc; }
        .info-box-danger  { background: rgba(239,68,68,0.08);  border: 1px solid rgba(239,68,68,0.18);  color: #fca5a5; }

        /* ── SIDEBAR COMPONENT STYLES (all screen sizes) ── */
        .ds-brand {
            padding: 22px 18px 18px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; gap: 10px;
            flex-shrink: 0;
        }
        .ds-brand-icon {
            width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
            background: linear-gradient(135deg, var(--red), var(--red-2));
            display: flex; align-items: center; justify-content: center; font-size: 17px;
            box-shadow: 0 4px 14px var(--red-glow);
        }
        .ds-brand-name { font-size: 15px; font-weight: 800; letter-spacing: -0.4px; }
        .ds-brand-sub  { font-size: 10px; color: var(--t3); font-weight: 500; margin-top: 1px; }

        .ds-notice {
            margin: 10px 12px 0;
            padding: 8px 12px; border-radius: 10px;
            background: linear-gradient(90deg, color-mix(in srgb, var(--red) 10%, transparent), color-mix(in srgb, var(--red) 5%, transparent));
            border: 1px solid color-mix(in srgb, var(--red) 15%, transparent);
            font-size: 11px; color: var(--t2); line-height: 1.4;
            flex-shrink: 0;
        }

        .ds-nav { flex: 1; padding: 10px 8px; }
        .ds-nav-group {
            font-size: 9px; font-weight: 800; color: var(--t3); letter-spacing: 1.4px;
            text-transform: uppercase; padding: 14px 10px 5px;
        }
        .ds-nav-link {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 12px; margin: 2px 0; border-radius: 11px;
            color: var(--t2); text-decoration: none; font-size: 13.5px; font-weight: 600;
            transition: all .16s;
        }
        .ds-nav-link:hover  { background: var(--glass-md); color: var(--t1); }
        .ds-nav-link.active {
            background: color-mix(in srgb, var(--red) 12%, transparent);
            color: var(--t1);
            border: 1px solid color-mix(in srgb, var(--red) 20%, transparent);
        }
        .ds-nav-link.active svg { color: var(--red-2); }
        .ds-nav-icon { width: 18px; flex-shrink: 0; display: flex; align-items: center; }

        .ds-user {
            border-top: 1px solid var(--border);
            padding: 14px 16px;
            flex-shrink: 0;
        }
        .ds-user-row {
            display: flex; align-items: center; gap: 10px; margin-bottom: 10px;
        }
        .ds-avatar {
            width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
            background: linear-gradient(135deg, var(--red), var(--red-2));
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800; color: #fff;
        }
        .ds-user-name  { font-size: 13px; font-weight: 700; color: var(--t1); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .ds-user-email { font-size: 11px; color: var(--t3); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .ds-logout {
            width: 100%; padding: 9px; border-radius: 9px; cursor: pointer;
            background: rgba(239,68,68,0.07); border: 1px solid rgba(239,68,68,0.15);
            color: #f87171; font-size: 12.5px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 6px;
            transition: background .15s;
        }
        .ds-logout:hover { background: rgba(239,68,68,0.14); }

        /* ── DESKTOP TOPBAR component styles ── */
        .dt-page-title { font-size: 17px; font-weight: 800; letter-spacing: -0.4px; color: var(--t1); }
        .dt-right { display: flex; align-items: center; gap: 14px; }
        .dt-balance {
            display: flex; align-items: center; gap: 8px;
            padding: 6px 14px; border-radius: 99px;
            background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.2);
        }
        .dt-balance-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: #22c55e; box-shadow: 0 0 6px #22c55e;
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot { 0%,100% { opacity:1; } 50% { opacity:.4; } }
        .dt-balance-val { font-size: 13px; font-weight: 800; color: #4ade80; }
        .dt-balance-lbl { font-size: 11px; color: var(--t3); }

        /* ════════════════════════════════════════════════════
           DESKTOP LAYOUT  ≥ 1024px
           Only layout/positioning overrides live here.
        ═══════════════════════════════════════════════════ */
        @media (min-width: 1024px) {

            /* Hide mobile chrome */
            .app-header    { display: none !important; }
            .notice-strip  { display: none !important; }
            .bottom-nav    { display: none !important; }

            /* Sidebar: always open, no overlay */
            .desk-sidebar    { transform: translateX(0) !important; width: var(--dsw); z-index: 300; }
            .mob-backdrop    { display: none !important; }
            .mob-ham         { display: none !important; }
            #mobSidebarClose { display: none !important; }

            /* Desktop topbar */
            .desk-topbar {
                display: flex;
                position: fixed; top: 0; left: var(--dsw); right: 0; z-index: 200;
                height: 58px;
                align-items: center; justify-content: space-between;
                padding: 0 28px;
                background: rgba(7,7,15,0.85);
                backdrop-filter: blur(20px) saturate(1.6);
                border-bottom: 1px solid var(--border);
            }

            /* ── Desktop content area ── */
            .page-wrap {
                margin-left: var(--dsw);
                padding-top: 58px;           /* topbar height */
                padding-bottom: 40px;        /* no bottom nav on desktop */
                min-height: 100dvh;
            }
            .page-inner {
                max-width: 860px;
                margin: 0 auto;
                padding: 28px 32px 0;
            }

            /* Flash wrap on desktop */
            .flash-wrap {
                max-width: 860px;
                margin: 0 auto;
                padding: 12px 32px 0;
            }
        }

        /* ── Wide desktop (1440px+) ── */
        @media (min-width: 1440px) {
            :root { --dsw: 240px; }
            .page-inner { max-width: 1040px; padding: 32px 40px 0; }
            .flash-wrap  { max-width: 1040px; padding: 14px 40px 0; }
        }
    </style>
</head>
<body>


<aside class="desk-sidebar" id="mobSidebar">
    
    <div class="ds-brand">
        <?php if($siteLogo): ?>
        <img src="<?php echo e(asset('storage/'.$siteLogo)); ?>" style="height:34px;width:34px;border-radius:10px;object-fit:contain;flex-shrink:0">
        <?php else: ?>
        <div class="ds-brand-icon">🍺</div>
        <?php endif; ?>
        <div style="flex:1;min-width:0">
            <div class="ds-brand-name"><?php echo e($siteName); ?></div>
            <div class="ds-brand-sub">Investment Platform</div>
        </div>
        
        <button onclick="closeMobSidebar()" id="mobSidebarClose"
                style="background:none;border:none;cursor:pointer;color:var(--t3);padding:4px;flex-shrink:0;line-height:1"
                aria-label="Close menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
    </div>

    
    <?php $noticeText = setting('notice_text'); ?>
    <?php if($noticeText): ?>
    <div class="ds-notice"><?php echo e($noticeText); ?></div>
    <?php endif; ?>

    
    <nav class="ds-nav">
        <div class="ds-nav-group">Main</div>

        <a href="<?php echo e(route('dashboard')); ?>" class="ds-nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
            <span class="ds-nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
            </span>
            Dashboard
        </a>

        <a href="<?php echo e(route('products.index')); ?>" class="ds-nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>">
            <span class="ds-nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </span>
            Investment Plans
        </a>

        <a href="<?php echo e(route('team.index')); ?>" class="ds-nav-link <?php echo e(request()->routeIs('team.*') ? 'active' : ''); ?>">
            <span class="ds-nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
            </span>
            My Team
        </a>

        <div class="ds-nav-group">Finance</div>

        <a href="<?php echo e(route('deposits.index')); ?>" class="ds-nav-link <?php echo e(request()->routeIs('deposits.*') ? 'active' : ''); ?>">
            <span class="ds-nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2"/>
                    <line x1="1" y1="10" x2="23" y2="10"/>
                </svg>
            </span>
            Deposits
        </a>

        <a href="<?php echo e(route('withdrawals.index')); ?>" class="ds-nav-link <?php echo e(request()->routeIs('withdrawals.*') ? 'active' : ''); ?>">
            <span class="ds-nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12l7 7 7-7"/>
                </svg>
            </span>
            Withdrawals
        </a>

        <div class="ds-nav-group">Account</div>

        <a href="<?php echo e(route('profile.index')); ?>" class="ds-nav-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
            <span class="ds-nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </span>
            Profile
        </a>
    </nav>

    
    <div class="ds-user">
        <div class="ds-user-row">
            <div class="ds-avatar"><?php echo e(strtoupper(substr(auth()->user()->name ?? 'U', 0, 1))); ?></div>
            <div style="min-width:0;flex:1">
                <div class="ds-user-name"><?php echo e(auth()->user()->name ?? ''); ?></div>
                <div class="ds-user-email"><?php echo e(auth()->user()->email ?? ''); ?></div>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin:0">
            <?php echo csrf_field(); ?>
            <button type="submit" class="ds-logout">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>


<div class="desk-topbar">
    <div class="dt-page-title"><?php echo $__env->yieldContent('title', $siteName); ?></div>
    <div class="dt-right">
        <div class="dt-balance">
            <span class="dt-balance-dot"></span>
            <div>
                <div class="dt-balance-val"><?php echo e(convertCurrency(auth()->user()->income_wallet ?? 0)); ?></div>
                <div class="dt-balance-lbl">Balance</div>
            </div>
        </div>
        <a href="<?php echo e(route('deposits.create')); ?>" class="btn-primary btn-sm">+ Deposit</a>
    </div>
</div>


<div class="mob-backdrop" id="mobBackdrop" onclick="closeMobSidebar()"></div>


<header class="app-header">
    <div style="display:flex;align-items:center;gap:6px">
        <button class="mob-ham" onclick="openMobSidebar()" aria-label="Open menu">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6"  x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>
        <a class="logo-wrap" href="<?php echo e(route('dashboard')); ?>">
            <?php if($siteLogo): ?>
            <img src="<?php echo e(asset('storage/'.$siteLogo)); ?>" style="height:28px;width:28px;border-radius:7px;object-fit:contain">
            <?php else: ?>
            <div class="logo-icon">🍺</div>
            <?php endif; ?>
            <span class="logo-text"><?php echo e($siteName); ?></span>
        </a>
    </div>
    <div style="display:flex;align-items:center;gap:10px">
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin:0">
            <?php echo csrf_field(); ?>
            <button type="submit" style="background:var(--glass);border:1px solid var(--border);color:var(--t3);font-size:12px;font-weight:600;padding:5px 13px;border-radius:8px;cursor:pointer;letter-spacing:0.2px">
                Sign Out
            </button>
        </form>
        <div class="header-avatar"><?php echo e(strtoupper(substr(auth()->user()->name ?? 'U', 0, 1))); ?></div>
    </div>
</header>


<div class="notice-strip">
    <?php echo e(setting('notice_text', '🍺 Welcome to BW Beers Investment Platform!')); ?>

</div>


<?php $hasFlash = session('success') || session('error') || session('info') || session('warning') || $errors->any(); ?>
<?php if($hasFlash): ?>
<div class="flash-wrap" style="padding-top:10px">
    <?php $__currentLoopData = ['success','error','info','warning']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(session($t)): ?>
        <div class="flash flash-<?php echo e($t === 'error' ? 'error' : ($t === 'success' ? 'success' : ($t === 'warning' ? 'warning' : 'info'))); ?>">
            <span style="flex-shrink:0;font-size:15px"><?php echo e($t === 'success' ? '✓' : ($t === 'error' ? '✕' : ($t === 'warning' ? '⚠' : 'ℹ') )); ?></span>
            <span><?php echo e(session($t)); ?></span>
        </div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($errors->any()): ?>
    <div class="flash flash-error">
        <span style="flex-shrink:0;font-size:15px">✕</span>
        <div><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>


<main class="page-wrap">
    <div class="page-inner">
        <?php echo $__env->yieldContent('content'); ?>
        <div style="height:8px"></div>
    </div>
</main>


<nav class="bottom-nav">
    <div class="bottom-nav-inner">

        <a href="<?php echo e(route('dashboard')); ?>" class="nav-btn <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
            <span class="nav-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
            </span>
            <span class="nav-lbl">Home</span>
        </a>

        <a href="<?php echo e(route('products.index')); ?>" class="nav-btn <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>">
            <span class="nav-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </span>
            <span class="nav-lbl">Plans</span>
        </a>

        <a href="<?php echo e(route('team.index')); ?>" class="nav-btn <?php echo e(request()->routeIs('team.*') ? 'active' : ''); ?>">
            <span class="nav-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
            </span>
            <span class="nav-lbl">Team</span>
        </a>

        <a href="<?php echo e(route('deposits.index')); ?>" class="nav-btn <?php echo e(request()->routeIs('deposits.*') ? 'active' : ''); ?>">
            <span class="nav-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2"/>
                    <line x1="1" y1="10" x2="23" y2="10"/>
                </svg>
            </span>
            <span class="nav-lbl">Deposit</span>
        </a>

        <a href="<?php echo e(route('withdrawals.index')); ?>" class="nav-btn <?php echo e(request()->routeIs('withdrawals.*') ? 'active' : ''); ?>">
            <span class="nav-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </span>
            <span class="nav-lbl">Mine</span>
        </a>

    </div>
</nav>

<script>
function openMobSidebar() {
    document.getElementById('mobSidebar').classList.add('mob-open');
    document.getElementById('mobBackdrop').classList.add('show');
    document.body.style.overflow = 'hidden';
}
function closeMobSidebar() {
    document.getElementById('mobSidebar').classList.remove('mob-open');
    document.getElementById('mobBackdrop').classList.remove('show');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeMobSidebar();
});
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/layouts/app.blade.php ENDPATH**/ ?>