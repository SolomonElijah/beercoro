<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#07070f">
    <title>Forgot Password — {{ $siteName }}</title>
    @if($siteFavicon)<link rel="icon" href="{{ asset('storage/'.$siteFavicon) }}">@endif
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg:#07070f; --bg-card:#0f0f1e; --border:rgba(255,255,255,0.08);
            --border-md:rgba(255,255,255,0.14); --red:{{ $brandColor }}; --red-2:{{ $brandColor2 }};
            --red-glow:color-mix(in srgb, var(--red) 25%, transparent); --t1:#fff; --t2:rgba(255,255,255,0.6); --t3:rgba(255,255,255,0.32);
        }
        *,*::before,*::after{box-sizing:border-box}
        html,body{margin:0;padding:0;-webkit-font-smoothing:antialiased}
        body{
            background:var(--bg);
            font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',system-ui,sans-serif;
            color:var(--t1);display:flex;align-items:center;justify-content:center;
            padding:24px 16px;min-height:100dvh;
            background-image:radial-gradient(ellipse 70% 45% at 50% -5%,color-mix(in srgb, var(--red) 16%, transparent) 0%,transparent 60%);
        }
        .wrap{width:100%;max-width:390px;animation:fadeUp .3s ease}
        @keyframes fadeUp{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}

        .brand{text-align:center;margin-bottom:32px}
        .brand-icon{
            width:60px;height:60px;border-radius:17px;margin:0 auto 13px;
            background:linear-gradient(135deg,var(--red),var(--red-2));
            display:flex;align-items:center;justify-content:center;font-size:28px;
            box-shadow:0 10px 30px var(--red-glow);
        }
        .brand-name{font-size:22px;font-weight:800;letter-spacing:-.5px}
        .brand-sub{font-size:13px;color:var(--t3);margin-top:4px}

        .card{
            background:var(--bg-card);border:1px solid var(--border);border-radius:22px;
            padding:28px 26px 30px;box-shadow:0 24px 64px rgba(0,0,0,.5);
        }
        .card-title{font-size:18px;font-weight:800;letter-spacing:-.4px;margin-bottom:8px}
        .card-desc{font-size:13.5px;color:var(--t3);line-height:1.55;margin-bottom:22px}

        .field{margin-bottom:18px}
        .field label{display:block;font-size:12px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:8px}
        .field input{
            width:100%;padding:13px 15px;border-radius:12px;
            background:rgba(255,255,255,.04);border:1px solid var(--border);
            color:var(--t1);font-size:15px;outline:none;appearance:none;
            transition:border-color .18s,box-shadow .18s;
        }
        .field input::placeholder{color:var(--t3)}
        .field input:focus{border-color:color-mix(in srgb, var(--red) 50%, transparent);box-shadow:0 0 0 3px color-mix(in srgb, var(--red) 10%, transparent)}

        .btn{
            width:100%;padding:14px;border-radius:13px;
            background:linear-gradient(135deg,var(--red),var(--red-2));
            color:#fff;font-size:15px;font-weight:700;letter-spacing:-.2px;
            border:none;cursor:pointer;box-shadow:0 8px 24px var(--red-glow);
            transition:opacity .18s,transform .14s;
        }
        .btn:hover{opacity:.9;transform:translateY(-1px)}
        .btn:active{opacity:1;transform:scale(.98)}

        .back-link{
            display:flex;align-items:center;justify-content:center;gap:6px;
            margin-top:18px;font-size:13.5px;color:var(--t3);text-decoration:none;
            transition:color .15s;
        }
        .back-link:hover{color:var(--t2)}

        .flash-success{
            background:rgba(34,197,94,.10);border:1px solid rgba(34,197,94,.22);
            color:#86efac;border-radius:12px;padding:12px 14px;font-size:13px;margin-bottom:18px;
            display:flex;align-items:center;gap:9px;
        }
        .flash-error{
            background:rgba(239,68,68,.10);border:1px solid rgba(239,68,68,.22);
            color:#fca5a5;border-radius:12px;padding:12px 14px;font-size:13px;margin-bottom:18px;
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">
        @if($siteLogo)
        <div style="width:60px;height:60px;border-radius:17px;margin:0 auto 13px;overflow:hidden;border:1px solid var(--border)">
            <img src="{{ asset('storage/'.$siteLogo) }}" style="width:100%;height:100%;object-fit:contain">
        </div>
        @else
        <div class="brand-icon">🍺</div>
        @endif
        <div class="brand-name">{{ $siteName }}</div>
        <div class="brand-sub">Password Recovery</div>
    </div>

    <div class="card">
        <div class="card-title">Forgot your password?</div>
        <div class="card-desc">Enter your email address and we'll send you a link to reset your password.</div>

        @if(session('success'))
        <div class="flash-success">
            <span style="font-size:16px">✓</span>
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="flash-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="you@example.com" required autofocus>
            </div>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Sign In
        </a>
    </div>
</div>

@include('partials.language-switcher')
</body>
</html>
