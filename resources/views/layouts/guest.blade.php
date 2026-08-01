<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.theme-script')

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IconMed Supplies') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @include('partials.theme-tokens')
    @include('partials.theme-forms')

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            min-height: 100%;
            font-family: var(--font);
            background: var(--base);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        .auth-shell {
            min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 32px 20px;
            position: relative;
        }

        .auth-switch { position: absolute; top: 20px; right: 24px; color: var(--subtext); }

        .auth-brand { margin-bottom: 24px; display: block; }
        .auth-brand .app-logo { height: 76px; width: auto; display: block; }

        .auth-card {
            width: 100%; max-width: 420px;
            background: var(--mantle);
            border: 1px solid var(--surface0);
            border-radius: 14px;
            padding: 32px;
        }

        .auth-title { font-size: 18px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
        .auth-subtitle { font-size: 13px; color: var(--subtext); line-height: 1.6; margin-bottom: 24px; }

        .auth-field { margin-bottom: 16px; }
        .auth-actions {
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; margin-top: 24px; flex-wrap: wrap;
        }

        .auth-footnote {
            margin-top: 20px; text-align: center;
            font-size: 12px; color: var(--subtext);
        }

        @media (max-width: 480px) {
            .auth-card { padding: 24px 20px; }
            .auth-actions { flex-direction: column-reverse; align-items: stretch; }
            .auth-actions .btn { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="auth-switch">
            @include('partials.theme-switch')
        </div>

        <a href="/" class="auth-brand">
            <x-application-logo />
        </a>

        <div class="auth-card">
            {{ $slot }}
        </div>

        <div class="auth-footnote">
            &copy; {{ date('Y') }} {{ config('app.name', 'IconMed Supplies') }}
        </div>
    </div>
</body>
</html>
