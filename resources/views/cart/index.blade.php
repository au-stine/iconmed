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
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        .cart-title h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 4px;
        }
        .cart-title p {
            font-size: 13px;
            color: var(--subtext);
        }

        /* ── CART GRID ── */
        .cart-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .cart-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── CART ITEMS CONTAINER ── */
        .cart-items-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .cart-item-card {
            background: var(--mantle);
            border: 1px solid var(--surface0);
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            transition: border-color 0.15s;
        }
        .cart-item-card:hover {
            border-color: var(--surface1);
        }

        .item-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }
        .item-badge {
            display: inline-flex;
            font-size: 10px;
            font-weight: 700;
            color: var(--blue);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .item-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
        }
        .item-price {
            font-size: 12px;
            color: var(--subtext);
        }

        /* ── QUANTITY CONTROL ── */
        .quantity-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .qty-input {
            width: 60px;
            background: var(--surface0);
            border: 1px solid var(--surface1);
            color: var(--text);
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            outline: none;
        }
        .qty-input:focus {
            border-color: var(--mauve);
        }
        .update-qty-btn {
            background: var(--surface0);
            border: 1px solid var(--surface1);
            color: var(--subtext);
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }
        .update-qty-btn:hover {
            background: var(--surface1);
            color: var(--text);
        }

        /* ── ACTIONS & CALCULATIONS ── */
        .item-total-section {
            display: flex;
            align-items: center;
            gap: 24px;
        }
        .item-total-price {
            font-size: 14px;
            font-weight: 700;
            color: var(--green);
            min-width: 110px;
            text-align: right;
        }
        .remove-item-btn {
            background: transparent;
            border: none;
            color: var(--red);
            font-size: 18px;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            transition: background 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .remove-item-btn:hover {
            background: rgba(243, 139, 168, 0.1);
        }

        /* ── CART SUMMARY ── */
        .cart-summary-card {
            background: var(--mantle);
            border: 1px solid var(--surface0);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: sticky;
            top: 84px;
        }
        .summary-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            border-bottom: 1px solid var(--surface0);
            padding-bottom: 12px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: var(--subtext);
        }
        .summary-row.total {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            border-top: 1px solid var(--surface0);
            padding-top: 16px;
            margin-top: 4px;
        }
        .summary-row.total span:last-child {
            color: var(--green);
        }
        .checkout-btn {
            background: var(--mauve);
            color: var(--crust);
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: opacity 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        .checkout-btn:hover {
            opacity: 0.9;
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
            background: rgba(137, 180, 250, 0.1);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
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

    <!-- SIDEBAR -->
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

    <!-- MAIN -->
    <div class="main-content">
        <!-- TOPBAR -->
        <div class="topbar">
            <div class="topbar-left">
                <div class="topbar-title">Active Procurement Cart</div>
            </div>
            <div class="topbar-right">
                <a href="{{ route('cart.index') }}" class="topbar-icon"><x-icon name="cart" /></a>
                <a href="{{ route('bot.index') }}" class="topbar-icon"><x-icon name="bot" /></a>
                <a href="{{ route('profile.edit') }}" class="topbar-icon"><x-icon name="user" /></a>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <main class="page-content">

            <!-- PAGE HEADER -->
            <div class="cart-header">
                <div class="cart-title">
                    <h1>Active Procurement Cart</h1>
                    <p>Review allocated items, modify volumes, or route to checkout pipelines.</p>
                </div>
            </div>

            <!-- CART INTERFACE CHECK -->
            @if(isset($cartItems) && count($cartItems) > 0)
                <div class="cart-grid">
                    <!-- ITEMS LIST -->
                    <div class="cart-items-list">
                        @php $subtotal = 0; @endphp
                        @foreach($cartItems as $itemId => $item)
                            @php 
                                $itemPrice = $item['price'] ?? 0;
                                $itemQuantity = $item['quantity'] ?? 1;
                                $itemTotal = $itemPrice * $itemQuantity;
                                $subtotal += $itemTotal;
                            @endphp
                            <div class="cart-item-card">
                                <div class="item-info">
                                    <span class="item-badge"><x-icon name="box" size="11" /> {{ $item['category'] ?? 'General' }}</span>
                                    <h3 class="item-name">{{ $item['name'] }}</h3>
                                    <span class="item-price">KES {{ number_format($itemPrice, 2) }} each</span>
                                </div>

                                <!-- Quantity Form Update -->
                                <form action="{{ route('cart.update', $itemId) }}" method="POST" class="quantity-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" class="qty-input" value="{{ $itemQuantity }}" min="1" max="100">
                                    <button type="submit" class="update-qty-btn">Update</button>
                                </form>

                                <div class="item-total-section">
                                    <div class="item-total-price">
                                        KES {{ number_format($itemTotal, 2) }}
                                    </div>
                                    
                                    <!-- Delete Item Button -->
                                    <form action="{{ route('cart.remove', $itemId) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="remove-item-btn" title="Remove item">
                                            <x-icon name="trash" size="15" />
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- SIDEBAR SUMMARY CARD -->
                    <div class="cart-summary-card">
                        <h3 class="summary-title">Procurement Summary</h3>
                        
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>KES {{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Local Delivery</span>
                            <span>KES 0.00</span>
                        </div>
                        
                        <div class="summary-row total">
                            <span>Total Cost</span>
                            <span>KES {{ number_format($subtotal, 2) }}</span>
                        </div>

                        <form action="{{ route('orders.store') }}" method="POST">
                            @csrf
                            <button type="submit" class="checkout-btn">
                                Proceed to Checkout <x-icon name="arrow-right" size="15" />
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <!-- EMPTY STATE -->
                <div class="empty-state">
                    <div class="empty-icon"><x-icon name="cart" size="40" stroke="1.4" /></div>
                    <h3>Your procurement cart is empty</h3>
                    <p>There are currently no clinical instruments or consumable batches allocated to this account profile session.</p>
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