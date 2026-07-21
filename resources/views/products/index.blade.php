<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'IconMed Supplies') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        .catalog-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        .catalog-title h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 4px;
        }
        .catalog-title p {
            font-size: 13px;
            color: var(--subtext);
        }
        .add-product-btn {
            background: var(--mauve);
            color: var(--crust);
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: opacity 0.15s;
        }
        .add-product-btn:hover {
            opacity: 0.9;
        }

        /* ── FILTER BAR ── */
        .filter-wrapper {
            background: var(--mantle);
            border: 1px solid var(--surface0);
            border-radius: 12px;
            padding: 16px 20px;
        }
        .filter-form {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            align-items: center;
        }
        .search-group {
            position: relative;
            flex: 1;
            min-width: 250px;
        }
        .search-group input {
            width: 100%;
            background: var(--surface0);
            border: 1px solid var(--surface1);
            color: var(--text);
            padding: 10px 14px 10px 40px;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            transition: border-color 0.15s;
        }
        .search-group input:focus {
            border-color: var(--mauve);
        }
        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: var(--surface2);
        }
        .select-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .select-group label {
            font-size: 12px;
            font-weight: 600;
            color: var(--subtext);
        }
        .select-group select {
            background: var(--surface0);
            border: 1px solid var(--surface1);
            color: var(--text);
            padding: 10px 32px 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23CDD6F4' viewBox='0 0 16 16'><path fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/></svg>");
            background-repeat: no-repeat;
            background-position: calc(100% - 12px) center;
            transition: border-color 0.15s;
        }
        .select-group select:focus {
            border-color: var(--mauve);
        }

        /* ── PRODUCT GRID ── */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        /* ── PRODUCT CARD ── */
        .product-card {
            background: var(--mantle);
            border: 1px solid var(--surface0);
            border-radius: 14px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            transition: transform 0.15s, border-color 0.15s;
        }
        .product-card:hover {
            transform: translateY(-2px);
            border-color: var(--surface1);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .category-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(137, 180, 250, 0.1); /* transparent blue */
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
        }
        .price-badge {
            font-size: 14px;
            font-weight: 700;
            color: var(--green);
        }
        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .product-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            line-height: 1.3;
        }
        .product-desc {
            font-size: 12px;
            color: var(--subtext);
            line-height: 1.4;
        }
        .card-footer {
            border-top: 1px solid var(--surface0);
            padding-top: 14px;
            margin-top: auto;
        }
        .add-to-cart-form {
            width: 100%;
        }
        .add-to-cart-btn {
            width: 100%;
            background: var(--surface0);
            border: 1px solid var(--surface1);
            color: var(--text);
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.15s;
        }
        .add-to-cart-btn:hover {
            background: var(--mauve);
            border-color: var(--mauve);
            color: var(--crust);
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--mantle);
            border: 1px dashed var(--surface1);
            border-radius: 16px;
            color: var(--subtext);
        }
        .empty-icon {
            font-size: 40px;
            margin-bottom: 12px;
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
                <span class="nav-icon">⊞</span> Dashboard
            </a>
            <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span class="nav-icon">🩺</span> Products
            </a>
            <a href="{{ route('cart.index') }}" class="nav-item {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                <span class="nav-icon">🛒</span> Cart
            </a>
            <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                <span class="nav-icon">📦</span> Orders
            </a>

            <div class="nav-section-title">Tools</div>
            <a href="{{ route('bot.index') }}" class="nav-item {{ request()->routeIs('bot.*') ? 'active' : '' }}">
                <span class="nav-icon">🤖</span> MediBot AI
            </a>
            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <span class="nav-icon">👤</span> Profile
            </a>

            @if(auth()->user() && auth()->user()->role === 'admin')
            <div class="nav-section-title">Admin</div>
            <a href="{{ route('products.create') }}" class="nav-item {{ request()->routeIs('products.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> Add Product
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <span>🚪</span> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <div class="topbar-title">Medical Supplies Catalog</div>
            </div>
            <div class="topbar-right">
                <a href="{{ route('cart.index') }}" class="topbar-icon">🛒</a>
                <a href="{{ route('bot.index') }}" class="topbar-icon">🤖</a>
                <a href="{{ route('profile.edit') }}" class="topbar-icon">👤</a>
            </div>
        </div>

        <main class="page-content">
            
            <div class="catalog-header">
                <div class="catalog-title">
                    <h1>Browse Products</h1>
                    <p>Search, filter, and allocate verified enterprise clinical instrumentation.</p>
                </div>
                @if(auth()->user() && auth()->user()->role === 'admin')
                    <a href="{{ route('products.create') }}" class="add-product-btn">
                        <span>➕</span> Add New Product
                    </a>
                @endif
            </div>

            <div class="filter-wrapper">
                <form action="{{ route('products.index') }}" method="GET" class="filter-form">
                    <div class="search-group">
                        <span class="search-icon">🔍</span>
                        <input type="text" name="search" placeholder="Search supplies by code or title..." value="{{ request('search') }}">
                    </div>
                    <div class="select-group">
                        <label for="category-select">Classification filter:</label>
                        <select name="category" id="category-select" onchange="this.form.submit()">
                            <option value="">All Classifications</option>
                            <option value="Surgical Equipment" {{ request('category') === 'Surgical Equipment' ? 'selected' : '' }}>Surgical Equipment</option>
                            <option value="Laboratory" {{ request('category') === 'Laboratory' ? 'selected' : '' }}>Laboratory</option>
                            <option value="PPE" {{ request('category') === 'PPE' ? 'selected' : '' }}>PPE</option>
                            <option value="Diagnostics" {{ request('category') === 'Diagnostics' ? 'selected' : '' }}>Diagnostics</option>
                        </select>
                    </div>
                </form>
            </div>

            @if(isset($products) && $products->count() > 0)
                <div class="products-grid">
                    @foreach($products as $product)
                        <div class="product-card">
                            <div class="card-header">
                                <span class="category-badge">
                                    📦 {{ $product->category ?? 'General' }}
                                </span>
                                <span class="price-badge">
                                    KES {{ number_format($product->price ?? 0, 2) }}
                                </span>
                            </div>
                            <div class="card-body">
                                <h3 class="product-title">{{ $product->name }}</h3>
                                <p class="product-desc">{{ $product->description ?? 'No description provided for this item.' }}</p>
                            </div>
                            <div class="card-footer">
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                                    @csrf
                                    <button type="submit" class="add-to-cart-btn">
                                        <span>🛒</span> Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">📦</div>
                    <h3>No products found</h3>
                    <p>Try adjusting your search filters or check back later for updates.</p>
                </div>
            @endif

        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>