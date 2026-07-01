<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>@yield('subject', 'Notification') — {{ setting('site_name','BW Beers') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f0f0f5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;-webkit-font-smoothing:antialiased">

<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f0f0f5;padding:32px 16px">
<tr><td align="center">
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:580px">

  {{-- ── HEADER ── --}}
  <tr>
    <td style="background:linear-gradient(135deg,#c8102e 0%,#a00020 60%,#ff3a58 100%);border-radius:14px 14px 0 0;padding:32px 36px;text-align:center">
      @php $siteName = setting('site_name','BW Beers'); $siteLogo = setting('site_logo'); @endphp

      @if($siteLogo)
      <img src="{{ asset('storage/'.$siteLogo) }}" alt="{{ $siteName }}"
           style="height:52px;max-width:200px;object-fit:contain;display:block;margin:0 auto 14px;border-radius:8px">
      @else
      <div style="font-size:38px;margin-bottom:10px">🍺</div>
      @endif

      <div style="color:#fff;font-size:22px;font-weight:800;letter-spacing:-0.4px;margin:0">{{ $siteName }}</div>
      <div style="color:rgba(255,255,255,0.65);font-size:12.5px;margin-top:4px;letter-spacing:0.5px;text-transform:uppercase">Investment Platform</div>
    </td>
  </tr>

  {{-- ── BODY ── --}}
  <tr>
    <td style="background:#ffffff;padding:36px 40px 32px">
      @yield('body')
    </td>
  </tr>

  {{-- ── FOOTER ── --}}
  <tr>
    <td style="background:#f8f8fb;border-radius:0 0 14px 14px;border-top:1px solid #e8e8f0;padding:20px 36px;text-align:center">
      <p style="margin:0 0 6px;font-size:12px;color:#999">
        © {{ date('Y') }} {{ $siteName }}. All rights reserved.
      </p>
      <p style="margin:0;font-size:11.5px;color:#bbb">
        This is an automated message — please do not reply directly to this email.
      </p>
    </td>
  </tr>

</table>
</td></tr>
</table>

</body>
</html>
