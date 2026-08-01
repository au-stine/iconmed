<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'IconMed Supplies') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include("partials.theme-script")
    @include("partials.theme-tokens")

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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
            background: transparent;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            border-bottom: 1px solid var(--surface0);
        }
        
        .sidebar-logo {
            width: 100%;
            height: auto;
            max-height: 70px;
            object-fit: contain;
            display: block;
        }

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
        .logout-btn:hover { background: var(--red-soft); }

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
        .page-content { padding: 28px; flex: 1; display: flex; flex-direction: column; gap: 24px; }

        /* ── PAGE HEADER ── */
        .orders-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        .orders-title h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 4px;
        }
        .orders-title p {
            font-size: 13px;
            color: var(--subtext);
        }

        /* ── SUCCESS TOAST/ALERT ── */
        .alert-success {
            background: var(--green-soft);
            border: 1px solid var(--green);
            color: var(--green);
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ── ORDERS TABLE / LIST ── */
        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .order-card {
            background: var(--mantle);
            border: 1px solid var(--surface0);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            transition: border-color 0.15s;
        }
        .order-card:hover {
            border-color: var(--surface1);
        }
        .order-card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--surface0);
            padding-bottom: 14px;
        }
        .order-id {
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
        }
        .order-date {
            font-size: 12px;
            color: var(--subtext);
        }
        .order-status {
            background: var(--yellow-soft);
            color: var(--yellow);
            border: 1px solid var(--yellow-soft);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
        }
        .order-status.delivered {
            background: var(--green-soft);
            color: var(--green);
            border-color: var(--green-soft);
        }
        .order-items-grid {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .order-item-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
        }
        .order-item-name {
            color: var(--text);
        }
        .order-item-qty {
            color: var(--subtext);
            margin-left: 8px;
        }
        .order-item-price {
            color: var(--subtext);
            font-weight: 600;
        }
        .order-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--surface0);
            padding-top: 14px;
            font-weight: 700;
        }
        .order-total-label {
            font-size: 13px;
            color: var(--text);
        }
        .order-total-amount {
            font-size: 15px;
            color: var(--green);
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: var(--mantle);
            border: 1px dashed var(--surface1);
            border-radius: 16px;
            color: var(--subtext);
            max-width: 600px;
            margin: 40px auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }
        .empty-icon {
            font-size: 48px;
            background: var(--mauve-soft);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--mauve);
            margin-bottom: 8px;
        }
        .empty-state h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
        }
        .empty-state p {
            font-size: 13px;
            max-width: 400px;
            line-height: 1.5;
        }
        .browse-btn {
            background: var(--mauve);
            color: var(--crust);
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: opacity 0.15s;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .browse-btn:hover {
            opacity: 0.9;
        }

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

            @if(auth()->user() && auth()->user()->role === 'admin')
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
                <div class="topbar-title">Procurement Order History</div>
            </div>
            <div class="topbar-right">
                @include("partials.theme-switch")
                <a href="{{ route('cart.index') }}" class="topbar-icon"><x-icon name="cart" /></a>
                <a href="{{ route('bot.index') }}" class="topbar-icon"><x-icon name="bot" /></a>
                <a href="{{ route('profile.edit') }}" class="topbar-icon"><x-icon name="user" /></a>
            </div>
        </div>

        <main class="page-content">

            @if(session('success'))
                <div class="alert-success">
                    <x-icon name="check-circle" size="16" /> {{ session('success') }}
                </div>
            @endif

            <div class="orders-header">
                <div class="orders-title">
                    <h1>Order History</h1>
                    <p>Monitor current order workflows, processing queues, and fulfillment timelines.</p>
                </div>
            </div>

            @if($orders->total() > 0)
                <div class="orders-list">
                    @foreach($orders as $order)
                        <div class="order-card">
                            <div class="order-card-meta">
                                <div>
                                    <a href="{{ route('orders.show', $order) }}" class="order-id" style="text-decoration:none;">
                                        {{ $order->order_number }}
                                    </a>
                                    <div class="order-date" style="margin-top: 4px;">
                                        Placed {{ $order->created_at->format('d M Y, H:i') }}
                                        @if(auth()->user()->isAdmin())
                                            &middot; {{ $order->user->name }}
                                        @endif
                                    </div>
                                </div>
                                <span class="order-status {{ $order->status === 'delivered' ? 'delivered' : '' }}">
                                    <x-icon name="dot" size="8" /> {{ ucfirst($order->status) }}
                                </span>
                            </div>

                            <div class="order-total-row">
                                <span class="order-total-label">
                                    {{ $order->items_count }} {{ Str::plural('line', $order->items_count) }}
                                    &middot; {{ $order->paymentMethodLabel() }}
                                </span>
                                <span class="order-total-amount">KES {{ number_format($order->total, 2) }}</span>
                            </div>

                            <div style="display:flex; gap:8px; margin-top:14px; flex-wrap:wrap; align-items:center;">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-surface">View order</a>

                                @if($order->isApproved())
                                    <a href="{{ route('orders.invoice', $order) }}" class="btn btn-surface">
                                        <x-icon name="document" size="13" /> Invoice
                                    </a>
                                    <a href="{{ route('orders.cash-sale', $order) }}" class="btn btn-surface">
                                        <x-icon name="cash" size="13" /> Cash sale
                                    </a>
                                    <a href="{{ route('orders.delivery-note', $order) }}" class="btn btn-surface">
                                        <x-icon name="truck" size="13" /> Delivery note
                                    </a>
                                @elseif($order->isCancelled())
                                    <span class="order-date">Cancelled — no documents issued.</span>
                                @else
                                    <span class="order-date">Documents unlock once approved.</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:24px;">{{ $orders->links() }}</div>
            @else
                <div class="empty-state">
                    <div class="empty-icon"><x-icon name="box" size="40" stroke="1.4" /></div>
                    <h3>No orders found</h3>
                    <p>There are no past or pending orders recorded on this account session profile yet.</p>
                    <a href="{{ route('products.index') }}" class="browse-btn">
                        Browse Supplies Catalog <x-icon name="arrow-right" size="15" />
                    </a>
                </div>
            @endif

        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>