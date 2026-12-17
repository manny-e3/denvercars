{{--
    Shared layout for error pages (404, 419, 500 ...).
    Kept self-contained on purpose: no database, settings or main layout,
    so it still renders when the error comes from one of those.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('code') · @yield('title') | DenverLimo Car Services LLC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root { --gold: #c5a059; --gold-light: #d9b870; --black: #131313; --panel: #1b1b1b; --text: #e2e2e2; --muted: #a39e94; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body {
            min-height: 100vh; display: flex; flex-direction: column;
            background: radial-gradient(ellipse at top, #1f1b14 0%, var(--black) 60%);
            color: var(--text); font-family: Montserrat, system-ui, sans-serif; -webkit-font-smoothing: antialiased;
        }
        header { padding: 28px 24px; text-align: center; border-bottom: 1px solid rgba(197,160,89,.18); }
        .logo { display: inline-flex; flex-direction: column; align-items: center; text-decoration: none; line-height: 1; }
        .logo-main { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.15rem; color: var(--gold); letter-spacing: .14em; text-transform: uppercase; }
        .logo-rule { width: 130px; height: 1px; background: var(--gold); margin: 4px 0; }
        .logo-sub { font-size: .55rem; color: #f5f0e6; letter-spacing: .18em; font-weight: 600; text-transform: uppercase; }

        main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 48px 24px; }
        .card { max-width: 560px; width: 100%; text-align: center; }
        .code {
            font-family: 'Playfair Display', serif; font-weight: 700; line-height: 1;
            font-size: clamp(5.5rem, 18vw, 9rem); letter-spacing: .04em;
            background: linear-gradient(180deg, var(--gold-light), #8f6f33); -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .divider { width: 48px; height: 3px; background: var(--gold); margin: 22px auto; border-radius: 2px; }
        h1 { font-family: 'Playfair Display', serif; font-size: clamp(1.5rem, 4vw, 2rem); font-weight: 600; color: #fff; margin-bottom: 14px; }
        p { color: var(--muted); font-size: .98rem; line-height: 1.7; }
        .actions { margin-top: 34px; display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-width: 170px;
            padding: 14px 26px; border-radius: 3px; font: 700 .78rem Montserrat, sans-serif; letter-spacing: .1em;
            text-transform: uppercase; text-decoration: none; cursor: pointer; transition: opacity .2s, background .2s, color .2s;
        }
        .btn-gold { background: linear-gradient(to right, var(--gold), var(--gold-light)); color: #1a1406; border: none; }
        .btn-gold:hover { opacity: .9; }
        .btn-outline { background: transparent; color: var(--gold); border: 1px solid rgba(197,160,89,.6); }
        .btn-outline:hover { background: rgba(197,160,89,.1); }
        .help { margin-top: 34px; font-size: .85rem; }
        .help a { color: var(--gold); text-decoration: none; font-weight: 600; }
        .help a:hover { text-decoration: underline; }
        footer { padding: 22px; text-align: center; font-size: .75rem; color: #6f6a61; border-top: 1px solid rgba(255,255,255,.05); }
    </style>
</head>
<body>
    <header>
        <a href="{{ url('/') }}" class="logo" aria-label="DenverLimo Car Services LLC home">
            <img src="{{ asset('assets/img/denverlimo-logo.jpg') }}?v=2" alt="DenverLimo Car Services LLC" style="height:88px;width:auto;object-fit:contain;display:block;mix-blend-mode:lighten;">
        </a>
    </header>

    <main>
        <div class="card">
            <div class="code">@yield('code')</div>
            <div class="divider"></div>
            <h1>@yield('title')</h1>
            <p>@yield('message')</p>

            <div class="actions">
                @hasSection('actions')
                    @yield('actions')
                @else
                    <a href="{{ url('/') }}" class="btn btn-gold">Back to Home</a>
                    <a href="{{ url('/book') }}" class="btn btn-outline">Book a Trip</a>
                @endif
            </div>

            <p class="help">Need help? <a href="{{ url('/contact') }}">Contact us</a></p>
        </div>
    </main>

    <footer>&copy; {{ date('Y') }} DenverLimo Car Services LLC</footer>
</body>
</html>
