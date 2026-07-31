<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'IconMed Supplies') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Loaded before the block below so the Catppuccin rules win over Tailwind preflight. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --base:     #1E1E2E;
            --mantle:   #181825;
            --crust:    #11111B;
            --surface0: #313244;
            --surface1: #45475A;
            --surface2: #585B70;
            --text:     #CDD6F4;
            --subtext:  #A6ADC8;
            --mauve:    #CBA6F7;
            --blue:     #89B4FA;
            --green:    #A6E3A1;
            --red:      #F38BA8;
            --yellow:   #F9E2AF;
            --peach:    #FAB387;
            --teal:     #94E2D5;
            --font: 'Inter', system-ui, sans-serif;
        }

        html, body { height: 100%; font-family: var(--font); background: var(--base); color: var(--text); -webkit-font-smoothing: antialiased; }

        /* ── LAYOUT ── */
        .app-layout { display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px; flex-shrink: 0;
            background: var(--crust);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; bottom: 0;
            z-index: 50; border-right: 1px solid var(--surface0);
        }

        .sidebar-brand {
            padding: 0;
            border-bottom: 1px solid var(--surface0);
            display: flex;
            justify-content: center;
            align-items: center;
            background: transparent;
            overflow: hidden;
        }
        
        .sidebar-logo {
            width: 100%;
            height: auto;
            max-height: 80px;
            object-fit: contain;
            display: block;
        }

        .sidebar-brand-name {
            font-size: 16px; font-weight: 800; color: var(--text);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-brand-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--mauve); display: flex;
            align-items: center; justify-content: center;
            font-size: 16px; font-weight: 900; color: var(--crust);
        }
        .sidebar-brand-sub { font-size: 11px; color: var(--subtext); margin-top: 4px; margin-left: 42px; }

        .sidebar-user {
            padding: 14px 20px;
            border-bottom: 1px solid var(--surface0);
            display: flex; align-items: center; gap: 10px;
        }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--mauve), var(--blue));
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: var(--crust);
            flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 600; color: var(--text); }
        .user-role { font-size: 11px; color: var(--subtext); margin-top: 2px; }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section-title {
            font-size: 10px; font-weight: 700; color: var(--surface2);
            letter-spacing: 1.2px; text-transform: uppercase;
            padding: 0 8px; margin-bottom: 8px; margin-top: 16px;
        }
        .nav-section-title:first-child { margin-top: 0; }

        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            text-decoration: none; color: var(--subtext);
            font-size: 13px; font-weight: 500;
            transition: background .15s, color .15s;
            margin-bottom: 2px;
        }
        .nav-item:hover { background: var(--surface0); color: var(--text); }
        .nav-item.active { background: var(--surface0); color: var(--mauve); font-weight: 600; }
        .nav-item.active .nav-icon { color: var(--mauve); }
        .nav-icon { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }

        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid var(--surface0);
        }
        .logout-btn {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            color: var(--red); font-size: 13px; font-weight: 500;
            text-decoration: none; width: 100%;
            background: transparent; border: none; cursor: pointer;
            transition: background .15s;
        }
        .logout-btn:hover { background: rgba(243,139,168,.1); }

        /* ── MAIN CONTENT ── */
        .main-content { margin-left: 240px; flex: 1; min-height: 100vh; display: flex; flex-direction: column; }

        /* ── TOP BAR ── */
        .topbar {
            background: var(--mantle);
            border-bottom: 1px solid var(--surface0);
            padding: 0 28px; height: 60px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 40;
        }
        .topbar-left { display: flex; align-items: center; gap: 16px; }
        .topbar-title { font-size: 16px; font-weight: 700; color: var(--text); }
        .topbar-search {
            display: flex; align-items: center; gap: 8px;
            background: var(--surface0); border-radius: 8px;
            padding: 7px 14px; width: 240px;
        }
        .topbar-search input {
            border: none; background: transparent; outline: none;
            font-size: 13px; color: var(--text); width: 100%;
        }
        .topbar-search input::placeholder { color: var(--surface2); }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-icon {
            width: 36px; height: 36px; border-radius: 8px;
            background: var(--surface0);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 16px; color: var(--subtext);
            text-decoration: none; transition: background .15s;
        }
        .topbar-icon:hover { background: var(--surface1); color: var(--text); }

        /* ── PAGE CONTENT ── */
        .page-content { padding: 28px; flex: 1; }

        /* ── CARDS ── */
        .card {
            background: var(--mantle);
            border: 1px solid var(--surface0);
            border-radius: 12px; padding: 20px;
        }
        .card-title { font-size: 13px; font-weight: 600; color: var(--subtext); margin-bottom: 4px; }
        .card-value { font-size: 28px; font-weight: 800; color: var(--text); }

        /* ── BADGES ── */
        .badge {
            display: inline-flex; align-items: center;
            padding: 3px 10px; border-radius: 100px;
            font-size: 11px; font-weight: 600;
        }
        .badge-mauve { background: rgba(203,166,247,.15); color: var(--mauve); }
        .badge-green { background: rgba(166,227,161,.15); color: var(--green); }
        .badge-red   { background: rgba(243,139,168,.15); color: var(--red); }
        .badge-blue  { background: rgba(137,180,250,.15); color: var(--blue); }
        .badge-yellow { background: rgba(249,226,175,.15); color: var(--yellow); }
        .badge-peach { background: rgba(250,179,135,.15); color: var(--peach); }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 18px; border-radius: 8px;
            font-size: 13px; font-weight: 600; border: none;
            cursor: pointer; text-decoration: none; transition: opacity .15s;
        }
        .btn:hover { opacity: .85; }
        .btn-mauve { background: var(--mauve); color: var(--crust); }
        .btn-surface { background: var(--surface0); color: var(--text); }
        .btn-red { background: rgba(243,139,168,.2); color: var(--red); }
        .btn-green { background: rgba(166,227,161,.2); color: var(--green); }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { font-size: 11px; font-weight: 700; color: var(--subtext); letter-spacing: .8px; text-transform: uppercase; padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--surface0); }
        td { padding: 14px 16px; font-size: 13px; color: var(--text); border-bottom: 1px solid var(--surface0); }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--surface0); }

        /* ── FORMS ── */
        .form-label { font-size: 12px; font-weight: 600; color: var(--subtext); margin-bottom: 6px; display: block; letter-spacing: .4px; }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 10px 14px;
            background: var(--surface0); border: 1px solid var(--surface1);
            border-radius: 8px; color: var(--text); font-size: 13px;
            outline: none; transition: border-color .15s;
            font-family: var(--font);
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: var(--mauve); }
        .form-input::placeholder, .form-textarea::placeholder { color: var(--surface2); }
        .form-error { font-size: 12px; color: var(--red); margin-top: 4px; }

        /* ── ALERTS ── */
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .alert-success { background: rgba(166,227,161,.1); border: 1px solid rgba(166,227,161,.3); color: var(--green); }
        .alert-error { background: rgba(243,139,168,.1); border: 1px solid rgba(243,139,168,.3); color: var(--red); }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--mantle); }
        ::-webkit-scrollbar-thumb { background: var(--surface1); border-radius: 3px; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="app-layout">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <img class="sidebar-logo" src="/images/logo.png" alt="IconMed Supplies Logo">
        </div>

        <div class="sidebar-user">
            <div class="user-avatar">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name ?? 'User' }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role ?? 'user') }}</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-title">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="dashboard" /></span> Dashboard
            </a>
            <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="stethoscope" /></span> Products
            </a>
            <a href="{{ route('cart.index') }}" class="nav-item {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="cart" /></span> Cart
            </a>
            <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="box" /></span> Orders
            </a>

            <div class="nav-section-title">Tools</div>
            <a href="{{ route('bot.index') }}" class="nav-item {{ request()->routeIs('bot.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="bot" /></span> MediBot AI
            </a>
            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="user" /></span> Profile
            </a>

            @if(auth()->user()->role === 'admin')
            <div class="nav-section-title">Admin</div>
            <a href="{{ route('products.create') }}" class="nav-item {{ request()->routeIs('products.create') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="plus" /></span> Add Product
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <x-icon name="logout" /> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                @isset($header)
                    <div class="topbar-title">{{ $header }}</div>
                @endisset
            </div>
            <div class="topbar-right">
                <a href="{{ route('cart.index') }}" class="topbar-icon"><x-icon name="cart" /></a>
                <a href="{{ route('bot.index') }}" class="topbar-icon"><x-icon name="bot" /></a>
                <a href="{{ route('profile.edit') }}" class="topbar-icon"><x-icon name="user" /></a>
            </div>
        </div>

        <main class="page-content">
            {{-- Fall back to section content if $slot is not defined --}}
            @yield('content')
            {{ $slot ?? '' }}
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>