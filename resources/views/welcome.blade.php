<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IconMed Supplies — Medical Supplies Kenya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @include('partials.theme-script')

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        /*
            Marketing palette, kept separate from the app's Catppuccin tokens.

            The old --navy served two incompatible roles: body text, and the
            background of the inverted trust/CTA bands. A single value cannot
            flip correctly for both, so it is split into --mkt-fg (text) and
            --mkt-band-bg (bands). The bands and footer stay dark in BOTH
            modes by design — they are contrast sections, not surfaces — which
            is why their white overlay rgba()s need no dark variant.
        */
        :root {
            --mkt-bg:             #FFFFFF;
            --mkt-surface:        #FFFFFF;
            --mkt-surface-alt:    #F8FAFC;
            --mkt-input:          #F1F5F9;
            --mkt-border:         #E2E8F0;
            --mkt-border-soft:    #F1F5F9;

            --mkt-fg:             #0A1628;
            --mkt-fg-body:        #334155;
            --mkt-fg-muted:       #64748B;

            --mkt-teal:           #00A67E;
            --mkt-teal-light:     #00C896;

            --mkt-solid-bg:       #0A1628;
            --mkt-solid-bg-hover: #0F2040;
            --mkt-solid-fg:       #FFFFFF;

            --mkt-band-bg:        #0A1628;
            --mkt-footer-bg:      #060E1C;

            --mkt-success-bg:     #F0FDF4;
            --mkt-success-border: #BBF7D0;
            --mkt-success-fg:     #16A34A;

            --mkt-hero-grad:      linear-gradient(135deg, #E8F5F0 0%, #F0F9FF 100%);
            --mkt-why-grad:       linear-gradient(135deg, #F0FDF4, #E0F2FE);

            --mkt-shadow-sm:      0 8px 24px rgba(0, 0, 0, .1);
            --mkt-shadow-card:    0 8px 24px rgba(0, 0, 0, .08);
            --mkt-shadow-hero:    0 24px 64px rgba(10, 22, 40, .12);
            --mkt-shadow-teal:    0 4px 16px rgba(0, 166, 126, .3);

            --font: 'Inter', system-ui, sans-serif;
        }

        html.dark {
            --mkt-bg:             #11111B;
            --mkt-surface:        #181825;
            --mkt-surface-alt:    #1E1E2E;
            --mkt-input:          #313244;
            --mkt-border:         #313244;
            --mkt-border-soft:    #262638;

            --mkt-fg:             #CDD6F4;
            --mkt-fg-body:        #BAC2DE;
            --mkt-fg-muted:       #9399B2;

            --mkt-teal:           #2BC9A8;
            --mkt-teal-light:     #4FE0C0;

            /* Navy-on-dark would vanish, so solid buttons become a neutral
               raised surface rather than inverting to near-white. */
            --mkt-solid-bg:       #313244;
            --mkt-solid-bg-hover: #45475A;
            --mkt-solid-fg:       #EFF1F5;

            --mkt-band-bg:        #0C0C14;
            --mkt-footer-bg:      #08080F;

            --mkt-success-bg:     rgba(166, 227, 161, .12);
            --mkt-success-border: rgba(166, 227, 161, .3);
            --mkt-success-fg:     #A6E3A1;

            --mkt-hero-grad:      linear-gradient(135deg, #1B2430 0%, #17202E 100%);
            --mkt-why-grad:       linear-gradient(135deg, #182420, #16202C);

            --mkt-shadow-sm:      0 8px 24px rgba(0, 0, 0, .45);
            --mkt-shadow-card:    0 8px 24px rgba(0, 0, 0, .4);
            --mkt-shadow-hero:    0 24px 64px rgba(0, 0, 0, .5);
            --mkt-shadow-teal:    0 4px 16px rgba(43, 201, 168, .25);
        }

        html { scroll-behavior: smooth; }
        body { font-family: var(--font); color: var(--mkt-fg); background: var(--mkt-bg); -webkit-font-smoothing: antialiased; }

        /* ── NAVBAR ── */
        .navbar {
            position: sticky; top: 0; z-index: 100;
            background: var(--mkt-surface);
            border-bottom: 1px solid var(--mkt-border);
            padding: 0 32px;
        }
        .nav-inner {
            max-width: 1200px; margin: 0 auto;
            display: flex; align-items: center; gap: 24px; height: 68px;
        }
        .nav-logo {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; flex-shrink: 0;
        }
        .nav-logo-icon {
            width: 36px; height: 36px;
            background: var(--mkt-teal); border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 18px; font-weight: 900;
        }
        .nav-logo-text { font-size: 16px; font-weight: 800; color: var(--mkt-fg); }
        .nav-logo-text span { color: var(--mkt-teal); }

        .nav-search {
            flex: 1; max-width: 420px;
            display: flex; align-items: center;
            background: var(--mkt-input); border-radius: 8px;
            padding: 0 16px; gap: 10px; height: 40px;
        }
        .nav-search input {
            border: none; background: transparent; outline: none;
            font-size: 14px; color: var(--mkt-fg-body); width: 100%;
        }
        .nav-search input::placeholder { color: var(--mkt-fg-muted); }
        .search-btn {
            background: var(--mkt-solid-bg); color: var(--mkt-solid-fg);
            border: none; border-radius: 6px;
            padding: 8px 18px; font-size: 14px; font-weight: 600;
            cursor: pointer; flex-shrink: 0;
        }

        .nav-links { display: flex; gap: 4px; margin-left: 8px; }
        .nav-links a {
            text-decoration: none; color: var(--mkt-fg-body);
            font-size: 14px; font-weight: 500;
            padding: 8px 12px; border-radius: 6px;
            transition: background .15s;
        }
        .nav-links a:hover { background: var(--mkt-input); }

        .nav-actions { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .btn-ghost {
            text-decoration: none; color: var(--mkt-fg);
            font-size: 14px; font-weight: 600;
            padding: 9px 20px; border-radius: 8px;
            border: 1.5px solid var(--mkt-border);
            transition: border-color .15s;
        }
        .btn-ghost:hover { border-color: var(--mkt-teal); color: var(--mkt-teal); }
        .btn-primary {
            text-decoration: none; background: var(--mkt-solid-bg); color: var(--mkt-solid-fg);
            font-size: 14px; font-weight: 600;
            padding: 9px 20px; border-radius: 8px;
            transition: background .15s;
        }
        .btn-primary:hover { background: var(--mkt-solid-bg-hover); }
        .btn-teal {
            text-decoration: none; background: var(--mkt-teal); color: white;
            font-size: 14px; font-weight: 700;
            padding: 9px 20px; border-radius: 8px;
            transition: background .15s;
        }
        .btn-teal:hover { background: var(--mkt-teal-light); }

        /* ── SUB NAV ── */
        .subnav {
            background: var(--mkt-surface);
            border-bottom: 1px solid var(--mkt-border);
            padding: 0 32px;
        }
        .subnav-inner {
            max-width: 1200px; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
            height: 44px;
        }
        .subnav-left { display: flex; align-items: center; gap: 24px; }
        .subnav-left a {
            text-decoration: none; color: var(--mkt-fg-body);
            font-size: 13px; font-weight: 500;
            transition: color .15s;
        }
        .subnav-left a:hover { color: var(--mkt-teal); }
        .all-categories {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; font-weight: 600; color: var(--mkt-fg);
            cursor: pointer;
        }

        /* ── HERO ── */
        .hero {
            background: var(--mkt-bg);
            padding: 64px 32px;
        }
        .hero-inner {
            max-width: 1200px; margin: 0 auto;
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 64px; align-items: center;
        }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--mkt-success-bg); border: 1px solid var(--mkt-success-border);
            color: var(--mkt-success-fg); font-size: 12px; font-weight: 600;
            padding: 6px 14px; border-radius: 100px;
            margin-bottom: 24px;
        }

        .hero-heading {
            font-size: clamp(36px, 4.5vw, 56px);
            font-weight: 900; line-height: 1.08;
            letter-spacing: -1.5px;
            color: var(--mkt-fg);
            margin-bottom: 20px;
        }
        .hero-heading .accent { color: var(--mkt-teal); }

        .hero-subtext {
            font-size: 16px; color: var(--mkt-fg-muted);
            line-height: 1.7; margin-bottom: 36px;
            max-width: 480px;
        }
        .hero-subtext strong { color: var(--mkt-fg); font-weight: 600; }

        .hero-actions { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; margin-bottom: 48px; }
        .btn-hero-primary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--mkt-teal); color: white;
            font-size: 15px; font-weight: 700;
            padding: 14px 28px; border-radius: 10px;
            text-decoration: none;
            transition: background .2s, transform .15s;
            box-shadow: var(--mkt-shadow-teal);
        }
        .btn-hero-primary:hover { background: var(--mkt-teal-light); transform: translateY(-1px); }
        .btn-hero-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--mkt-solid-bg); color: var(--mkt-solid-fg);
            font-size: 15px; font-weight: 700;
            padding: 14px 28px; border-radius: 10px;
            text-decoration: none;
            transition: background .2s;
        }
        .btn-hero-secondary:hover { background: var(--mkt-solid-bg-hover); }
        .same-day {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; color: var(--mkt-teal); font-weight: 600;
        }

        .hero-stats { display: flex; gap: 40px; }
        .stat-item { }
        .stat-number { font-size: 32px; font-weight: 900; color: var(--mkt-fg); letter-spacing: -1px; }
        .stat-number span { color: var(--mkt-teal); }
        .stat-label { font-size: 13px; color: var(--mkt-fg-muted); font-weight: 500; margin-top: 2px; }

        /* ── HERO IMAGE ── */
        .hero-visual { position: relative; }
        .hero-img-wrapper {
            border-radius: 20px; overflow: hidden;
            height: 480px; position: relative;
            background: var(--mkt-hero-grad);
            box-shadow: var(--mkt-shadow-hero);
        }
        .hero-img-placeholder {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 16px;
        }
        .hospital-svg { font-size: 80px; }
        .hero-img-text { font-size: 14px; color: var(--mkt-fg-muted); font-weight: 500; }

        .trust-badge {
            position: absolute; top: 24px; right: 24px;
            background: var(--mkt-surface); border-radius: 12px;
            padding: 14px 18px; box-shadow: var(--mkt-shadow-sm);
            text-align: center;
        }
        .trust-badge-label { font-size: 10px; font-weight: 700; color: var(--mkt-fg-muted); letter-spacing: 1px; text-transform: uppercase; }
        .trust-badge-number { font-size: 28px; font-weight: 900; color: var(--mkt-fg); }
        .trust-badge-sub { font-size: 12px; color: var(--mkt-fg-muted); font-weight: 500; }

        .compliance-badge {
            position: absolute; bottom: 24px; left: 24px; right: 24px;
            background: var(--mkt-surface); border-radius: 12px;
            padding: 16px 20px; box-shadow: var(--mkt-shadow-sm);
            display: flex; align-items: flex-start; gap: 12px;
        }
        .compliance-icon {
            width: 36px; height: 36px; border-radius: 8px;
            background: var(--mkt-success-bg); display: flex; align-items: center;
            justify-content: center; font-size: 18px; flex-shrink: 0;
        }
        .compliance-title { font-size: 11px; font-weight: 700; color: var(--mkt-teal); letter-spacing: .8px; text-transform: uppercase; margin-bottom: 4px; }
        .compliance-text { font-size: 13px; color: var(--mkt-fg-body); line-height: 1.5; }

        /* ── TRUST BAR ── */
        .trust-bar { background: var(--mkt-band-bg); padding: 20px 32px; }
        .trust-bar-inner {
            max-width: 1200px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
        .trust-item { display: flex; align-items: center; gap: 14px; }
        .trust-icon {
            width: 40px; height: 40px; border-radius: 8px;
            background: rgba(255,255,255,.08);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .trust-title { font-size: 13px; font-weight: 700; color: white; }
        .trust-sub { font-size: 12px; color: rgba(255,255,255,.5); margin-top: 2px; }

        /* ── CATEGORIES ── */
        .categories { padding: 80px 32px; background: var(--mkt-surface-alt); }
        .categories-inner { max-width: 1200px; margin: 0 auto; }
        .section-eyebrow { font-size: 12px; font-weight: 700; color: var(--mkt-teal); letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 12px; }
        .section-title { font-size: 36px; font-weight: 900; color: var(--mkt-fg); letter-spacing: -1px; margin-bottom: 8px; }
        .section-sub { font-size: 16px; color: var(--mkt-fg-muted); margin-bottom: 48px; }
        .categories-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .category-card {
            background: var(--mkt-surface); border-radius: 14px;
            padding: 28px; border: 1px solid var(--mkt-border);
            cursor: pointer; transition: box-shadow .2s, transform .2s;
            text-decoration: none; display: block;
        }
        .category-card:hover { box-shadow: var(--mkt-shadow-card); transform: translateY(-2px); }
        .cat-icon { font-size: 32px; margin-bottom: 16px; }
        .cat-title { font-size: 16px; font-weight: 700; color: var(--mkt-fg); margin-bottom: 6px; }
        .cat-desc { font-size: 13px; color: var(--mkt-fg-muted); line-height: 1.6; }
        .cat-arrow { font-size: 13px; color: var(--mkt-teal); font-weight: 600; margin-top: 16px; display: block; }

        /* ── WHY ICONMED ── */
        .why { padding: 80px 32px; background: var(--mkt-bg); }
        .why-inner { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center; }
        .why-visual {
            background: var(--mkt-why-grad);
            border-radius: 20px; height: 420px;
            display: flex; align-items: center; justify-content: center;
            font-size: 80px;
        }
        .why-list { list-style: none; margin-top: 32px; }
        .why-list li {
            display: flex; gap: 16px; align-items: flex-start;
            padding: 20px 0; border-bottom: 1px solid var(--mkt-border-soft);
        }
        .why-list li:last-child { border-bottom: none; }
        .why-check {
            width: 28px; height: 28px; border-radius: 50%;
            background: var(--mkt-success-bg); display: flex; align-items: center;
            justify-content: center; color: var(--mkt-teal); font-weight: 900;
            flex-shrink: 0; font-size: 13px; margin-top: 2px;
        }
        .why-item-title { font-size: 15px; font-weight: 700; color: var(--mkt-fg); margin-bottom: 4px; }
        .why-item-desc { font-size: 13px; color: var(--mkt-fg-muted); line-height: 1.6; }

        /* ── CTA ── */
        .cta { padding: 80px 32px; background: var(--mkt-band-bg); }
        .cta-inner { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 40px; flex-wrap: wrap; }
        .cta-heading { font-size: 36px; font-weight: 900; color: white; letter-spacing: -1px; margin-bottom: 8px; }
        .cta-sub { font-size: 16px; color: rgba(255,255,255,.6); }
        .cta-actions { display: flex; gap: 14px; flex-wrap: wrap; }
        .btn-cta-primary {
            display: inline-block; background: var(--mkt-teal); color: white;
            font-size: 15px; font-weight: 700; padding: 14px 32px;
            border-radius: 10px; text-decoration: none;
            transition: background .2s;
        }
        .btn-cta-primary:hover { background: var(--mkt-teal-light); }
        .btn-cta-ghost {
            display: inline-block; background: rgba(255,255,255,.08); color: white;
            font-size: 15px; font-weight: 600; padding: 14px 32px;
            border-radius: 10px; text-decoration: none; border: 1px solid rgba(255,255,255,.15);
            transition: background .2s;
        }
        .btn-cta-ghost:hover { background: rgba(255,255,255,.15); }

        /* ── FOOTER ── */
        .footer { background: var(--mkt-footer-bg); padding: 60px 32px 0; }
        .footer-inner { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 2fr 1fr 1fr 2fr; gap: 48px; padding-bottom: 48px; border-bottom: 1px solid rgba(255,255,255,.06); }
        .footer-brand-name { font-size: 18px; font-weight: 800; color: white; margin-bottom: 12px; }
        .footer-brand-name span { color: var(--mkt-teal); }
        .footer-tagline { font-size: 13px; color: rgba(255,255,255,.4); line-height: 1.7; margin-bottom: 24px; }
        .footer-col-title { font-size: 12px; font-weight: 700; color: rgba(255,255,255,.5); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 20px; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 12px; }
        .footer-col ul a { text-decoration: none; color: rgba(255,255,255,.5); font-size: 13px; transition: color .15s; }
        .footer-col ul a:hover { color: white; }
        .newsletter-label { font-size: 13px; color: rgba(255,255,255,.5); margin-bottom: 12px; line-height: 1.6; }
        .newsletter-form { display: flex; flex-direction: column; gap: 10px; }
        .newsletter-input { padding: 11px 16px; border-radius: 8px; border: 1px solid rgba(255,255,255,.1); background: rgba(255,255,255,.05); color: white; font-size: 13px; outline: none; }
        .newsletter-input::placeholder { color: rgba(255,255,255,.3); }
        .newsletter-btn { padding: 11px; background: var(--mkt-teal); color: white; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .footer-bottom { max-width: 1200px; margin: 0 auto; padding: 20px 0; text-align: center; font-size: 12px; color: rgba(255,255,255,.25); }

        @media (max-width: 900px) {
            .hero-inner, .why-inner { grid-template-columns: 1fr; }
            .hero-visual { display: none; }
            .categories-grid { grid-template-columns: 1fr 1fr; }
            .trust-bar-inner { grid-template-columns: 1fr 1fr; }
            .footer-inner { grid-template-columns: 1fr 1fr; }
            .nav-search { display: none; }
        }
        @media (max-width: 600px) {
            .categories-grid, .trust-bar-inner, .footer-inner { grid-template-columns: 1fr; }
            .hero-stats { flex-wrap: wrap; gap: 24px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-inner">
        <a href="#" class="nav-logo">
            <div class="nav-logo-icon">I</div>
            <span class="nav-logo-text">Icon<span>Med</span></span>
        </a>
        <div class="nav-search">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            <input type="text" placeholder="Search 500+ medical supplies...">
        </div>
        <button class="search-btn">Search</button>
        <div class="nav-actions">
            @include('partials.theme-switch')
            <a href="{{ route('login') }}" class="btn-ghost">Sign in</a>
            <a href="{{ route('register') }}" class="btn-primary">Create Account</a>
            <a href="{{ route('login') }}" style="color:var(--mkt-fg); font-size:22px; text-decoration:none;"><x-icon name="cart" size="22" /></a>
        </div>
    </div>
</nav>

<!-- SUB NAV -->
<div class="subnav">
    <div class="subnav-inner">
        <div class="subnav-left">
            <div class="all-categories">
                <x-icon name="menu" size="16" /> All Categories
            </div>
            <a href="{{ route('login') }}">Shop</a>
            <a href="{{ route('login') }}">B2B Portal</a>
            <a href="#">About</a>
            <a href="#">Contact</a>
        </div>
        <a href="{{ route('register') }}" class="btn-teal">Request Bulk Quote</a>
    </div>
</div>

<!-- HERO -->
<section class="hero">
    <div class="hero-inner">
        <div class="hero-text">
            <div class="hero-badge"><x-icon name="check" size="13" stroke="2.6" />ISO 13485 · FDA · CE · KEBS Certified Supplier</div>
            <h1 class="hero-heading">
                Medical supplies that<br>
                hospitals <span class="accent">trust</span>,<br>
                caregivers rely on.
            </h1>
            <p class="hero-subtext">
                From ICU-grade PPE to precision surgical instruments — <strong>IconMed Supplies</strong>
                delivers certified, compliant medical products across Kenya with 24/7
                procurement support and bulk-pricing tiers for institutions.
            </p>
            <div class="hero-actions">
                <a href="{{ route('login') }}" class="btn-hero-primary">Shop Catalog <x-icon name="arrow-right" size="16" /></a>
                <a href="{{ route('register') }}" class="btn-hero-secondary">Request Bulk Quote</a>
                <span class="same-day"><x-icon name="check" size="14" stroke="2.6" /> Same-day dispatch on stocked items</span>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">500<span>+</span></div>
                    <div class="stat-label">SKUs in stock</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">180<span>+</span></div>
                    <div class="stat-label">Hospitals served</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24<span>/7</span></div>
                    <div class="stat-label">Procurement desk</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-img-wrapper">
                <div class="hero-img-placeholder">
                    <span class="hospital-svg"><x-icon name="hospital" size="72" stroke="1" /></span>
                    <span class="hero-img-text">Certified Medical Supplies</span>
                </div>
                <div class="trust-badge">
                    <div class="trust-badge-label">Trusted By</div>
                    <div class="trust-badge-number">180+</div>
                    <div class="trust-badge-sub">Facilities</div>
                </div>
                <div class="compliance-badge">
                    <div class="compliance-icon"><x-icon name="shield-check" size="18" /></div>
                    <div>
                        <div class="compliance-title">Compliance Verified</div>
                        <div class="compliance-text">Every batch shipped with certificate of conformity &amp; traceable lot number.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRUST BAR -->
<div class="trust-bar">
    <div class="trust-bar-inner">
        <div class="trust-item">
            <div class="trust-icon"><x-icon name="truck" size="20" /></div>
            <div>
                <div class="trust-title">Fast Shipping</div>
                <div class="trust-sub">Kenya-wide · same-day dispatch</div>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon"><x-icon name="trophy" size="20" /></div>
            <div>
                <div class="trust-title">Medical-Grade</div>
                <div class="trust-sub">FDA · CE · KEBS · ISO 13485</div>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon"><x-icon name="box" size="20" /></div>
            <div>
                <div class="trust-title">Bulk Pricing</div>
                <div class="trust-sub">Tiered wholesale for institutions</div>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon"><x-icon name="support" size="20" /></div>
            <div>
                <div class="trust-title">24/7 Support</div>
                <div class="trust-sub">Dedicated procurement desk</div>
            </div>
        </div>
    </div>
</div>

<!-- CATEGORIES -->
<section class="categories">
    <div class="categories-inner">
        <div class="section-eyebrow">Product Range</div>
        <h2 class="section-title">Everything your facility needs</h2>
        <p class="section-sub">Sourced from certified manufacturers, stocked locally in Kenya.</p>
        <div class="categories-grid">
            <a href="{{ route('login') }}" class="category-card">
                <div class="cat-icon"><x-icon name="stethoscope" size="32" stroke="1.5" /></div>
                <div class="cat-title">Diagnostic Tools</div>
                <div class="cat-desc">Pulse oximeters, stethoscopes, blood pressure monitors and more.</div>
                <span class="cat-arrow">Browse <x-icon name="arrow-right" size="14" /></span>
            </a>
            <a href="{{ route('login') }}" class="category-card">
                <div class="cat-icon"><x-icon name="surgical" size="32" stroke="1.5" /></div>
                <div class="cat-title">Surgical Equipment</div>
                <div class="cat-desc">Precision instruments for theatre and clinical procedures.</div>
                <span class="cat-arrow">Browse <x-icon name="arrow-right" size="14" /></span>
            </a>
            <a href="{{ route('login') }}" class="category-card">
                <div class="cat-icon"><x-icon name="gloves" size="32" stroke="1.5" /></div>
                <div class="cat-title">PPE</div>
                <div class="cat-desc">Gloves, masks, gowns, face shields — bulk-ready stock.</div>
                <span class="cat-arrow">Browse <x-icon name="arrow-right" size="14" /></span>
            </a>
            <a href="{{ route('login') }}" class="category-card">
                <div class="cat-icon"><x-icon name="beaker" size="32" stroke="1.5" /></div>
                <div class="cat-title">Laboratory</div>
                <div class="cat-desc">Lab consumables, reagents, slides and specimen containers.</div>
                <span class="cat-arrow">Browse <x-icon name="arrow-right" size="14" /></span>
            </a>
            <a href="{{ route('login') }}" class="category-card">
                <div class="cat-icon"><x-icon name="signal" size="32" stroke="1.5" /></div>
                <div class="cat-title">Monitoring Equipment</div>
                <div class="cat-desc">Patient monitors, ECG machines and vital sign trackers.</div>
                <span class="cat-arrow">Browse <x-icon name="arrow-right" size="14" /></span>
            </a>
            <a href="{{ route('login') }}" class="category-card">
                <div class="cat-icon"><x-icon name="first-aid" size="32" stroke="1.5" /></div>
                <div class="cat-title">First Aid</div>
                <div class="cat-desc">Wound care, bandages, emergency kits and consumables.</div>
                <span class="cat-arrow">Browse <x-icon name="arrow-right" size="14" /></span>
            </a>
        </div>
    </div>
</section>

<!-- WHY ICONMED -->
<section class="why">
    <div class="why-inner">
        <div class="why-visual"><x-icon name="hospital" size="80" stroke="1" /></div>
        <div>
            <div class="section-eyebrow">Why IconMed</div>
            <h2 class="section-title">Built for Kenya's healthcare system</h2>
            <ul class="why-list">
                <li>
                    <div class="why-check"><x-icon name="check" size="14" stroke="2.6" /></div>
                    <div>
                        <div class="why-item-title">Role-based pricing</div>
                        <div class="why-item-desc">Hospitals, retailers and personal users each get pricing matched to their procurement scale.</div>
                    </div>
                </li>
                <li>
                    <div class="why-check"><x-icon name="check" size="14" stroke="2.6" /></div>
                    <div>
                        <div class="why-item-title">Verified & compliant stock</div>
                        <div class="why-item-desc">Every product ships with a certificate of conformity and traceable lot number.</div>
                    </div>
                </li>
                <li>
                    <div class="why-check"><x-icon name="check" size="14" stroke="2.6" /></div>
                    <div>
                        <div class="why-item-title">AI-powered product advisor</div>
                        <div class="why-item-desc">MediBot helps you choose the right equipment and guides you through installation and use.</div>
                    </div>
                </li>
                <li>
                    <div class="why-check"><x-icon name="check" size="14" stroke="2.6" /></div>
                    <div>
                        <div class="why-item-title">M-Pesa & invoice payments</div>
                        <div class="why-item-desc">Pay via M-Pesa, bank transfer or request an invoice — built for Kenyan institutions.</div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="cta-inner">
        <div>
            <h2 class="cta-heading">Ready to stock your facility?</h2>
            <p class="cta-sub">Join 180+ hospitals and clinics across Kenya.</p>
        </div>
        <div class="cta-actions">
            <a href="{{ route('register') }}" class="btn-cta-primary">Create Account <x-icon name="arrow-right" size="16" /></a>
            <a href="{{ route('login') }}" class="btn-cta-ghost">Browse Catalog</a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="footer-brand-name">Icon<span>Med</span> Supplies</div>
            <p class="footer-tagline">Certified medical supplies delivered across Kenya. Your facility's trusted procurement partner.</p>
        </div>
        <div class="footer-col">
            <div class="footer-col-title">Company</div>
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Careers</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Press</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <div class="footer-col-title">Support</div>
            <ul>
                <li><a href="#">Help Center</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <div class="footer-col-title">Newsletter</div>
            <p class="newsletter-label">Subscribe to get the latest products and procurement news.</p>
            <div class="newsletter-form">
                <input type="email" placeholder="Enter your email" class="newsletter-input">
                <button class="newsletter-btn">Subscribe</button>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; 2024 IconMed Supplies. All rights reserved.
    </div>
</footer>

</body>
</html>