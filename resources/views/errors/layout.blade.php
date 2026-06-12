<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Error')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        :root { --bg: #0f172a; --card: #111827; --text: #e5e7eb; --muted: #94a3b8; --primary: #22c55e; --primary-700: #16a34a; }
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica Neue, Arial, "Apple Color Emoji", "Segoe UI Emoji";
            background: radial-gradient(1200px 800px at 80% -10%, rgba(34,197,94,.18), transparent 40%),
                        radial-gradient(1000px 700px at -10% 110%, rgba(59,130,246,.15), transparent 40%),
                        var(--bg);
            color: var(--text);
            display: grid;
            place-items: center;
        }
        .container { width: 100%; max-width: 880px; padding: 24px; }
        .card {
            background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));
            border: 1px solid rgba(148,163,184,0.15);
            border-radius: 16px;
            padding: 32px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.35);
        }
        .badge { display: inline-flex; gap: 10px; align-items: center; padding: 8px 14px; border-radius: 999px; background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.3); color: #bbf7d0; font-weight: 600; font-size: 12px; letter-spacing: .5px; text-transform: uppercase; }
        .code { font-size: 56px; font-weight: 800; letter-spacing: 2px; line-height: 1; margin: 16px 0 8px; background: linear-gradient(90deg, #22c55e, #60a5fa); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .heading { font-size: 24px; font-weight: 700; margin: 0 0 8px; }
        .desc { color: var(--muted); margin: 0 0 24px; line-height: 1.6; }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn { display: inline-flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 10px; border: 1px solid rgba(148,163,184,0.2); color: var(--text); text-decoration: none; font-weight: 600; transition: transform .06s ease, background .2s ease, border-color .2s ease; }
        .btn:hover { transform: translateY(-1px); border-color: rgba(148,163,184,0.35); }
        .btn-primary { background: var(--primary); color: #052e16; border-color: transparent; }
        .btn-primary:hover { background: var(--primary-700); color: #052e16; }
        .footer { margin-top: 24px; color: var(--muted); font-size: 12px; text-align: center; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; letter-spacing: .3px; }
        .logo { width: 28px; height: 28px; border-radius: 6px; background: linear-gradient(135deg, #22c55e, #60a5fa); box-shadow: 0 6px 14px rgba(34,197,94,0.35); }
        @media (max-width: 480px) { .code { font-size: 44px; } .heading { font-size: 20px; } }
    </style>
    @yield('head')
    @stack('head')
    @php($homeUrl = url('/'))
    @php($supportEmail = config('mail.from.address'))
    @php($appName = config('app.name', 'Application'))
    @php($errorCode = trim($__env->yieldContent('code')))
    @php($errorTitle = trim($__env->yieldContent('title')) ?: 'Error')
    @php($errorMessage = trim($__env->yieldContent('message')))
    @php($showContact = (bool) trim($__env->yieldContent('showContact')))
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="brand" style="margin-bottom:14px">
                <div class="logo"></div>
                <span>{{ $appName }}</span>
            </div>
            <div class="badge">
                <span>@yield('badge', 'Something went wrong')</span>
            </div>
            <div class="code">@yield('code', 'Error')</div>
            <h1 class="heading">@yield('title', 'Unexpected error')</h1>
            <p class="desc">@yield('message', 'Sorry, an unexpected error occurred. Please try again later.')</p>
            <div class="actions">
                <a href="{{ $homeUrl }}" class="btn btn-primary">⟵ {{ __('Go to Home') }}</a>
                <a href="javascript:location.reload()" class="btn">⟳ {{ __('Reload') }}</a>
                @if($showContact && $supportEmail)
                    <a href="mailto:{{ $supportEmail }}" class="btn">✉ {{ __('Contact Support') }}</a>
                @endif
            </div>
            <div class="footer">
                <span>© {{ date('Y') }} {{ $appName }} · {{ __('All rights reserved') }}</span>
            </div>
        </div>
    </div>
    @yield('scripts')
    @stack('scripts')
</body>
</html>


