<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#07070f">
    <title>Admin — <?php echo $__env->yieldContent('title', setting('site_name', 'BW Beers')); ?></title>
    <?php $siteName = setting('site_name', 'BW Beers'); $siteLogo = setting('site_logo'); $siteFavicon = setting('site_favicon'); ?>
    <?php if($siteFavicon): ?>
    <link rel="icon" href="<?php echo e(asset('storage/'.$siteFavicon)); ?>">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.6.0/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg:       #07070f;
            --sidebar:  #0c0c1a;
            --content:  #0a0a16;
            --card:     #0f0f20;
            --glass:    rgba(255,255,255,0.04);
            --border:   rgba(255,255,255,0.07);
            --border-md:rgba(255,255,255,0.13);
            --red:      <?php echo e($brandColor); ?>;
            --red-2:    <?php echo e($brandColor2); ?>;
            --red-glow: color-mix(in srgb, var(--red) 20%, transparent);
            --t1: #ffffff;
            --t2: rgba(255,255,255,0.6);
            --t3: rgba(255,255,255,0.3);
            --sidebar-w: 240px;
            --topbar-h: 58px;
            --green:  #22c55e;
            --gold:   #f59e0b;
        }
        *, *::before, *::after { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        html, body { margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
        body {
            background: var(--bg);
            color: var(--t1);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
            min-height: 100dvh;
        }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 99px; }

        /* ── SIDEBAR ─────────────────────────────── */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0; z-index: 300;
            width: var(--sidebar-w);
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            transition: transform .25s cubic-bezier(.4,0,.2,1);
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 18px 18px 16px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            flex-shrink: 0;
        }
        .brand-logo { display: flex; align-items: center; gap: 10px; }
        .brand-icon {
            width: 32px; height: 32px; border-radius: 9px;
            background: linear-gradient(135deg, var(--red), var(--red-2));
            display: flex; align-items: center; justify-content: center; font-size: 16px;
            box-shadow: 0 4px 12px var(--red-glow); flex-shrink: 0;
        }
        .brand-text { font-size: 15px; font-weight: 800; letter-spacing: -0.3px; }
        .brand-sub  { font-size: 10px; color: var(--t3); font-weight: 500; margin-top: 1px; }

        .nav-group {
            font-size: 9.5px; font-weight: 800; color: var(--t3); letter-spacing: 1.2px;
            text-transform: uppercase; padding: 16px 16px 6px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 14px; margin: 1px 8px; border-radius: 10px;
            color: var(--t2); text-decoration: none; font-size: 13.5px; font-weight: 600;
            transition: all .16s;
        }
        .nav-link:hover { background: var(--glass); color: var(--t1); }
        .nav-link.active { background: color-mix(in srgb, var(--red) 12%, transparent); color: var(--t1); border: 1px solid color-mix(in srgb, var(--red) 20%, transparent); }
        .nav-link.active .nav-icon-wrap { color: var(--red-2); }
        .nav-icon-wrap { width: 20px; text-align: center; flex-shrink: 0; }
        .nav-badge {
            margin-left: auto; background: var(--red);
            color: #fff; font-size: 10px; font-weight: 800;
            padding: 1px 7px; border-radius: 99px;
        }
        .sidebar-footer {
            border-top: 1px solid var(--border); padding: 14px 16px;
            flex-shrink: 0; margin-top: auto;
        }
        .logout-btn {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px; border-radius: 10px;
            background: rgba(239,68,68,0.08); border: 1px solid rgba(239,68,68,0.15);
            color: #f87171; font-size: 13px; font-weight: 700;
            cursor: pointer; transition: background .15s;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.14); }

        /* ── OVERLAY (mobile) ───────────────────── */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0; z-index: 290;
            background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);
        }

        /* ── TOPBAR ─────────────────────────────── */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0; z-index: 200;
            height: var(--topbar-h);
            background: rgba(7,7,15,0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 20px;
        }
        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .hamburger {
            display: none; background: none; border: none; cursor: pointer;
            color: var(--t2); padding: 4px;
        }
        .page-heading { font-size: 17px; font-weight: 800; letter-spacing: -0.3px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .admin-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, var(--red), var(--red-2));
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800; color: #fff;
        }
        .admin-name { font-size: 13px; color: var(--t2); font-weight: 600; }

        /* ── MAIN CONTENT ───────────────────────── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            padding-top: var(--topbar-h);
            min-height: 100dvh;
        }
        .main-inner { padding: 20px 24px 40px; max-width: 1280px; }

        /* ── FLASH ──────────────────────────────── */
        .flash {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; border-radius: 12px; margin-bottom: 16px;
            font-size: 13.5px; font-weight: 500;
        }
        .flash-success { background: rgba(34,197,94,0.10); border: 1px solid rgba(34,197,94,0.2); color: #86efac; }
        .flash-error   { background: rgba(239,68,68,0.10); border: 1px solid rgba(239,68,68,0.2); color: #fca5a5; }
        .flash-warning { background: rgba(245,158,11,0.10); border: 1px solid rgba(245,158,11,0.2); color: #fcd34d; }
        .flash-info    { background: rgba(99,102,241,0.10); border: 1px solid rgba(99,102,241,0.2); color: #a5b4fc; }

        /* ── ADMIN CARDS ────────────────────────── */
        .a-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px; overflow: hidden;
        }
        .a-card-head {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            font-size: 14px; font-weight: 700;
            display: flex; align-items: center; justify-content: space-between;
        }
        .a-stat {
            padding: 18px; background: var(--card);
            border: 1px solid var(--border); border-radius: 14px;
        }
        .a-stat-val  { font-size: 26px; font-weight: 800; letter-spacing: -0.6px; }
        .a-stat-lbl  { font-size: 12px; color: var(--t3); font-weight: 600; margin-top: 4px; letter-spacing: 0.2px; }
        .a-stat-icon {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 12px;
        }

        /* ── TABLES ─────────────────────────────── */
        .a-table { width: 100%; border-collapse: collapse; }
        .a-table th { padding: 10px 14px; font-size: 11px; font-weight: 800; color: var(--t3); text-transform: uppercase; letter-spacing: 0.8px; text-align: left; border-bottom: 1px solid var(--border); }
        .a-table td { padding: 12px 14px; font-size: 13.5px; border-bottom: 1px solid rgba(255,255,255,0.04); }
        .a-table tr:last-child td { border-bottom: none; }
        .a-table tr:hover td { background: rgba(255,255,255,0.02); }

        /* ── BADGES ─────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 99px;
            font-size: 11px; font-weight: 700; letter-spacing: 0.2px;
        }
        .badge-green  { background: rgba(34,197,94,0.12);  color: #4ade80;  border: 1px solid rgba(34,197,94,0.2); }
        .badge-red    { background: rgba(239,68,68,0.12);  color: #f87171;  border: 1px solid rgba(239,68,68,0.2); }
        .badge-gold   { background: rgba(245,158,11,0.12); color: #fbbf24;  border: 1px solid rgba(245,158,11,0.2); }
        .badge-blue   { background: rgba(99,102,241,0.12); color: #818cf8;  border: 1px solid rgba(99,102,241,0.2); }
        .badge-ghost  { background: var(--glass);          color: var(--t3); border: 1px solid var(--border); }

        /* ── BUTTONS ────────────────────────────── */
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 9px 18px; border-radius: 10px;
            background: linear-gradient(135deg, var(--red), var(--red-2));
            color: #fff; font-size: 13px; font-weight: 700; border: none;
            cursor: pointer; text-decoration: none; transition: opacity .15s;
            box-shadow: 0 4px 14px var(--red-glow);
        }
        .btn-primary:hover { opacity: .88; }
        .btn-success { background: linear-gradient(135deg,#16a34a,#22c55e); box-shadow:none; }
        .btn-sm { padding: 6px 12px; border-radius: 8px; font-size: 12px; }
        .btn-ghost   {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 8px 16px; border-radius: 10px;
            background: var(--glass); border: 1px solid var(--border-md);
            color: var(--t2); font-size: 13px; font-weight: 600; cursor: pointer;
            text-decoration: none; transition: all .15s;
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.08); color: var(--t1); }

        /* ── INPUTS ─────────────────────────────── */
        .a-input {
            padding: 9px 13px; border-radius: 10px;
            background: var(--glass); border: 1px solid var(--border);
            color: var(--t1); font-size: 13.5px; outline: none; appearance: none;
            transition: border-color .15s;
        }
        .a-input:focus { border-color: color-mix(in srgb, var(--red) 45%, transparent); }
        .a-input::placeholder { color: var(--t3); }
        select.a-input option { background: #0f0f20; }

        /* ── MOBILE ─────────────────────────────── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay { display: block; }
            .sidebar-overlay.show { display: block; }
            .topbar { left: 0; }
            .main-wrap { margin-left: 0; }
            .hamburger { display: flex; }
            .admin-name { display: none; }
            .main-inner { padding: 16px 14px 32px; }
        }
        @media (max-width: 480px) {
            .a-table { font-size: 12px; }
            .a-table th, .a-table td { padding: 10px 10px; }
        }
    </style>
</head>
<body>


<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()" style="display:none"></div>


<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">
            <?php if($siteLogo): ?>
            <img src="<?php echo e(asset('storage/'.$siteLogo)); ?>" style="height:30px;width:30px;border-radius:8px;object-fit:contain;flex-shrink:0">
            <?php else: ?>
            <div class="brand-icon">🍺</div>
            <?php endif; ?>
            <div>
                <div class="brand-text"><?php echo e($siteName); ?></div>
                <div class="brand-sub">Admin Panel</div>
            </div>
        </div>
        <button onclick="closeSidebar()" style="background:none;border:none;color:var(--t3);cursor:pointer;padding:4px;display:none" id="sidebarClose">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <nav style="flex:1;padding:8px 0">
        <div class="nav-group">Overview</div>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            </span>
            Dashboard
        </a>

        <div class="nav-group">Users & Plans</div>
        <a href="<?php echo e(route('admin.users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.users.index') || request()->routeIs('admin.users.show') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            </span>
            All Users
        </a>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.users.create') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            </span>
            Create User
        </a>
        <a href="<?php echo e(route('admin.packages.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.packages.*') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            </span>
            Packages
        </a>

        <div class="nav-group">Transactions</div>
        <a href="<?php echo e(route('admin.gate-authorizations.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.gate-authorizations.*') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
            </span>
            Gate Auth
            <?php $pendingGateAuths = \App\Models\GateAuthorization::where('status','pending')->count(); ?>
            <?php if($pendingGateAuths > 0): ?><span class="nav-badge"><?php echo e($pendingGateAuths); ?></span><?php endif; ?>
        </a>
        <a href="<?php echo e(route('admin.deposits.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.deposits.*') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </span>
            Deposits
            <?php $pd = \App\Models\Deposit::where('status','pending')->count() ?>
            <?php if($pd > 0): ?><span class="nav-badge"><?php echo e($pd); ?></span><?php endif; ?>
        </a>
        <a href="<?php echo e(route('admin.withdrawals.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.withdrawals.*') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
            </span>
            Withdrawals
            <?php $pw = \App\Models\Withdrawal::whereIn('status',['pending','gate_pending'])->count() ?>
            <?php if($pw > 0): ?><span class="nav-badge"><?php echo e($pw); ?></span><?php endif; ?>
        </a>

        <div class="nav-group">Config</div>
        <a href="<?php echo e(route('admin.crypto.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.crypto.*') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            </span>
            Crypto Wallets
        </a>
        <a href="<?php echo e(route('admin.currencies.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.currencies.*') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            </span>
            Currencies
        </a>
        <a href="<?php echo e(route('admin.gates.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.gates.*') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
            </span>
            Withdrawal Gates
        </a>
        <a href="<?php echo e(route('admin.settings.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
            </span>
            Settings
        </a>

        <div class="menu-group">Communication</div>
        <a href="<?php echo e(route('admin.emails.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.emails.*') ? 'active' : ''); ?>">
            <span class="nav-icon-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </span>
            Send Email
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="<?php echo e(route('admin.logout')); ?>" style="margin:0">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>


<header class="topbar">
    <div class="topbar-left">
        <button class="hamburger" id="hamburgerBtn" onclick="openSidebar()">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <h1 class="page-heading"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
    </div>
    <div class="topbar-right">
        <span class="admin-name"><?php echo e(auth('admin')->user()->name); ?></span>
        <div class="admin-avatar"><?php echo e(strtoupper(substr(auth('admin')->user()->name, 0, 1))); ?></div>
    </div>
</header>


<div class="main-wrap">
    <div class="main-inner">

        
        <?php $__currentLoopData = ['success','error','info','warning']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(session($t)): ?>
            <div class="flash flash-<?php echo e($t === 'error' ? 'error' : ($t === 'success' ? 'success' : ($t === 'warning' ? 'warning' : 'info'))); ?>">
                <span><?php echo e($t === 'success' ? '✓' : ($t === 'error' ? '✕' : ($t === 'warning' ? '⚠' : 'ℹ'))); ?></span>
                <span><?php echo e(session($t)); ?></span>
            </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if($errors->any()): ?>
        <div class="flash flash-error">
            <span>✕</span>
            <div><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<script>
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').style.display = 'block';
    document.getElementById('sidebarClose').style.display = 'flex';
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').style.display = 'none';
    document.getElementById('sidebarClose').style.display = 'none';
}
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\hp\Downloads\bwbeers\resources\views/layouts/admin.blade.php ENDPATH**/ ?>