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

        .is-hidden {
            display: none !important;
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
            display: none;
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
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 12px;
        }

        .product-row {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            min-height: 112px;
            background: #fff;
            border: 1px solid #f0d28a;
            border-radius: 15px;
            transition: border-color .2s, box-shadow .2s;
        }

        .category-browser {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            padding: 0 18px 12px;
        }

        .category-card {
            min-height: 68px;
            border: 1px solid #e8e3d4;
            border-radius: 12px;
            background: #fff;
            color: var(--navy);
            cursor: pointer;
            padding: 12px 13px;
            text-align: left;
            transition: .15s ease;
        }

        .category-card:hover {
            border-color: var(--gold);
            transform: translateY(-1px);
        }

        .category-card.active {
            border-color: var(--gold);
            background: #fff7df;
            box-shadow: 0 3px 12px rgba(229,173,32,.12);
        }

        .category-card-name {
            display: block;
            font-size: 13px;
            font-weight: 900;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .category-card-count {
            display: block;
            margin-top: 5px;
            color: #7c8798;
            font-size: 11px;
            font-weight: 700;
        }

        .category-view-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 0 18px 12px;
        }

        .category-view-heading h2 {
            font-size: 17px;
            font-weight: 900;
            color: var(--navy);
        }

        .back-to-categories {
            min-height: 38px;
            border: 1px solid #e2d7b7;
            border-radius: 9px;
            background: #fff;
            color: var(--navy);
            cursor: pointer;
            font-size: 11px;
            font-weight: 800;
            padding: 9px 12px;
        }

        .back-to-categories:hover {
            border-color: var(--gold);
            background: #fff7df;
        }

        .no-results {
            grid-column: 1 / -1;
        }

        .product-row:hover {
            border-color: var(--gold);
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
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
            font-size: 14px;
            font-weight: 900;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .product-price-inline {
            font-size: 12px;
            color: var(--navy);
            font-weight: 700;
        }

        .product-stock-inline {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 6px;
            padding: 4px 8px;
            border-radius: 999px;
            background: #edf7f1;
            color: #21875a;
            font-size: 11px;
            font-weight: 800;
        }

        .product-stock-inline.low {
            background: #fff3d6;
            color: #9a6810;
        }

        .product-stock-inline.out {
            background: #fdebec;
            color: #b83a3a;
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
            transition: background .15s, border-color .15s;
            user-select: none;
        }

        .quantity-btn:hover:not(:disabled) {
            background: #fff5d9;
            border-color: var(--gold);
        }

        .quantity-btn:active:not(:disabled) {
            transform: scale(.92);
        }

        .quantity-btn:disabled {
            color: #c8c8c8;
            cursor: not-allowed;
            background: #f5f5f5;
        }

        /* TYPEABLE QUANTITY INPUT */

        .quantity-input {
            width: 50px;
            height: 29px;
            border: 1px solid transparent;
            background: transparent;
            border-radius: 8px;
            text-align: center;
            font-size: 12px;
            font-weight: 900;
            color: var(--navy);
            outline: none;
            transition: border-color .15s, background .15s, box-shadow .15s;
        }

        .quantity-input:hover {
            background: #fbfaf5;
        }

        .quantity-input:focus {
            background: white;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(217,169,40,.13);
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
            transform: none;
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
            border: none;
            cursor: pointer;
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

        @media (min-width: 761px) and (max-width: 1024px) {
            .sidebar {
                display: flex;
                width: 260px;
                min-width: 260px;
            }

            .responsive-tablet-bar {
                display: none !important;
            }

            .main {
                margin-left: 260px;
                width: calc(100% - 260px);
                max-width: 100%;
                overflow-x: hidden;
                padding: 28px 25px;
            }

            .category-browser {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .summary-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .section-header {
                align-items: center;
                flex-direction: row;
            }

            .search-box {
                width: 280px;
            }
        }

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
            body:has(.responsive-navigation) .sidebar {
                display: none !important;
            }

            .category-view-heading {
                align-items: flex-start;
                flex-direction: column;
                padding-left: 12px;
                padding-right: 12px;
            }

            .back-to-categories {
                width: 100%;
                justify-content: center;
            }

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
                display: flex;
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
                grid-template-columns: 1fr;
            }

            .category-browser {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                padding: 0 12px 12px;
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

            .quantity-input {
                width: 42px;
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

            .cart-bottom-actions .clear-cart-button,
            .cart-bottom-actions .checkout-button {
                flex: 1;
                width: 100%;
                min-height: 44px;
            }
        }

        @media (max-width: 390px) {
            .product-list {
                grid-template-columns: 1fr;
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

            .quantity-input {
                width: 36px;
                height: 26px;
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

            .cart-bottom-actions .clear-cart-button,
            .cart-bottom-actions .checkout-button {
                width: 100%;
            }
        }
    </style>
        <x-responsive-assets />
        <link rel="stylesheet" href="{{ asset('css/store-owner-profile.css') }}">
        <link rel="stylesheet" href="{{ asset('css/tracktally-unified.css') }}">
            <style>
                @media (min-width: 761px) and (max-width: 1024px) {
                    body:has(.responsive-navigation) .sidebar {
                        display: flex !important;
                    }

                    body:has(.responsive-navigation) .responsive-tablet-bar {
                        display: none !important;
                    }

                    body:has(.responsive-navigation) .main {
                        margin-left: 260px !important;
                        width: calc(100% - 260px) !important;
                    }
                }
            </style>
</head>

<body>
    <x-responsive-nav audience="store" />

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

        <div class="sidebar-bottom store-owner-sidebar-bottom">
            @include('components.store-owner-profile', [
                'storeName' => auth()->user()?->store_name ?? session('store_name', 'My Store'),
            ])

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

        <!-- LIVE MESSAGE (filled by JavaScript) -->
        <div id="liveAlert"></div>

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
                    {{ \App\Support\DisplayFormat::quantity($totalStock) }}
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
                    <p>Choose a product to add to your sale. You can also type the quantity directly.</p>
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

            <div class="category-browser" id="categoryBrowser" aria-label="Product categories">
                <button type="button"
                        class="category-card active"
                        data-category-key="all"
                        data-category-name="All Products"
                        aria-pressed="true">
                    <span class="category-card-name">All Products</span>
                    <span class="category-card-count">{{ $products->count() }} {{ \Illuminate\Support\Str::plural('product', $products->count()) }}</span>
                </button>

                @foreach($categoryCards as $category)
                    <button type="button"
                            class="category-card"
                            data-category-key="{{ $category['key'] }}"
                            data-category-name="{{ $category['name'] }}"
                            aria-pressed="false">
                        <span class="category-card-name">{{ $category['name'] }}</span>
                        <span class="category-card-count">{{ $category['count'] }} {{ \Illuminate\Support\Str::plural('product', $category['count']) }}</span>
                    </button>
                @endforeach
            </div>

            <div class="category-view-heading is-hidden" id="categoryViewHeading">
                <h2 id="selectedCategoryHeading">All Products</h2>
                <button type="button" class="back-to-categories" id="backToCategories">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    Back to Product List
                </button>
            </div>

            <div class="product-list is-hidden" id="productList">

                @forelse($products as $product)

                    @php
                        $stock = (float) $product->stock_quantity;
                        $categoryName = trim((string) ($product->category_name ?: $product->category ?: 'Other'));
                        $categoryMatch = collect($categoryCards)->first(function (array $category) use ($categoryName): bool {
                            return strcasecmp(trim($category['name']), $categoryName) === 0;
                        });
                        $categoryKey = $categoryMatch['key']
                            ?? (! empty($product->category_id)
                                ? 'category-'.$product->category_id
                                : 'legacy-'.\Illuminate\Support\Str::slug($categoryName, '-'));

                        $cartItem = $cart[$product->id] ?? null;

                        $cartItemQuantity = $cartItem
                            ? (float) $cartItem['quantity']
                            : 0;

                        $cartItemQuantityText = \App\Support\DisplayFormat::quantity($cartItemQuantity, false);
                    @endphp

                    <div
                        class="product-row"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->name }}"
                        data-price="{{ (float) $product->item_price }}"
                        data-stock="{{ $stock }}"
                        data-qty="{{ $cartItemQuantity }}"
                        data-server-qty="{{ $cartItemQuantity }}"
                        data-add-url="{{ route('sell.cart.add', $product->id) }}"
                        data-update-url="{{ route('sell.cart.update', $product->id) }}"
                        data-remove-url="{{ route('sell.cart.remove', $product->id) }}"
                        data-category-key="{{ $categoryKey }}"
                        data-category-name="{{ strtolower($categoryName) }}"
                        data-search="{{ strtolower($product->name . ' ' . $categoryName) }}"
                    >

                        <!-- PRODUCT ICON -->
                        <div class="product-icon">
                            <i class="fa-solid fa-cube"></i>
                        </div>

                        <!-- PRODUCT NAME AND PRICE -->
                        <div class="product-info">

                            <div class="product-name">
                                <span class="name-qty">{{ $cartItem ? $cartItemQuantityText . ' ' : '' }}</span>{{ $product->name }}
                            </div>

                            <div class="product-price-inline">
                                ₱{{ number_format((float) $product->item_price, 2) }}
                                / {{ $product->unit ?? 'Piece' }}
                            </div>

                            @php
                                $threshold = (float) ($product->low_stock_threshold ?? 5);
                                $stockStatusClass = $stock <= 0 ? 'out' : ($stock <= $threshold ? 'low' : '');
                                $stockStatusText = $stock <= 0
                                    ? 'Out of stock'
                                    : ($stock <= $threshold ? 'Low stock' : 'Available');
                            @endphp
                            <div class="product-stock-inline {{ $stockStatusClass }}">
                                <i class="fa-solid fa-cubes-stacked" aria-hidden="true"></i>
                                {{ $stockStatusText }}: {{ \App\Support\DisplayFormat::quantity($stock, false) }}
                                {{ $product->unit ?? 'Piece' }}
                            </div>

                        </div>

                        <!-- PRODUCT ACTIONS -->
                        <div class="add-form">

                            <!-- ADD BUTTON (shown when product is not in the cart) -->
                            <button
                                type="button"
                                class="add-button js-add {{ $cartItem ? 'is-hidden' : '' }}"
                                {{ $stock <= 0 ? 'disabled' : '' }}
                            >
                                @if($stock <= 0)
                                    Unavailable
                                @else
                                    <i class="fa-solid fa-plus"></i>
                                    Add
                                @endif
                            </button>

                            <!-- QUANTITY CONTROL (shown when product is in the cart) -->
                            <div class="quantity-control js-qty-wrap {{ $cartItem ? '' : 'is-hidden' }}">

                                <button
                                    type="button"
                                    class="quantity-btn js-minus"
                                    title="Decrease quantity"
                                >
                                    −
                                </button>

                                <input
                                    type="text"
                                    inputmode="decimal"
                                    autocomplete="off"
                                    class="quantity-input js-qty-input"
                                    value="{{ $cartItemQuantityText }}"
                                    max="{{ $stock }}"
                                    aria-label="Quantity for {{ $product->name }}"
                                    title="Type a quantity then press Enter"
                                >

                                <button
                                    type="button"
                                    class="quantity-btn js-plus"
                                    title="Increase quantity"
                                >
                                    +
                                </button>

                            </div>

                            <!-- REMOVE PRODUCT -->
                            <button
                                type="button"
                                class="remove-product-button js-remove {{ $cartItem ? '' : 'is-hidden' }}"
                                title="Remove product"
                            >
                                <i class="fa-solid fa-trash"></i>
                            </button>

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

            <div class="cart-bottom {{ count($cart) > 0 ? '' : 'is-hidden' }}" id="cartBottom">

                <!-- TOTALS -->
                <div class="cart-summary">

                    <div class="cart-summary-item">

                        <div class="cart-total-label">
                            <i class="fa-solid fa-boxes-stacked"></i>
                            TOTAL QUANTITY
                        </div>

                        <div class="cart-total-value" id="cartQtyValue">
                            {{ \App\Support\DisplayFormat::quantity($cartQuantity) }}
                        </div>

                    </div>

                    <div class="cart-summary-item">

                        <div class="cart-total-label">
                            <i class="fa-solid fa-peso-sign"></i>
                            TOTAL AMOUNT
                        </div>

                        <div class="cart-total-value" id="cartTotalValue">
                            ₱{{ number_format((float) $total, 2) }}
                        </div>

                    </div>

                </div>

                <!-- CART ACTION BUTTONS -->
                <div class="cart-bottom-actions">

                    <!-- CLEAR CART -->
                    <button type="button" class="clear-cart-button" id="clearCartButton">
                        <i class="fa-solid fa-trash"></i>
                        Clear Cart
                    </button>

                    <!-- CHECKOUT (opens modal) -->
                    <button type="button" class="checkout-button" id="openCheckoutModal">
                        Proceed to Checkout
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                </div>

            </div>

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
    // ============================================================
    // MOBILE SIDEBAR
    // ============================================================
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

    // ============================================================
    // PRODUCT SEARCH
    // ============================================================
    const searchInput = document.getElementById('productSearch');
    const productRows = document.querySelectorAll('.product-row');
    const noResults = document.getElementById('noResults');
    const categoryButtons = document.querySelectorAll('.category-card');
    const categoryBrowser = document.getElementById('categoryBrowser');
    const categoryViewHeading = document.getElementById('categoryViewHeading');
    const selectedCategoryHeading = document.getElementById('selectedCategoryHeading');
    const backToCategories = document.getElementById('backToCategories');
    const productList = document.getElementById('productList');
    let selectedCategory = null;

    function searchProducts() {
        if (!selectedCategory) {
            noResults.style.display = 'none';
            return;
        }

        const searchValue = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        productRows.forEach(function (row) {
            const productText = row.dataset.search || '';
            const categoryMatches =
                selectedCategory === 'all'
                || row.dataset.categoryKey === selectedCategory;

            if (categoryMatches && productText.includes(searchValue)) {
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

    categoryButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            selectedCategory = button.dataset.categoryKey;
            const categoryName = button.dataset.categoryName || 'All Products';

            categoryButtons.forEach(function (categoryButton) {
                const active = categoryButton === button;
                categoryButton.classList.toggle('active', active);
                categoryButton.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            categoryBrowser.classList.add('is-hidden');
            categoryViewHeading.classList.remove('is-hidden');
            productList.classList.remove('is-hidden');
            selectedCategoryHeading.textContent = categoryName;
            searchProducts();
        });
    });

    backToCategories.addEventListener('click', function () {
        selectedCategory = null;
        searchInput.value = '';
        categoryBrowser.classList.remove('is-hidden');
        categoryViewHeading.classList.add('is-hidden');
        productList.classList.add('is-hidden');
        noResults.style.display = 'none';

        categoryButtons.forEach(function (categoryButton) {
            const active = categoryButton.dataset.categoryKey === 'all';
            categoryButton.classList.toggle('active', active);
            categoryButton.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        productRows.forEach(function (row) {
            row.style.display = 'flex';
        });
    });

    searchInput.addEventListener('input', searchProducts);

    // ============================================================
    // FAST CART (no page reload)
    // ============================================================
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const clearUrl = @json(route('sell.cart.clear'));

        const cartBottom = document.getElementById('cartBottom');
        const cartQtyValue = document.getElementById('cartQtyValue');
        const cartTotalValue = document.getElementById('cartTotalValue');
        const liveAlert = document.getElementById('liveAlert');
        const checkoutButton = document.getElementById('openCheckoutModal');
        const clearButton = document.getElementById('clearCartButton');

        // The checkout modal is rendered by the server, so if the cart
        // changed here (or the cart was empty at page load) we reload
        // the page once when the user presses "Proceed to Checkout".
        let needsReload = @json(count($cart) === 0);

        const pesoFormat = new Intl.NumberFormat('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        const DEBOUNCE_MS = 350;
        let alertTimer = null;

        // ---------- helpers ----------

        const quantityDisplayFormat = new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });

        function fmtQty(n) {
            n = Number(n) || 0;
            return String(parseFloat(n.toFixed(2)));
        }

        function fmtQtyDisplay(n) {
            return quantityDisplayFormat.format(Number(n) || 0);
        }

        function showAlert(type, message) {
            clearTimeout(alertTimer);

            liveAlert.innerHTML = '';

            const box = document.createElement('div');
            box.className = 'alert ' + (type === 'error' ? 'alert-error' : 'alert-success');
            box.textContent = message;
            liveAlert.appendChild(box);

            alertTimer = setTimeout(function () {
                liveAlert.innerHTML = '';
            }, 2800);
        }

        async function api(url, method, body) {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body ? JSON.stringify(body) : undefined,
                credentials: 'same-origin'
            });

            // Session / CSRF expired
            if (response.status === 401 || response.status === 419) {
                window.location.reload();
                throw new Error('Session expired. Reloading...');
            }

            let data = {};

            try {
                data = await response.json();
            } catch (e) {
                data = {};
            }

            if (!response.ok) {
                let message = data.message || 'Something went wrong. Please try again.';

                if (data.errors) {
                    const first = Object.values(data.errors)[0];
                    if (first && first[0]) {
                        message = first[0];
                    }
                }

                throw new Error(message);
            }

            return data;
        }

        // ---------- rendering ----------

        function renderRow(row) {
            const qty = parseFloat(row.dataset.qty) || 0;
            const stock = parseFloat(row.dataset.stock) || 0;

            const addBtn = row.querySelector('.js-add');
            const qtyWrap = row.querySelector('.js-qty-wrap');
            const removeBtn = row.querySelector('.js-remove');
            const input = row.querySelector('.js-qty-input');
            const minusBtn = row.querySelector('.js-minus');
            const plusBtn = row.querySelector('.js-plus');
            const nameQty = row.querySelector('.name-qty');

            const inCart = qty > 0;

            addBtn.classList.toggle('is-hidden', inCart);
            qtyWrap.classList.toggle('is-hidden', !inCart);
            removeBtn.classList.toggle('is-hidden', !inCart);

            if (document.activeElement !== input) {
                input.value = inCart ? fmtQty(qty) : '';
            }

            nameQty.textContent = inCart ? fmtQty(qty) + ' ' : '';

            minusBtn.disabled = qty <= 1;
            plusBtn.disabled = qty >= stock;
        }

        function renderSummary(serverTotals) {
            let totalQty = 0;
            let totalAmount = 0;
            let count = 0;

            productRows.forEach(function (row) {
                const qty = parseFloat(row.dataset.qty) || 0;
                const price = parseFloat(row.dataset.price) || 0;

                if (qty > 0) {
                    count++;
                    totalQty += qty;
                    totalAmount += qty * price;
                }
            });

            if (serverTotals && typeof serverTotals.total !== 'undefined') {
                totalQty = parseFloat(serverTotals.cartQuantity) || 0;
                totalAmount = parseFloat(serverTotals.total) || 0;
                count = parseInt(serverTotals.cartCount, 10) || 0;
            }

            cartQtyValue.textContent = fmtQtyDisplay(totalQty);
            cartTotalValue.textContent = '₱' + pesoFormat.format(totalAmount);
            cartBottom.classList.toggle('is-hidden', count === 0);
        }

        function render(row) {
            renderRow(row);
            renderSummary();
        }

        // ---------- cart actions ----------

        // Change quantity (from + / - / typing)
        function setQty(row, requested, immediate) {
            const stock = parseFloat(row.dataset.stock) || 0;
            const current = parseFloat(row.dataset.qty) || 0;
            const unit = ' available';

            let qty = parseFloat(requested);

            if (isNaN(qty) || qty < 1) {
                showAlert('error', 'Minimum quantity is 1. Use the trash button to remove the product.');
                renderRow(row);
                return;
            }

            if (qty > stock) {
                qty = stock;
                showAlert('error', 'Only ' + fmtQty(stock) + unit + ' for ' + row.dataset.name + '.');
            }

            if (qty === current) {
                renderRow(row);
                return;
            }

            row.dataset.qty = qty;
            needsReload = true;
            render(row);

            clearTimeout(row._timer);
            row._timer = setTimeout(function () {
                sendUpdate(row);
            }, immediate ? 0 : DEBOUNCE_MS);
        }

        async function sendUpdate(row) {
            const sentQty = parseFloat(row.dataset.qty) || 0;

            if (sentQty <= 0) {
                return;
            }

            try {
                const data = await api(row.dataset.updateUrl, 'PATCH', { quantity: sentQty });

                row.dataset.serverQty = data.quantity;

                // Only apply server totals if the user has not changed it again meanwhile
                if ((parseFloat(row.dataset.qty) || 0) === sentQty) {
                    renderSummary(data);
                }
            } catch (error) {
                if ((parseFloat(row.dataset.qty) || 0) === sentQty) {
                    row.dataset.qty = row.dataset.serverQty;
                    render(row);
                }

                showAlert('error', error.message);
            }
        }

        async function addToCart(row) {
            const stock = parseFloat(row.dataset.stock) || 0;

            if (stock <= 0) {
                return;
            }

            // Optimistic update
            clearTimeout(row._timer);
            row.dataset.qty = 1;
            needsReload = true;
            render(row);

            try {
                const data = await api(row.dataset.addUrl, 'POST', { quantity: 1, mode: 'item' });

                row.dataset.serverQty = data.quantity;
                renderSummary(data);
            } catch (error) {
                row.dataset.qty = row.dataset.serverQty;
                render(row);
                showAlert('error', error.message);
            }
        }

        async function removeFromCart(row) {
            if (!confirm('Remove this product from the sale?')) {
                return;
            }

            const previousQty = row.dataset.qty;

            clearTimeout(row._timer);
            row.dataset.qty = 0;
            needsReload = true;
            render(row);

            try {
                const data = await api(row.dataset.removeUrl, 'DELETE');

                row.dataset.serverQty = 0;
                renderSummary(data);
            } catch (error) {
                row.dataset.qty = previousQty;
                render(row);
                showAlert('error', error.message);
            }
        }

        async function clearCart() {
            if (!confirm('Are you sure you want to clear the cart?')) {
                return;
            }

            const backup = [];

            productRows.forEach(function (row) {
                clearTimeout(row._timer);
                backup.push([row, row.dataset.qty]);
                row.dataset.qty = 0;
                renderRow(row);
            });

            needsReload = true;
            renderSummary();

            try {
                const data = await api(clearUrl, 'DELETE');

                productRows.forEach(function (row) {
                    row.dataset.serverQty = 0;
                });

                renderSummary(data);
                showAlert('success', data.message || 'Cart cleared successfully.');
            } catch (error) {
                backup.forEach(function (item) {
                    item[0].dataset.qty = item[1];
                    renderRow(item[0]);
                });

                renderSummary();
                showAlert('error', error.message);
            }
        }

        // ---------- events ----------

        productRows.forEach(function (row) {
            const input = row.querySelector('.js-qty-input');

            row.querySelector('.js-add').addEventListener('click', function () {
                addToCart(row);
            });

            row.querySelector('.js-minus').addEventListener('click', function () {
                setQty(row, (parseFloat(row.dataset.qty) || 0) - 1, false);
            });

            row.querySelector('.js-plus').addEventListener('click', function () {
                setQty(row, (parseFloat(row.dataset.qty) || 0) + 1, false);
            });

            row.querySelector('.js-remove').addEventListener('click', function () {
                removeFromCart(row);
            });

            // Only allow numbers and one decimal point while typing
            input.addEventListener('input', function () {
                let value = input.value.replace(/[^0-9.]/g, '');
                const firstDot = value.indexOf('.');

                if (firstDot !== -1) {
                    value = value.slice(0, firstDot + 1) + value.slice(firstDot + 1).replace(/\./g, '');
                }

                if (value !== input.value) {
                    input.value = value;
                }
            });

            input.addEventListener('focus', function () {
                input.select();
            });

            // Enter key applies the typed quantity
            input.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    input.blur();
                }

                if (event.key === 'Escape') {
                    input.value = fmtQty(row.dataset.qty);
                    input.blur();
                }
            });

            // Blur / change applies the typed quantity
            input.addEventListener('change', function () {
                setQty(row, input.value, true);
            });

            input.addEventListener('blur', function () {
                renderRow(row);
            });

            renderRow(row);
        });

        clearButton.addEventListener('click', clearCart);

        // Checkout: reload once if the cart changed so the modal is up to date,
        // then open the modal automatically.
        checkoutButton.addEventListener('click', function (event) {
            if (needsReload) {
                event.preventDefault();
                event.stopImmediatePropagation();

                try {
                    sessionStorage.setItem('openCheckoutAfterReload', '1');
                } catch (e) {}

                window.location.reload();
            }
        }, true);

        window.addEventListener('load', function () {
            let shouldOpen = false;

            try {
                shouldOpen = sessionStorage.getItem('openCheckoutAfterReload') === '1';
                sessionStorage.removeItem('openCheckoutAfterReload');
            } catch (e) {}

            if (shouldOpen && !cartBottom.classList.contains('is-hidden')) {
                setTimeout(function () {
                    checkoutButton.click();
                }, 60);
            }
        });

        renderSummary();
    })();
</script>

</body>
</html>