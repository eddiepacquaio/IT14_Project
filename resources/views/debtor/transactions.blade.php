
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Transactions | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --navy: #172943;
            --navy2: #233d5d;
            --gold: #d5aa48;
            --bg: #f4f6fa;
            --muted: #8995a4;
            --border: #edf0f4;
            --green: #219653;
            --red: #d64545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--navy);
            min-height: 100vh;
            overflow-x: hidden;
        }

        a, button {
            -webkit-tap-highlight-color: transparent;
        }

        button:focus-visible,
        a:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 2px solid var(--gold);
            outline-offset: 3px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
            border-radius: 11px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .brand-name span {
            color: var(--gold);
        }

        .app-header {
            max-width: 650px;
            margin: auto;
            padding: 16px 20px 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .avatar, .icon-button {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
        }

        .avatar {
            background: linear-gradient(135deg, #fff5dc, #e6c46e);
            color: var(--navy);
        }

        .icon-button {
            border: 1px solid var(--border);
            background: white;
            color: var(--navy);
            cursor: pointer;
        }

        .icon-button:hover {
            background: #f1f4f8;
        }

        .main {
            width: 100%;
            max-width: 650px;
            margin: auto;
            padding: 5px 20px 110px;
        }

        .date-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            margin: 5px 0 15px;
        }

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #355779, #172943 80%);
            border-radius: 20px;
            padding: 24px 22px;
            color: white;
            margin-bottom: 22px;
            box-shadow: 0 12px 28px rgba(23,41,67,.15);
        }

        .welcome::before {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(213,170,72,.12);
            right: -65px;
            top: -95px;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(213,170,72,.17);
            border: 1px solid rgba(213,170,72,.3);
            color: #f1d48d;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 13px;
        }

        .welcome h1 {
            font-size: 25px;
            font-weight: 900;
            line-height: 1.4;
        }

        .welcome h1 span {
            color: var(--gold);
        }

        .welcome p {
            color: #c7d3df;
            font-size: 11px;
            line-height: 1.8;
            margin-top: 8px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 13px;
        }

        .section-heading h2 {
            font-size: 16px;
            font-weight: 900;
        }

        .section-heading p {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        .account-tag {
            background: #fff8e8;
            color: #a47b25;
            border: 1px solid #f1e3c1;
            padding: 7px 9px;
            border-radius: 9px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
            margin-bottom: 20px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 16px 14px;
            box-shadow: 0 5px 18px rgba(23,41,67,.035);
            min-width: 0;
        }

        .summary-icon {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            margin-bottom: 12px;
        }

        .blue {
            background: #eaf1f9;
            color: #355779;
        }

        .gold {
            background: #fff5dc;
            color: #c39432;
        }

        .summary-label {
            color: var(--muted);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .summary-value {
            margin-top: 7px;
            font-size: 17px;
            font-weight: 900;
            overflow-wrap: anywhere;
        }

        .summary-description {
            color: #a2acb8;
            font-size: 8px;
            margin-top: 5px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 17px 15px;
            margin-bottom: 14px;
            box-shadow: 0 5px 18px rgba(23,41,67,.035);
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .panel-heading h3 {
            font-size: 13px;
            font-weight: 900;
        }

        .panel-heading i {
            color: var(--gold);
            font-size: 16px;
        }

        .filters {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 135px auto;
            gap: 8px;
            margin-bottom: 16px;
        }

        .filters input,
        .filters select {
            width: 100%;
            min-width: 0;
            height: 40px;
            border: 1px solid var(--border);
            background: #fbfcfe;
            border-radius: 10px;
            padding: 0 10px;
            color: var(--navy);
            font-size: 10px;
            outline: none;
        }

        .filters input:focus,
        .filters select:focus {
            border-color: var(--gold);
        }

        .filter-btn {
            height: 40px;
            padding: 0 13px;
            border: none;
            border-radius: 10px;
            background: var(--navy);
            color: white;
            font-size: 10px;
            font-weight: 800;
            cursor: pointer;
        }

        .filter-btn:hover {
            background: var(--navy2);
        }

        .clear-link {
            display: inline-block;
            color: #a47b25;
            font-size: 9px;
            font-weight: 700;
            text-decoration: none;
            margin-top: 10px;
        }

        .clear-link:hover {
            text-decoration: underline;
        }

        .transaction-list {
            display: flex;
            flex-direction: column;
        }

        .transaction-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 0;
            border-bottom: 1px solid #f0f2f5;
        }

        .transaction-item:last-child {
            border-bottom: none;
        }

        .transaction-icon {
            width: 39px;
            height: 39px;
            min-width: 39px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #eaf1f9;
            color: #355779;
        }

        .transaction-info {
            flex: 1;
            min-width: 0;
        }

        .transaction-info h4 {
            font-size: 10px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .transaction-info p {
            font-size: 8px;
            color: var(--muted);
            margin-top: 5px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .transaction-amount {
            text-align: right;
            font-size: 11px;
            font-weight: 900;
            white-space: nowrap;
        }

        .transaction-type {
            display: inline-block;
            margin-top: 5px;
            padding: 4px 7px;
            border-radius: 20px;
            background: #eaf8ef;
            color: var(--green);
            font-size: 7px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .empty-state {
            text-align: center;
            padding: 35px 12px;
        }

        .empty-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 13px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            background: #fff8e8;
            color: #c39432;
            font-size: 20px;
        }

        .empty-state h4 {
            font-size: 12px;
            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 9px;
            line-height: 1.8;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
            font-size: 9px;
            color: var(--muted);
        }

        .pagination-links {
            display: flex;
            gap: 5px;
        }

        .pagination-links a,
        .pagination-links span {
            display: inline-block;
            padding: 8px 10px;
            border-radius: 8px;
            background: #f1f4f8;
            color: var(--navy);
            text-decoration: none;
            font-weight: 800;
        }

        .pagination-links a:hover {
            background: var(--navy);
            color: white;
        }

        .pagination-links span[aria-current="page"] {
            background: var(--navy);
            color: white;
        }

        .pagination-links span[aria-disabled="true"] {
            opacity: .4;
        }

        .footer {
            text-align: center;
            padding: 14px 0 5px;
            color: #a1aab5;
            font-size: 8px;
            line-height: 1.8;
        }

        .footer span {
            color: #b28a36;
            font-weight: 800;
        }

        /* SIDEBAR */

        .overlay {
            position: fixed;
            inset: 0;
            z-index: 1000;
            background: rgba(10,20,35,.55);
            opacity: 0;
            visibility: hidden;
            transition: .25s;
        }

        .overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .sidebar {
            position: fixed;
            z-index: 1001;
            top: 0;
            right: 0;
            width: min(290px, 85vw);
            height: 100%;
            background: linear-gradient(180deg, #172943, #102035);
            color: white;
            padding: 22px 18px;
            transform: translateX(105%);
            transition: transform .3s ease;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .sidebar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 27px;
        }

        .sidebar .brand-name {
            color: white;
        }

        .sidebar .brand-logo {
            background: white;
            padding: 3px;
        }

        .close-menu {
            width: 35px;
            height: 35px;
            border: 1px solid rgba(255,255,255,.12);
            background: rgba(255,255,255,.08);
            color: white;
            border-radius: 10px;
            cursor: pointer;
        }

        .menu-label {
            color: #8292a7;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.4px;
            margin: 10px 0 12px;
        }

        .menu-links {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            color: #bdc9d7;
            text-decoration: none;
            border-radius: 11px;
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
        }

        .menu-links a:hover {
            background: rgba(255,255,255,.08);
        }

        .menu-links a i {
            width: 19px;
            text-align: center;
        }

        .menu-links a.active {
            background: linear-gradient(135deg, #d5aa48, #bd9132);
            color: var(--navy);
        }

        .menu-bottom {
            margin-top: auto;
        }

        .help-card {
            padding: 14px;
            margin: 18px 0;
            border: 1px solid rgba(255,255,255,.1);
            background: rgba(255,255,255,.07);
            border-radius: 13px;
        }

        .help-card i {
            color: var(--gold);
            margin-bottom: 8px;
        }

        .help-card h4 {
            font-size: 11px;
            margin-bottom: 6px;
        }

        .help-card p {
            color: #a9b7c8;
            font-size: 9px;
            line-height: 1.7;
        }

        .logout-form {
            width: 100%;
        }

        .logout-btn {
            width: 100%;
            padding: 13px;
            border: 1px solid rgba(214,69,69,.2);
            border-radius: 11px;
            background: rgba(214,69,69,.13);
            color: #ffaaaa;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(214,69,69,.25);
        }

        /* MOBILE NAV */

        .bottom-nav {
            position: fixed;
            z-index: 900;
            bottom: 0;
            left: 0;
            right: 0;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            padding: 9px 7px calc(9px + env(safe-area-inset-bottom));
            background: rgba(255,255,255,.97);
            border-top: 1px solid var(--border);
            box-shadow: 0 -5px 20px rgba(23,41,67,.07);
            backdrop-filter: blur(15px);
        }

        .bottom-nav a,
        .bottom-nav button {
            border: 0;
            background: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            color: #94a0ae;
            text-decoration: none;
            font-size: 8px;
            font-weight: 700;
            cursor: pointer;
            min-height: 42px;
        }

        .bottom-nav a:hover,
        .bottom-nav button:hover {
            color: #bd9132;
        }

        .bottom-nav i {
            font-size: 16px;
        }

        .bottom-nav .active {
            color: #bd9132;
        }

        body.menu-open {
            overflow: hidden;
        }

        @media (max-width: 768px) {
            .app-header, .main {
                width: 100%;
                max-width: 480px;
            }

            .app-header {
                padding: 13px 15px 10px;
            }

            .brand-logo {
                width: 35px;
                height: 35px;
                border-radius: 9px;
            }

            .brand-name {
                font-size: 16px;
            }

            .avatar, .icon-button {
                width: 35px;
                height: 35px;
            }

            .main {
                padding: 5px 15px calc(90px + env(safe-area-inset-bottom));
            }

            .welcome {
                padding: 20px 17px;
                border-radius: 17px;
            }

            .welcome h1 {
                font-size: 21px;
            }

            .filters {
                grid-template-columns: 1fr 1fr;
            }

            .filters input {
                grid-column: 1 / -1;
            }

            .filter-btn {
                width: 100%;
            }

            .sidebar {
                width: min(280px, 85vw);
            }
        }

        @media (max-width: 360px) {
            .app-header {
                padding-left: 12px;
                padding-right: 12px;
            }

            .main {
                padding-left: 12px;
                padding-right: 12px;
            }

            .summary-value {
                font-size: 14px;
            }

            .transaction-amount {
                font-size: 9px;
            }
        }

        @media (min-width: 769px) {
            .bottom-nav {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="overlay" id="overlay"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar" aria-hidden="true">

        <div class="sidebar-top">
            <div class="brand">
                <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo" class="brand-logo">
                <div class="brand-name">Track<span>&</span>Tally</div>
            </div>

            <button class="close-menu" type="button" id="closeMenu" aria-label="Close menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="menu-label">MAIN MENU</div>

        <nav class="menu-links">
            <a href="{{ route('debtor.dashboard') }}">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <a href="{{ route('debtor.debts') }}">
                <i class="fa-solid fa-wallet"></i> My Debts
            </a>

            <a href="{{ route('debtor.transactions') }}" class="active" aria-current="page">
                <i class="fa-solid fa-receipt"></i> Transactions
            </a>

            {{-- Temporary: Payment History currently opens the Transactions page. --}}
            <a href="{{ route('debtor.transactions') }}">
                <i class="fa-solid fa-clock-rotate-left"></i> Payment History
            </a>

            {{-- Notifications page has not been connected yet. --}}
            <a href="{{ route('debtor.dashboard') }}">
                <i class="fa-solid fa-bell"></i> Notifications
            </a>
        </nav>

        <div class="menu-label">ACCOUNT</div>

        <nav class="menu-links">
            {{-- Temporary: Profile opens the dashboard until a profile route exists. --}}
            <a href="{{ route('debtor.dashboard') }}">
                <i class="fa-solid fa-user"></i> My Profile
            </a>
        </nav>

        <div class="menu-bottom">
            <div class="help-card">
                <i class="fa-solid fa-circle-question"></i>
                <h4>Need Assistance?</h4>
                <p>Contact your store owner if you have questions about your account or payments.</p>
            </div>

            <form method="POST" action="{{ route('debtor.logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    &nbsp; Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- HEADER -->
    <header class="app-header">
        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo" class="brand-logo">
            <div class="brand-name">Track<span>&</span>Tally</div>
        </div>

        <div class="header-actions">
            <div class="avatar">
                <i class="fa-solid fa-user"></i>
            </div>

            <button class="icon-button" type="button" id="openMenu" aria-label="Open menu" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <main class="main">

        <div class="date-label">
            <i class="fa-regular fa-calendar"></i>
            {{ now()->format('l, F d, Y') }}
        </div>

        <!-- WELCOME -->
        <section class="welcome">
            <div class="welcome-content">
                <div class="welcome-tag">
                    <i class="fa-solid fa-receipt"></i>
                    TRANSACTION RECORDS
                </div>

                <h1>Your <span>Transactions</span></h1>

                <p>
                    Hello, {{ $debtor->full_name }}! View your transaction
                    records and check your account activity here.
                </p>
            </div>
        </section>

        <!-- SUMMARY -->
        <div class="section-heading">
            <div>
                <h2>Transaction Overview</h2>
                <p>Your account transaction summary.</p>
            </div>

            <div class="account-tag">
                <i class="fa-solid fa-shield-halved"></i>
                MY ACCOUNT
            </div>
        </div>

        <section class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon blue">
                    <i class="fa-solid fa-receipt"></i>
                </div>

                <div class="summary-label">TOTAL TRANSACTIONS</div>

                <div class="summary-value">
                    {{ number_format($allTransactionsCount) }}
                </div>

                <div class="summary-description">All recorded transactions</div>
            </div>

            <div class="summary-card">
                <div class="summary-icon gold">
                    <i class="fa-solid fa-peso-sign"></i>
                </div>

                <div class="summary-label">TOTAL AMOUNT</div>

                <div class="summary-value">
                    ₱{{ number_format($allTransactionsAmount, 2) }}
                </div>

                <div class="summary-description">Combined transaction amounts</div>
            </div>

        </section>

        <!-- TRANSACTION LIST -->
        <section class="panel">

            <div class="panel-heading">
                <div>
                    <h3>All Transactions</h3>
                    <p style="font-size:9px;color:#8995a4;margin-top:5px;">
                        Search and filter your records.
                    </p>
                </div>

                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>

            @if($tableUnavailable)

                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fa-solid fa-database"></i>
                    </div>

                    <h4>Transaction records are not available</h4>

                    <p>
                        The transactions table or debtor reference column
                        has not been created in the database yet.
                    </p>
                </div>

            @else

                <form method="GET" action="{{ route('debtor.transactions') }}" class="filters" id="filterForm">

                    <input
                        type="search"
                        name="search"
                        id="transactionSearch"
                        placeholder="Search transactions..."
                        value="{{ request('search') }}"
                        aria-label="Search transactions"
                    >

                    <select name="type" id="transactionType" aria-label="Filter by transaction type">
                        <option value="">All Types</option>

                        @foreach($transactionTypes as $type)
                            <option
                                value="{{ $type }}"
                                {{ request('type') == $type ? 'selected' : '' }}
                            >
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="filter-btn">
                        <i class="fa-solid fa-filter"></i>
                        Filter
                    </button>

                </form>

                @if(request()->filled('search') || request()->filled('type'))
                    <a href="{{ route('debtor.transactions') }}" class="clear-link">
                        <i class="fa-solid fa-xmark"></i> Clear filters
                    </a>
                @endif

                <div class="transaction-list">

                    @forelse($transactions as $transaction)

                        <div class="transaction-item">

                            <div class="transaction-icon">
                                @php
                                    $type = strtolower($transaction->type ?? 'transaction');

                                    $icon = str_contains($type, 'payment')
                                        ? 'fa-money-bill-wave'
                                        : (str_contains($type, 'credit')
                                            ? 'fa-credit-card'
                                            : 'fa-receipt');
                                @endphp

                                <i class="fa-solid {{ $icon }}"></i>
                            </div>

                            <div class="transaction-info">

                                <h4>
                                    {{ $transaction->description ?: ucfirst($transaction->type ?? 'Transaction') }}
                                </h4>

                                <p>
                                    @if(!empty($transaction->created_at))
                                        {{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y • h:i A') }}
                                    @else
                                        Date not available
                                    @endif

                                    @if(!empty($transaction->payment_method))
                                        <br>Payment: {{ $transaction->payment_method }}
                                    @endif

                                    @if(!empty($transaction->payment_reference))
                                        <br>Reference: {{ $transaction->payment_reference }}
                                    @endif

                                    @if(!empty($transaction->quantity))
                                        <br>Quantity: {{ $transaction->quantity }}
                                    @endif
                                </p>

                                <span class="transaction-type">
                                    {{ $transaction->type ?? 'Transaction' }}
                                </span>

                            </div>

                            <div class="transaction-amount">
                                ₱{{ number_format((float)($transaction->amount ?? 0), 2) }}
                            </div>

                        </div>

                    @empty

                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>

                            <h4>No Transactions Found</h4>

                            <p>
                                No transaction records match your search.
                                Your transactions will appear here once recorded.
                            </p>
                        </div>

                    @endforelse

                </div>

                @if($transactions instanceof \Illuminate\Contracts\Pagination\Paginator && $transactions->hasPages())
                    <div class="pagination">
                        <span>
                            Page {{ $transactions->currentPage() }}
                            of {{ $transactions->lastPage() }}
                        </span>

                        <div class="pagination-links">
                            @if($transactions->previousPageUrl())
                                <a href="{{ $transactions->previousPageUrl() }}" aria-label="Previous page">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </a>
                            @else
                                <span aria-disabled="true">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </span>
                            @endif

                            @if($transactions->nextPageUrl())
                                <a href="{{ $transactions->nextPageUrl() }}" aria-label="Next page">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                            @else
                                <span aria-disabled="true">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

            @endif

        </section>

        <footer class="footer">
            © {{ date('Y') }} <span>Track&Tally</span>. All rights reserved.
            <br>
            Debtor Portal
            <i class="fa-solid fa-shield-halved" style="color:#d5aa48;"></i>
        </footer>

    </main>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="bottom-nav">

        <a href="{{ route('debtor.dashboard') }}">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>

        <a href="{{ route('debtor.debts') }}">
            <i class="fa-solid fa-wallet"></i>
            <span>Debts</span>
        </a>

        <a href="{{ route('debtor.transactions') }}" class="active" aria-current="page">
            <i class="fa-solid fa-receipt"></i>
            <span>Transactions</span>
        </a>

        <button type="button" id="openMenuMobile" aria-label="Open more menu">
            <i class="fa-solid fa-bars"></i>
            <span>More</span>
        </button>

    </nav>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const openMenuButton = document.getElementById('openMenu');
            const openMenuMobileButton = document.getElementById('openMenuMobile');
            const closeMenuButton = document.getElementById('closeMenu');

            function openMenu() {
                sidebar.classList.add('show');
                overlay.classList.add('show');
                document.body.classList.add('menu-open');

                sidebar.setAttribute('aria-hidden', 'false');

                if (openMenuButton) {
                    openMenuButton.setAttribute('aria-expanded', 'true');
                }
            }

            function closeMenu() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                document.body.classList.remove('menu-open');

                sidebar.setAttribute('aria-hidden', 'true');

                if (openMenuButton) {
                    openMenuButton.setAttribute('aria-expanded', 'false');
                }
            }

            function toggleMenu() {
                if (sidebar.classList.contains('show')) {
                    closeMenu();
                } else {
                    openMenu();
                }
            }

            if (openMenuButton) {
                openMenuButton.addEventListener('click', toggleMenu);
            }

            if (openMenuMobileButton) {
                openMenuMobileButton.addEventListener('click', toggleMenu);
            }

            if (closeMenuButton) {
                closeMenuButton.addEventListener('click', closeMenu);
            }

            if (overlay) {
                overlay.addEventListener('click', closeMenu);
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMenu();
                }
            });

            // Automatically submit the filter when the type changes.
            const typeSelect = document.getElementById('transactionType');
            const filterForm = document.getElementById('filterForm');

            if (typeSelect && filterForm) {
                typeSelect.addEventListener('change', function () {
                    filterForm.requestSubmit();
                });
            }
        });
    </script>

</body>
</html>
