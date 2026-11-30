<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sell Products | Track&Tally</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --navy: #192e50;
            --navy-dark: #172b4b;
            --gold: #e5ad20;
            --gold-dark: #c9930d;
            --cream: #f8f7f2;
            --text: #263248;
            --muted: #8992a1;
            --border: #e9e8e2;
            --green: #21875a;
            --red: #d94b4b;
            --shadow: 0 5px 20px rgba(23,36,59,.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input {
            font-family: inherit;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            min-width: 260px;
            background: var(--navy-dark);
            color: white;
            padding: 27px 17px 16px;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 35px;
        }

        .brand img {
            width: 46px;
            height: 46px;
            object-fit: contain;
            border-radius: 12px;
            background: white;
            padding: 5px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: -.7px;
            color: white;
        }

        .brand-name span {
            color: var(--gold);
        }

        .menu-heading {
            margin: 0 12px 15px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #94a6c0;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 13px 15px;
            min-height: 45px;
            border-radius: 11px;
            color: #e0e6f0;
            font-size: 13px;
            font-weight: 600;
            border-left: 2px solid transparent;
            transition: .2s;
        }

        .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 16px;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .nav-link.active {
            background: #344968;
            color: white;
            border-left-color: var(--gold);
            font-weight: 800;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 28px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 10px 20px;
        }

        .profile-avatar {
            width: 39px;
            height: 39px;
            min-width: 39px;
            border-radius: 11px;
            background: var(--gold);
            color: var(--navy-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 900;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 800;
            color: white;
        }

        .profile-store {
            font-size: 10px;
            color: #aebbd0;
            margin-top: 4px;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 15px;
            border: none;
            background: #2c4263;
            color: white;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #3b5274;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
            padding: 38px 42px;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-store {
            text-align: right;
        }

        .top-store strong {
            display: block;
            font-size: 12px;
            color: var(--navy);
        }

        .top-store small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .top-avatar {
            width: 38px;
            height: 38px;
            background: #f5e6b5;
            color: var(--navy);
            border-radius: 11px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            font-size: 13px;
        }

        /* PAGE HEADER */

        .page-heading {
            margin-bottom: 27px;
        }

        .eyebrow {
            color: #b48a20;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2px;
            margin-bottom: 9px;
        }

        .page-heading h1 {
            font-size: 30px;
            color: var(--navy);
            font-weight: 900;
            letter-spacing: -1.2px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 8px;
        }

        /* ALERTS */

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 12px;
            font-weight: 600;
        }

        .alert-success {
            background: #e8f7ef;
            color: #187548;
            border: 1px solid #c6ead6;
        }

        .alert-error {
            background: #fff0ef;
            color: #b93636;
            border: 1px solid #f2cfcb;
        }

        /* SUMMARY CARDS */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 19px 20px;
            box-shadow: var(--shadow);
            transition: .2s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 25px rgba(23,36,59,.08);
        }

        .summary-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 13px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .summary-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #f8f0d9;
            color: #b48a20;
        }

        .summary-value {
            font-size: 25px;
            font-weight: 900;
            color: var(--navy);
        }

        .summary-note {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        /* PRODUCT SECTION */

        .products-section {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .section-header {
            padding: 22px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .section-title h2 {
            font-size: 15px;
            font-weight: 900;
            color: var(--navy);
        }

        .section-title p {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        .search-box {
            width: 280px;
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0a5ae;
            font-size: 13px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 14px 12px 39px;
            border: 1px solid var(--border);
            background: #fbfbf9;
            border-radius: 9px;
            outline: none;
            font-size: 11px;
            transition: .2s;
        }

        .search-box input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(217,169,40,.1);
        }

        /* PRODUCT LIST */

        .product-list {
            padding: 12px 18px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .product-row {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            min-height: 70px;
            background: #fff;
            border: 1px solid #f0d28a;
            border-radius: 15px;
            transition: .2s;
        }

        .product-row:hover {
            border-color: var(--gold);
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            transform: translateY(-1px);
        }

        .product-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 13px;
            background: #f8f4e9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b48a20;
            font-size: 17px;
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .product-name {
            font-size: 12px;
            font-weight: 900;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .product-price-inline {
            font-size: 10px;
            color: var(--navy);
            font-weight: 700;
        }

        .add-form {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            min-width: auto;
            gap: 10px;
        }

        /* QUANTITY CONTROL */

        .quantity-control {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 3px;
            border: 1px solid #ededed;
            background: white;
            border-radius: 30px;
            box-shadow: 0 2px 6px rgba(0,0,0,.03);
        }

        .quantity-control form {
            display: flex;
            margin: 0;
        }

        .quantity-btn {
            width: 29px;
            height: 29px;
            border: 1px solid #ededed;
            background: white;
            color: var(--navy);
            border-radius: 50%;
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: .2s;
        }

        .quantity-btn:hover:not(:disabled) {
            background: #fff5d9;
            border-color: var(--gold);
        }

        .quantity-btn:disabled {
            color: #c8c8c8;
            cursor: not-allowed;
            background: #f5f5f5;
        }

        .quantity-number {
            width: 27px;
            text-align: center;
            font-size: 12px;
            font-weight: 900;
            color: var(--navy);
        }

        /* REMOVE PRODUCT BUTTON */

        .remove-product-button {
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            color: #e34b4b;
            font-size: 14px;
            cursor: pointer;
            border-radius: 8px;
            transition: .2s;
        }

        .remove-product-button:hover {
            background: #fff0ef;
        }

        /* ADD BUTTON */

        .add-button {
            border: none;
            background: var(--gold);
            color: var(--navy-dark);
            padding: 10px 13px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 900;
            cursor: pointer;
            transition: .2s;
        }

        .add-button:hover {
            background: #edc04d;
            transform: translateY(-1px);
        }

        .add-button:disabled {
            background: #e7e7e3;
            color: #999;
            cursor: not-allowed;
        }

        /* EMPTY PRODUCT STATE */

        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 35px;
            color: #d5d5ce;
            margin-bottom: 14px;
        }

        .empty-state h3 {
            color: var(--navy);
            font-size: 14px;
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 11px;
        }

        .no-results {
            display: none;
        }

        /* CART SUMMARY - GOLD DESIGN */

        .cart-section {
            margin-top: 25px;
            scroll-margin-top: 20px;
        }

        .cart-bottom {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #fff4c7 0%, #ffedaa 48%, #ffe28a 100%);
            border: 1px solid #f2cd57;
            border-left: 6px solid var(--gold);
            border-radius: 16px;
            padding: 24px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            box-shadow: 0 8px 24px rgba(194,145,20,.13);
        }

        .cart-bottom::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: 25%;
            top: -125px;
            border-radius: 50%;
            background: rgba(255,255,255,.20);
            pointer-events: none;
        }

        .cart-summary {
            display: flex;
            align-items: center;
            gap: 45px;
            position: relative;
            z-index: 1;
        }

        .cart-summary-item {
            min-width: 135px;
        }

        .cart-total-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 10px;
            color: #82620d;
            font-weight: 900;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .cart-total-value {
            color: var(--navy-dark);
            font-size: 27px;
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .cart-summary-item:first-child .cart-total-value::after {
            content: " items";
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0;
            color: #8d741e;
        }

        .cart-bottom-actions {
            display: flex;
            align-items: center;
            gap: 11px;
            position: relative;
            z-index: 1;
        }

        .cart-bottom-actions form {
            margin: 0;
        }

        .clear-cart-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid rgba(25,46,80,.18);
            background: rgba(255,255,255,.65);
            color: var(--navy);
            padding: 13px 17px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .clear-cart-button:hover {
            background: white;
            color: var(--red);
            border-color: #e9b9b5;
            transform: translateY(-2px);
        }

        .checkout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--navy-dark);
            color: white;
            padding: 14px 21px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 900;
            box-shadow: 0 4px 10px rgba(23,43,75,.18);
            transition: .2s;
        }

        .checkout-button:hover {
            background: #304565;
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(23,43,75,.22);
        }

        .checkout-button i {
            transition: transform .2s;
        }

        .checkout-button:hover i {
            transform: translateX(4px);
        }

        /* FOOTER */

        .footer-note {
            text-align: center;
            color: #a0a4aa;
            font-size: 10px;
            margin-top: 22px;
        }

        /* MOBILE MENU */

        .mobile-menu-button {
            display: none;
            border: none;
            background: var(--navy-dark);
            color: white;
            width: 39px;
            height: 39px;
            border-radius: 9px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        /* TABLET */

        @media (max-width: 1000px) {
            .main {
                padding: 28px 25px;
            }

            .cart-summary {
                gap: 25px;
            }

            .cart-summary-item {
                min-width: 115px;
            }

            .cart-bottom {
                padding: 22px;
            }
        }

        /* MOBILE */

        @media (max-width: 760px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 90;
            }

            .main {
                margin-left: 0;
                width: 100%;
                padding: 20px 16px;
            }

            .topbar {
                justify-content: space-between;
                margin-bottom: 25px;
            }

            .mobile-menu-button {
                display: block;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-box {
                width: 100%;
            }

            .product-list {
                padding: 12px;
            }

            .product-row {
                gap: 9px;
                padding: 10px;
            }

            .product-info {
                flex: 1;
                width: auto;
            }

            .add-form {
                min-width: auto;
                gap: 5px;
            }

            .quantity-control {
                gap: 2px;
            }

            .cart-bottom {
                align-items: stretch;
                flex-direction: column;
                gap: 22px;
                padding: 22px;
            }

            .cart-summary {
                justify-content: space-between;
                gap: 15px;
            }

            .cart-summary-item {
                min-width: 0;
            }

            .cart-bottom-actions {
                width: 100%;
            }

            .cart-bottom-actions form,
            .checkout-button {
                flex: 1;
            }

            .clear-cart-button,
            .checkout-button {
                width: 100%;
                min-height: 44px;
            }
        }

        @media (max-width: 390px) {
            .top-store {
                display: none;
            }

            .product-icon {
                width: 38px;
                height: 38px;
                min-width: 38px;
            }

            .quantity-btn {
                width: 26px;
                height: 26px;
            }

            .quantity-number {
                width: 22px;
            }

            .cart-summary {
                gap: 10px;
            }

            .cart-total-value {
                font-size: 22px;
            }

            .cart-total-label {
                font-size: 9px;
            }

            .cart-bottom-actions {
                flex-direction: column;
            }

            .cart-bottom-actions form,
            .checkout-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo">

            <div class="brand-name">
                Track<span>&</span>Tally
            </div>
        </div>

        <div class="menu-heading">MAIN MENU</div>

        <nav class="nav-menu">

            <a href="{{ url('/dashboard') }}" class="nav-link">
                <i class="fa-solid fa-house"></i>
                <span>Home</span>
            </a>

            <a href="{{ url('/debtors') }}" class="nav-link">
                <i class="fa-solid fa-users"></i>
                <span>Debtors</span>
            </a>

            <a href="{{ url('/sell') }}" class="nav-link active">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Sell</span>
            </a>

            <a href="{{ url('/inventory') }}" class="nav-link">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Inventory</span>
            </a>

            <a href="{{ url('/reports') }}" class="nav-link">
                <i class="fa-solid fa-chart-column"></i>
                <span>Reports</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="profile">
                <div class="profile-avatar">S</div>

                <div class="profile-info">
                    <div class="profile-name">Store Owner</div>

                    <div class="profile-store">
                        {{ auth()->user()->store_name ?? 'Susan Store' }}
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ url('/logout') }}">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Log Out</span>
                </button>
            </form>

        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">

            <button class="mobile-menu-button" id="mobileMenuButton" type="button">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="topbar-right">

                <div class="top-store">
                    <strong>{{ auth()->user()->name ?? 'Susan Mae' }}</strong>
                    <small>{{ auth()->user()->store_name ?? 'Susan Store' }}</small>
                </div>

                <div class="top-avatar">S</div>

            </div>
        </div>

        <!-- PAGE HEADER -->
        <div class="page-heading">

            <div class="eyebrow">SALES MANAGEMENT</div>

            <h1>Sell Products</h1>

            <p>
                Select products from your inventory and add them to your sale.
            </p>

        </div>

        <!-- FLASH MESSAGES -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}

                @if(session()->has('amount_received') && (float) session('amount_received') > 0)
                    <div style="margin-top:6px;font-weight:700;">
                        Received: ₱{{ number_format((float) session('amount_received'), 2) }}
                        &nbsp;·&nbsp;
                        Change: ₱{{ number_format((float) session('change', 0), 2) }}
                    </div>
                @endif
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- SUMMARY DATA -->
        @php
            $productCount = $products->count();

            $totalStock = $products->sum(function ($product) {
                return (float) $product->stock_quantity;
            });

            $lowStockCount = $products->filter(function ($product) {
                return (float) $product->stock_quantity > 0
                    && (float) $product->stock_quantity <= (float) ($product->low_stock_threshold ?? 5);
            })->count();

            $outOfStockCount = $products->filter(function ($product) {
                return (float) $product->stock_quantity <= 0;
            })->count();

            $cart = $cart ?? [];
            $total = $total ?? 0;

            $cartQuantity = collect($cart)->sum(function ($item) {
                return (float) ($item['quantity'] ?? 0);
            });
        @endphp

        <!-- SUMMARY CARDS -->
        <div class="summary-grid">

            <div class="summary-card">

                <div class="summary-top">
                    <span class="summary-label">Available Products</span>

                    <div class="summary-icon">
                        <i class="fa-solid fa-box"></i>
                    </div>
                </div>

                <div class="summary-value">
                    {{ number_format($productCount) }}
                </div>

                <div class="summary-note">
                    Products in your inventory
                </div>

            </div>

            <div class="summary-card">

                <div class="summary-top">
                    <span class="summary-label">Total Stock</span>

                    <div class="summary-icon">
                        <i class="fa-solid fa-cubes-stacked"></i>
                    </div>
                </div>

                <div class="summary-value">
                    {{ number_format($totalStock) }}
                </div>

                <div class="summary-note">
                    Total available item quantities
                </div>

            </div>

            <div class="summary-card">

                <div class="summary-top">
                    <span class="summary-label">Low / Out of Stock</span>

                    <div class="summary-icon">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                </div>

                <div class="summary-value">
                    {{ number_format($lowStockCount + $outOfStockCount) }}
                </div>

                <div class="summary-note">
                    {{ $lowStockCount }} low stock ·
                    {{ $outOfStockCount }} out of stock
                </div>

            </div>

        </div>

        <!-- PRODUCT LIST -->
        <section class="products-section">

            <div class="section-header">

                <div class="section-title">
                    <h2>Product List</h2>
                    <p>Choose a product to add to your sale.</p>
                </div>

                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="productSearch"
                        placeholder="Search product name or category..."
                        autocomplete="off"
                    >
                </div>

            </div>

            <div class="product-list" id="productList">

                @forelse($products as $product)

                    @php
                        $stock = (float) $product->stock_quantity;

                        $cartItem = $cart[$product->id] ?? null;

                        $cartItemQuantity = $cartItem
                            ? (float) $cartItem['quantity']
                            : 0;
                    @endphp

                    <div
                        class="product-row"
                        data-search="{{ strtolower($product->name . ' ' . ($product->category ?? '')) }}"
                    >

                        <!-- PRODUCT ICON -->
                        <div class="product-icon">
                            <i class="fa-solid fa-cube"></i>
                        </div>

                        <!-- PRODUCT NAME AND PRICE -->
                        <div class="product-info">

                            <div class="product-name">
                                @if($cartItem)
                                    {{ number_format($cartItemQuantity, 0) }}
                                @endif
                                {{ $product->name }}
                            </div>

                            <div class="product-price-inline">
                                ₱{{ number_format((float) $product->item_price, 2) }}
                                / {{ $product->unit ?? 'Piece' }}
                            </div>

                        </div>

                        <!-- PRODUCT ACTIONS -->
                        <div class="add-form">

                            @if($cartItem)

                                <!-- QUANTITY CONTROL -->
                                <div class="quantity-control">

                                    <!-- DECREASE -->
                                    <form
                                        action="{{ route('sell.cart.update', $product->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="quantity"
                                            value="{{ max(1, $cartItemQuantity - 1) }}"
                                        >

                                        <button
                                            type="submit"
                                            class="quantity-btn"
                                            title="Decrease quantity"
                                            {{ $cartItemQuantity <= 1 ? 'disabled' : '' }}
                                        >
                                            −
                                        </button>
                                    </form>

                                    <span class="quantity-number">
                                        {{ number_format($cartItemQuantity, 0) }}
                                    </span>

                                    <!-- INCREASE -->
                                    <form
                                        action="{{ route('sell.cart.update', $product->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="quantity"
                                            value="{{ $cartItemQuantity + 1 }}"
                                        >

                                        <button
                                            type="submit"
                                            class="quantity-btn"
                                            title="Increase quantity"
                                            {{ $cartItemQuantity >= $stock ? 'disabled' : '' }}
                                        >
                                            +
                                        </button>
                                    </form>

                                </div>

                                <!-- REMOVE PRODUCT -->
                                <form
                                    action="{{ route('sell.cart.remove', $product->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Remove this product from the sale?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="remove-product-button"
                                        title="Remove product"
                                    >
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>

                            @else

                                <!-- ADD TO CART -->
                                <form
                                    action="{{ route('sell.cart.add', $product->id) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="mode" value="item">

                                    <button
                                        type="submit"
                                        class="add-button"
                                        {{ $stock <= 0 ? 'disabled' : '' }}
                                    >
                                        @if($stock <= 0)
                                            Unavailable
                                        @else
                                            <i class="fa-solid fa-plus"></i>
                                            Add
                                        @endif
                                    </button>
                                </form>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="empty-state">
                        <i class="fa-solid fa-box-open"></i>

                        <h3>No Products Found</h3>

                        <p>
                            Add products to your inventory before making a sale.
                        </p>
                    </div>

                @endforelse

                <!-- SEARCH EMPTY STATE -->
                <div class="empty-state no-results" id="noResults">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <h3>No Matching Products</h3>

                    <p>
                        Try searching using another product name or category.
                    </p>

                </div>

            </div>

        </section>

        <!-- CART TOTAL SUMMARY ONLY -->
        <section class="cart-section" id="cart-section">

            @if(count($cart) > 0)

                <div class="cart-bottom">

                    <!-- TOTALS -->
                    <div class="cart-summary">

                        <div class="cart-summary-item">

                            <div class="cart-total-label">
                                <i class="fa-solid fa-boxes-stacked"></i>
                                TOTAL QUANTITY
                            </div>

                            <div class="cart-total-value">
                                {{ number_format($cartQuantity, 0) }}
                            </div>

                        </div>

                        <div class="cart-summary-item">

                            <div class="cart-total-label">
                                <i class="fa-solid fa-peso-sign"></i>
                                TOTAL AMOUNT
                            </div>

                            <div class="cart-total-value">
                                ₱{{ number_format((float) $total, 2) }}
                            </div>

                        </div>

                    </div>

                    <!-- CART ACTION BUTTONS -->
                    <div class="cart-bottom-actions">

                        <!-- CLEAR CART -->
                        <form
                            action="{{ route('sell.cart.clear') }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to clear the cart?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="clear-cart-button">
                                <i class="fa-solid fa-trash"></i>
                                Clear Cart
                            </button>
                        </form>

                        <!-- CHECKOUT (opens modal) -->
                        <button type="button" class="checkout-button" id="openCheckoutModal">
                            Proceed to Checkout
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                    </div>

                </div>

            @endif

        </section>

        <!-- FOOTER -->
        <div class="footer-note">
            Track&Tally &copy; {{ date('Y') }} · Sales and Inventory Management
        </div>

    </main>

</div>

<!-- CHECKOUT MODAL (resources/views/sell/checkout.blade.php) -->
@if(count($cart) > 0)
    @include('sell.checkout')
@endif

<script>
    // MOBILE SIDEBAR
    const sidebar = document.getElementById('sidebar');
    const menuButton = document.getElementById('mobileMenuButton');
    const overlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    }

    menuButton.addEventListener('click', function () {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', closeSidebar);

    // PRODUCT SEARCH
    const searchInput = document.getElementById('productSearch');
    const productRows = document.querySelectorAll('.product-row');
    const noResults = document.getElementById('noResults');

    function searchProducts() {
        const searchValue = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        productRows.forEach(function (row) {
            const productText = row.dataset.search || '';

            if (productText.includes(searchValue)) {
                row.style.display = 'flex';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        noResults.style.display =
            visibleCount === 0 && productRows.length > 0
                ? 'block'
                : 'none';
    }

    searchInput.addEventListener('input', searchProducts);
</script>

</body>
</html>