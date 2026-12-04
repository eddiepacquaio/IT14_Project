
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Track & Tally account notifications">
    <title>Notifications | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --navy:#172943;
            --navy2:#233d5d;
            --gold:#d5aa48;
            --bg:#f4f6fa;
            --muted:#8995a4;
            --border:#edf0f4;
            --green:#219653;
            --red:#d64545;
            --blue:#3978b9;
        }

        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Inter',sans-serif;
        }

        body {
            background:var(--bg);
            color:var(--navy);
            min-height:100vh;
            overflow-x:hidden;
        }

        button,a {
            -webkit-tap-highlight-color:transparent;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:10px;
        }

        .brand-logo {
            width:42px;
            height:42px;
            object-fit:contain;
            border-radius:11px;
        }

        .brand-name {
            font-size:19px;
            font-weight:900;
            letter-spacing:-.7px;
        }

        .brand-name span {
            color:var(--gold);
        }

        .app-header {
            max-width:650px;
            margin:auto;
            padding:16px 20px 12px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .header-actions {
            display:flex;
            align-items:center;
            gap:9px;
        }

        .icon-button {
            width:40px;
            height:40px;
            border:1px solid var(--border);
            border-radius:12px;
            background:white;
            color:var(--navy);
            font-size:15px;
            cursor:pointer;
            display:grid;
            place-items:center;
        }

        .avatar {
            width:40px;
            height:40px;
            border-radius:13px;
            background:linear-gradient(135deg,#fff5dc,#e6c46e);
            display:grid;
            place-items:center;
            color:var(--navy);
        }

        .main {
            width:100%;
            max-width:650px;
            margin:auto;
            padding:5px 20px 110px;
        }

        .date-label {
            color:var(--muted);
            font-size:11px;
            font-weight:700;
            margin:5px 0 15px;
        }

        .welcome {
            position:relative;
            overflow:hidden;
            background:linear-gradient(135deg,#355779,#172943 80%);
            border-radius:20px;
            padding:25px 22px;
            color:white;
            margin-bottom:23px;
            box-shadow:0 12px 28px rgba(23,41,67,.15);
        }

        .welcome::before {
            content:"";
            position:absolute;
            width:190px;
            height:190px;
            border-radius:50%;
            background:rgba(213,170,72,.12);
            right:-65px;
            top:-95px;
        }

        .welcome-content {
            position:relative;
            z-index:2;
        }

        .welcome-tag {
            display:inline-flex;
            align-items:center;
            gap:7px;
            background:rgba(213,170,72,.17);
            border:1px solid rgba(213,170,72,.3);
            color:#f1d48d;
            padding:7px 11px;
            border-radius:30px;
            font-size:9px;
            font-weight:800;
            letter-spacing:1px;
            margin-bottom:14px;
        }

        .welcome h1 {
            font-size:clamp(21px,6vw,27px);
            font-weight:900;
            line-height:1.35;
        }

        .welcome h1 span {
            color:var(--gold);
        }

        .welcome p {
            color:#c7d3df;
            font-size:11px;
            line-height:1.8;
            margin-top:9px;
            max-width:400px;
        }

        .welcome-contact {
            display:inline-flex;
            align-items:center;
            gap:8px;
            color:#f1d48d;
            font-size:11px;
            font-weight:700;
            margin-top:15px;
        }

        .section-heading {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            margin-bottom:13px;
        }

        .section-heading h2 {
            font-size:16px;
            font-weight:900;
        }

        .section-heading p {
            font-size:10px;
            color:var(--muted);
            margin-top:5px;
        }

        .account-tag {
            background:#fff8e8;
            color:#a47b25;
            border:1px solid #f1e3c1;
            padding:7px 9px;
            border-radius:9px;
            font-size:9px;
            font-weight:800;
            white-space:nowrap;
        }

        .info-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:11px;
            margin-bottom:22px;
        }

        .info-card {
            min-width:0;
            background:white;
            border:1px solid var(--border);
            border-radius:15px;
            padding:15px 13px;
            box-shadow:0 5px 18px rgba(23,41,67,.035);
        }

        .info-icon {
            width:35px;
            height:35px;
            display:grid;
            place-items:center;
            border-radius:11px;
            margin-bottom:12px;
            font-size:14px;
        }

        .blue {
            background:#eaf1f9;
            color:#355779;
        }

        .gold {
            background:#fff5dc;
            color:#c39432;
        }

        .green {
            background:#e8f7ef;
            color:var(--green);
        }

        .info-label {
            color:var(--muted);
            font-size:8px;
            font-weight:800;
            letter-spacing:.4px;
        }

        .info-value {
            margin-top:7px;
            font-size:20px;
            font-weight:900;
        }

        .info-description {
            color:#a2acb8;
            font-size:8px;
            line-height:1.6;
            margin-top:5px;
        }

        .panel {
            background:white;
            border:1px solid var(--border);
            border-radius:16px;
            padding:17px 15px;
            margin-bottom:13px;
            box-shadow:0 5px 18px rgba(23,41,67,.035);
        }

        .panel-heading {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            margin-bottom:15px;
        }

        .panel-heading h3 {
            font-size:13px;
            font-weight:900;
        }

        .panel-heading p {
            color:var(--muted);
            font-size:9px;
            margin-top:5px;
            line-height:1.6;
        }

        .panel-heading > i {
            color:var(--gold);
            font-size:16px;
        }

        .unread-badge {
            background:#fff1ef;
            color:var(--red);
            border:1px solid #f8d9d5;
            padding:7px 10px;
            border-radius:20px;
            font-size:9px;
            font-weight:800;
            white-space:nowrap;
        }

        .filter-container {
            display:flex;
            align-items:center;
            gap:7px;
            overflow-x:auto;
            padding-bottom:12px;
            margin-bottom:7px;
            scrollbar-width:none;
        }

        .filter-container::-webkit-scrollbar {
            display:none;
        }

        .filter-btn {
            border:1px solid var(--border);
            background:#fff;
            color:#8491a1;
            border-radius:30px;
            padding:9px 13px;
            font-size:9px;
            font-weight:800;
            cursor:pointer;
            white-space:nowrap;
            transition:.2s;
        }

        .filter-btn.active {
            background:var(--navy);
            border-color:var(--navy);
            color:white;
            box-shadow:0 4px 10px rgba(23,41,67,.13);
        }

        .mark-read {
            border:none;
            background:transparent;
            color:#b58b35;
            font-size:9px;
            font-weight:800;
            cursor:pointer;
            white-space:nowrap;
        }

        .notice-list {
            display:flex;
            flex-direction:column;
        }

        .notice {
            position:relative;
            display:flex;
            align-items:flex-start;
            gap:12px;
            padding:16px 10px;
            border-bottom:1px solid #f0f2f5;
            border-radius:10px;
            transition:background .2s;
        }

        .notice:last-child {
            border-bottom:none;
        }

        .notice:hover {
            background:#fafbfd;
        }

        .notice.unread {
            background:#fffcf4;
        }

        .notice.flagged {
            border-left:3px solid var(--gold);
            background:#fffdf7;
        }

        .notice-icon {
            width:42px;
            height:42px;
            flex-shrink:0;
            border-radius:13px;
            display:grid;
            place-items:center;
            font-size:15px;
        }

        .gold-bg {
            background:#fff5dc;
            color:#bd9132;
        }

        .green-bg {
            background:#e8f7ef;
            color:var(--green);
        }

        .blue-bg {
            background:#eaf1f9;
            color:#355779;
        }

        .red-bg {
            background:#fff0ef;
            color:var(--red);
        }

        .notice-content {
            flex:1;
            min-width:0;
        }

        .notice-top {
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:7px;
        }

        .notice-content h4 {
            font-size:11px;
            line-height:1.5;
            font-weight:800;
            color:var(--navy);
        }

        .notice-content p {
            color:#8491a1;
            font-size:9px;
            line-height:1.8;
            margin-top:6px;
        }

        .notice-time {
            display:flex;
            flex-wrap:wrap;
            align-items:center;
            gap:6px;
            color:#a1aab5;
            font-size:8px;
            margin-top:9px;
        }

        .notice-time a {
            color:#b58b35;
            text-decoration:none;
            font-weight:800;
        }

        .unread-dot {
            width:7px;
            height:7px;
            min-width:7px;
            border-radius:50%;
            background:var(--gold);
            margin-top:5px;
        }

        .notice.read .unread-dot {
            visibility:hidden;
        }

        .notice-category {
            display:inline-flex;
            align-items:center;
            gap:5px;
            padding:5px 8px;
            border-radius:20px;
            font-size:7px;
            font-weight:800;
            margin-top:8px;
            background:#f1f5f9;
            color:#65758a;
        }

        .notice-actions {
            display:flex;
            flex-wrap:wrap;
            gap:7px;
            margin-top:10px;
        }

        .notice-action-form {
            display:inline-flex;
        }

        .notice-action-btn {
            border:1px solid #e8ecf1;
            background:white;
            color:#7b8795;
            border-radius:7px;
            padding:6px 9px;
            font-size:8px;
            font-weight:800;
            cursor:pointer;
            transition:.2s;
        }

        .notice-action-btn:hover {
            border-color:var(--gold);
            color:#a47b25;
        }

        .notice-action-btn.flag-active {
            color:#a47b25;
            background:#fff8e8;
            border-color:#f1e3c1;
        }

        .empty-state {
            display:none;
            text-align:center;
            padding:35px 15px;
        }

        .empty-state i {
            font-size:30px;
            color:#d5aa48;
            margin-bottom:13px;
        }

        .empty-state h4 {
            font-size:12px;
            margin-bottom:7px;
        }

        .empty-state p {
            font-size:9px;
            color:var(--muted);
            line-height:1.8;
        }

        .account-row {
            display:flex;
            align-items:center;
            gap:12px;
            padding:12px 0;
            border-bottom:1px solid #f0f2f5;
        }

        .account-row:last-child {
            border-bottom:none;
        }

        .row-icon {
            width:35px;
            height:35px;
            flex-shrink:0;
            border-radius:10px;
            background:#fff5dc;
            color:#bd9132;
            display:grid;
            place-items:center;
        }

        .row-info h4 {
            font-size:10px;
            font-weight:800;
        }

        .row-info p {
            font-size:8px;
            color:var(--muted);
            margin-top:4px;
            line-height:1.6;
        }

        .footer {
            text-align:center;
            padding:14px 0 5px;
            color:#a1aab5;
            font-size:8px;
            line-height:1.8;
        }

        .footer span {
            color:#b28a36;
            font-weight:800;
        }

        .flash-message {
            padding:12px 14px;
            margin-bottom:15px;
            border-radius:10px;
            font-size:10px;
            font-weight:700;
        }

        .flash-success {
            color:#176b3a;
            background:#e8f7ef;
            border:1px solid #c9ebd7;
        }

        .flash-error {
            color:#a52d2d;
            background:#fff0ef;
            border:1px solid #f5d0cc;
        }

        /* MENU */

        .overlay {
            position:fixed;
            inset:0;
            z-index:1000;
            background:rgba(10,20,35,.55);
            opacity:0;
            visibility:hidden;
            transition:.25s;
        }

        .overlay.show {
            opacity:1;
            visibility:visible;
        }

        .sidebar {
            position:fixed;
            z-index:1001;
            top:0;
            right:0;
            width:min(290px,85vw);
            height:100%;
            background:linear-gradient(180deg,#172943,#102035);
            color:white;
            padding:22px 18px;
            transform:translateX(105%);
            transition:transform .3s ease;
            display:flex;
            flex-direction:column;
            overflow-y:auto;
        }

        .sidebar.show {
            transform:translateX(0);
        }

        .sidebar-top {
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:27px;
        }

        .sidebar .brand-name {
            color:white;
        }

        .sidebar .brand-logo {
            background:white;
            padding:3px;
        }

        .close-menu {
            width:35px;
            height:35px;
            border:1px solid rgba(255,255,255,.12);
            background:rgba(255,255,255,.08);
            color:white;
            border-radius:10px;
            cursor:pointer;
        }

        .menu-label {
            color:#8292a7;
            font-size:9px;
            font-weight:800;
            letter-spacing:1.4px;
            margin:10px 0 12px;
        }

        .menu-links {
            display:flex;
            flex-direction:column;
            gap:6px;
        }

        .menu-links a {
            display:flex;
            align-items:center;
            gap:12px;
            padding:13px;
            color:#bdc9d7;
            text-decoration:none;
            border-radius:11px;
            font-size:11px;
            font-weight:600;
            transition:.2s;
        }

        .menu-links a i {
            width:19px;
            text-align:center;
        }

        .menu-links a:hover {
            background:rgba(255,255,255,.08);
        }

        .menu-links a.active {
            background:linear-gradient(135deg,#d5aa48,#bd9132);
            color:var(--navy);
        }

        .menu-bottom {
            margin-top:auto;
        }

        .help-card {
            padding:14px;
            margin:18px 0;
            border:1px solid rgba(255,255,255,.1);
            background:rgba(255,255,255,.07);
            border-radius:13px;
        }

        .help-card i {
            color:var(--gold);
            margin-bottom:8px;
        }

        .help-card h4 {
            font-size:11px;
            margin-bottom:6px;
        }

        .help-card p {
            color:#a9b7c8;
            font-size:9px;
            line-height:1.7;
        }

        .logout-form {
            width:100%;
        }

        .logout-btn {
            width:100%;
            padding:13px;
            border:1px solid rgba(214,69,69,.2);
            border-radius:11px;
            background:rgba(214,69,69,.13);
            color:#ffaaaa;
            font-size:11px;
            font-weight:800;
            cursor:pointer;
        }

        .bottom-nav {
            position:fixed;
            z-index:900;
            bottom:0;
            left:0;
            right:0;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            padding:9px 7px calc(9px + env(safe-area-inset-bottom));
            background:rgba(255,255,255,.97);
            border-top:1px solid var(--border);
            box-shadow:0 -5px 20px rgba(23,41,67,.07);
            backdrop-filter:blur(15px);
        }

        .bottom-nav a,
        .bottom-nav button {
            border:0;
            background:none;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:4px;
            color:#94a0ae;
            text-decoration:none;
            font-size:8px;
            font-weight:700;
            cursor:pointer;
            min-height:42px;
        }

        .bottom-nav i {
            font-size:16px;
        }

        .bottom-nav .active {
            color:#bd9132;
        }

        body.menu-open {
            overflow:hidden;
        }

        @media(max-width:768px) {
            .app-header,.main {
                width:100%;
                max-width:480px;
            }

            .app-header {
                padding:13px 15px 10px;
            }

            .brand-logo {
                width:35px;
                height:35px;
                border-radius:9px;
            }

            .brand-name {
                font-size:16px;
            }

            .avatar,.icon-button {
                width:35px;
                height:35px;
            }

            .main {
                padding:5px 15px calc(90px + env(safe-area-inset-bottom));
            }

            .welcome {
                padding:20px 17px;
                border-radius:17px;
            }

            .welcome h1 {
                font-size:21px;
            }

            .welcome p,.welcome-contact {
                font-size:10px;
            }

            .section-heading h2 {
                font-size:14px;
            }

            .info-grid {
                gap:9px;
            }

            .info-card {
                padding:13px 11px;
            }

            .panel {
                padding:15px 13px;
            }

            .notice {
                gap:9px;
                padding:14px 6px;
            }

            .notice-icon {
                width:37px;
                height:37px;
                border-radius:11px;
                font-size:13px;
            }

            .notice-content h4 {
                font-size:10px;
            }

            .notice-content p {
                font-size:8px;
            }

            .sidebar {
                width:min(280px,85vw);
            }
        }

        @media(max-width:360px) {
            .app-header {
                padding-left:12px;
                padding-right:12px;
            }

            .main {
                padding-left:12px;
                padding-right:12px;
            }

            .welcome {
                padding:17px 14px;
            }

            .welcome h1 {
                font-size:19px;
            }

            .info-grid {
                gap:7px;
            }

            .info-card {
                padding:11px 9px;
            }

            .info-value {
                font-size:17px;
            }

            .notice-icon {
                width:33px;
                height:33px;
            }
        }

        @media(min-width:769px) {
            .bottom-nav {
                display:none;
            }
        }
    </style>
</head>

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | Notification data from DebtorNotificationsController
    |--------------------------------------------------------------------------
    | The controller retrieves notifications from debtor_notifications.
    | Credit and payment records originate from the transactions table.
    */

    $debtorName = $debtorName ?? session('debtor_name', 'Customer');

    $notifications = $notifications ?? collect();

    $outstandingBalance = (float) ($outstandingBalance ?? 0);

    $totalNotifications = $totalNotifications ?? $notifications->count();

    $unreadNotifications = $unreadNotifications
        ?? $notifications->where('is_read', 0)->count();

    $isFullyPaid = $outstandingBalance <= 0;

    $categoryLabels = [
        'credit' => 'CREDIT UPDATE',
        'payment' => 'PAYMENT UPDATE',
        'transaction' => 'TRANSACTION UPDATE',
        'reminder' => 'PAYMENT REMINDER',
    ];
@endphp

<div class="overlay" id="overlay" onclick="closeMenu()"></div>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-top">
        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo" class="brand-logo">
            <div class="brand-name">Track<span>&</span>Tally</div>
        </div>

        <button class="close-menu" type="button" onclick="closeMenu()" aria-label="Close menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="menu-label">MAIN MENU</div>

    <nav class="menu-links">
        <a href="{{ route('debtor.dashboard') }}">
            <i class="fa-solid fa-house"></i>
            Dashboard
        </a>

        <a href="{{ route('debtor.debts') }}">
            <i class="fa-solid fa-wallet"></i>
            My Debts
        </a>

        <a href="{{ route('debtor.transactions') }}">
            <i class="fa-solid fa-receipt"></i>
            Transactions
        </a>

        <a href="{{ route('debtor.payment-history') }}">
            <i class="fa-solid fa-clock-rotate-left"></i>
            Payment History
        </a>

        <a href="{{ route('debtor.notifications') }}" class="active" aria-current="page">
            <i class="fa-solid fa-bell"></i>
            Notifications
        </a>
    </nav>

    <div class="menu-label">ACCOUNT</div>

    <nav class="menu-links">
        <a href="{{ route('debtor.profile') }}">
            <i class="fa-solid fa-user"></i>
            My Profile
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

<header class="app-header">
    <div class="brand">
        <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo" class="brand-logo">
        <div class="brand-name">Track<span>&</span>Tally</div>
    </div>

    <div class="header-actions">
        <div class="avatar">
            <i class="fa-solid fa-user"></i>
        </div>

        <button class="icon-button" type="button" onclick="toggleMenu()" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</header>

<main class="main">

    <div class="date-label">
        <i class="fa-regular fa-calendar"></i>
        {{ now()->format('F d, Y') }}
    </div>

    @if(session('success'))
        <div class="flash-message flash-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flash-message flash-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    <section class="welcome">
        <div class="welcome-content">
            <div class="welcome-tag">
                <i class="fa-solid fa-bell"></i>
                DEBTOR PORTAL
            </div>

            <h1>
                Stay Updated,<br>
                <span>{{ $debtorName }}!</span>
            </h1>

            <p>
                Stay informed about your payments, account activity,
                and important updates from Track&Tally.
            </p>

            <div class="welcome-contact">
                <i class="fa-solid fa-shield-halved"></i>
                Your account updates in one place
            </div>
        </div>
    </section>

    <div class="section-heading">
        <div>
            <h2>Notification Overview</h2>
            <p>Stay on top of your account updates.</p>
        </div>

        <div class="account-tag">
            <i class="fa-solid fa-bell"></i>
            UPDATES
        </div>
    </div>

    <section class="info-grid">

        <div class="info-card">
            <div class="info-icon gold">
                <i class="fa-solid fa-bell"></i>
            </div>

            <div class="info-label">TOTAL NOTIFICATIONS</div>
            <div class="info-value" id="totalCount">{{ $totalNotifications }}</div>
            <div class="info-description">Account updates displayed</div>
        </div>

        <div class="info-card">
            <div class="info-icon green">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>

            <div class="info-label">UNREAD NOTIFICATIONS</div>
            <div class="info-value" id="unreadCount">{{ $unreadNotifications }}</div>
            <div class="info-description">Updates you have not read</div>
        </div>

    </section>

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>Recent Notifications</h3>
                <p>Updates and reminders for your account.</p>
            </div>

            <span class="unread-badge" id="unreadBadge"
                  style="{{ $unreadNotifications > 0 ? '' : 'display:none;' }}">
                <i class="fa-solid fa-circle"></i>
                {{ $unreadNotifications }} New
            </span>
        </div>

        <div class="section-heading" style="margin-bottom:8px;">
            <div style="font-size:10px;font-weight:800;">
                Filter notifications
            </div>

            @if($unreadNotifications > 0)
                <form method="POST" action="{{ route('debtor.notifications.read-all') }}"
                      onsubmit="return confirm('Mark all notifications as read?');">
                    @csrf
                    <button type="submit" class="mark-read">
                        <i class="fa-solid fa-check-double"></i>
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        <div class="filter-container">
            <button type="button" class="filter-btn active" data-filter="all">
                All Activity
            </button>

            <button type="button" class="filter-btn" data-filter="unread">
                Unread
            </button>

            <button type="button" class="filter-btn" data-filter="payment">
                Payments
            </button>

            <button type="button" class="filter-btn" data-filter="transaction">
                Transactions
            </button>

            <button type="button" class="filter-btn" data-filter="reminder">
                Reminders
            </button>

            <button type="button" class="filter-btn" data-filter="credit">
                Credits
            </button>

            <button type="button" class="filter-btn" data-filter="flagged">
                <i class="fa-solid fa-flag"></i>
                Flagged
            </button>
        </div>

        <div class="notice-list" id="noticeList">

            @forelse($notifications as $notice)

                @php
                    $isRead = (bool) $notice->is_read;
                    $isFlagged = (bool) $notice->is_flagged;

                    $category = $notice->category ?? 'transaction';

                    $categoryLabel = $categoryLabels[$category]
                        ?? strtoupper(str_replace('_', ' ', $category));

                    $icon = $notice->icon ?? 'fa-bell';
                    $iconClass = $notice->icon_class ?? 'blue-bg';

                    $createdAt = $notice->created_at;

                    $actionUrl = null;

                    if (!empty($notice->action_route) &&
                        \Illuminate\Support\Facades\Route::has($notice->action_route)) {
                        $actionUrl = route($notice->action_route);
                    }
                @endphp

                <article
                    class="notice
                        {{ $isRead ? 'read' : 'unread' }}
                        {{ $isFlagged ? 'flagged' : '' }}"
                    data-category="{{ $category }}"
                    data-read="{{ $isRead ? '1' : '0' }}"
                    data-flagged="{{ $isFlagged ? '1' : '0' }}"
                >

                    <div class="notice-icon {{ $iconClass }}">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>

                    <div class="notice-content">

                        <div class="notice-top">
                            <h4>{{ $notice->title }}</h4>
                            <span class="unread-dot"></span>
                        </div>

                        <p>{{ $notice->message }}</p>

                        <span class="notice-category">
                            <i class="fa-solid fa-circle-info"></i>
                            {{ $categoryLabel }}
                        </span>

                        @if($isFlagged)
                            <span class="notice-category"
                                  style="background:#fff8e8;color:#a47b25;">
                                <i class="fa-solid fa-flag"></i>
                                IMPORTANT
                            </span>
                        @endif

                        <div class="notice-time">
                            <i class="fa-regular fa-clock"></i>

                            @if($createdAt)
                                {{ \Carbon\Carbon::parse($createdAt)->format('F d, Y') }}
                                <span>·</span>
                                {{ \Carbon\Carbon::parse($createdAt)->format('h:i A') }}
                            @else
                                Date unavailable
                            @endif

                            @if($actionUrl && !empty($notice->action_label))
                                <span>·</span>
                                <a href="{{ $actionUrl }}">
                                    {{ $notice->action_label }}
                                </a>
                            @endif
                        </div>

                        <div class="notice-actions">

                            @if(!$isRead)
                                <form method="POST"
                                      action="{{ route('debtor.notifications.read', $notice->id) }}"
                                      class="notice-action-form">
                                    @csrf
                                    <button type="submit" class="notice-action-btn">
                                        <i class="fa-solid fa-check"></i>
                                        Mark as read
                                    </button>
                                </form>
                            @endif

                            <form method="POST"
                                  action="{{ route('debtor.notifications.flag', $notice->id) }}"
                                  class="notice-action-form">
                                @csrf
                                <button type="submit"
                                        class="notice-action-btn {{ $isFlagged ? 'flag-active' : '' }}">
                                    <i class="fa-solid fa-flag"></i>
                                    {{ $isFlagged ? 'Unflag' : 'Flag' }}
                                </button>
                            </form>

                        </div>

                    </div>

                </article>

            @empty

                <div class="empty-state" style="display:block;">
                    <i class="fa-regular fa-bell-slash"></i>
                    <h4>No notifications yet</h4>
                    <p>Your account updates will appear here when a credit or payment is recorded.</p>
                </div>

            @endforelse

        </div>

        <div class="empty-state" id="emptyState">
            <i class="fa-regular fa-bell-slash"></i>
            <h4>No notifications found</h4>
            <p>There are no notifications in this category right now.</p>
        </div>

    </section>

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>Stay Informed</h3>
                <p>Important information about your notifications.</p>
            </div>

            <i class="fa-solid fa-circle-info"></i>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-bell"></i>
            </div>

            <div class="row-info">
                <h4>Payment Reminders</h4>
                <p>
                    @if($isFullyPaid)
                        You have no outstanding balance.
                    @else
                        Your current outstanding balance is
                        ₱{{ number_format($outstandingBalance, 2) }}.
                    @endif
                </p>
            </div>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <div class="row-info">
                <h4>Payment Updates</h4>
                <p>Notifications are based on payments recorded by your store owner.</p>
            </div>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>

            <div class="row-info">
                <h4>Credit Updates</h4>
                <p>Notifications appear when a new credit transaction is recorded.</p>
            </div>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-flag"></i>
            </div>

            <div class="row-info">
                <h4>Important Notifications</h4>
                <p>Use the flag button to keep important account updates easy to find.</p>
            </div>
        </div>

    </section>

    <footer class="footer">
        © {{ date('Y') }} <span>Track&Tally</span>. All rights reserved.
        <br>
        Debtor Portal
        <i class="fa-solid fa-shield-halved" style="color:#d5aa48;"></i>
    </footer>

</main>

<nav class="bottom-nav">

    <a href="{{ route('debtor.dashboard') }}">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
    </a>

    <a href="{{ route('debtor.debts') }}">
        <i class="fa-solid fa-wallet"></i>
        <span>Debts</span>
    </a>

    <a href="{{ route('debtor.transactions') }}">
        <i class="fa-solid fa-receipt"></i>
        <span>Transactions</span>
    </a>

    <button type="button" class="active" onclick="toggleMenu()">
        <i class="fa-solid fa-bars"></i>
        <span>More</span>
    </button>

</nav>

<script>
    // SIDEBAR MENU

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function toggleMenu() {
        const isOpen = sidebar.classList.toggle('show');

        overlay.classList.toggle('show', isOpen);
        document.body.classList.toggle('menu-open', isOpen);
    }

    function closeMenu() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        document.body.classList.remove('menu-open');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });

    // NOTIFICATION FILTERS

    const filterButtons = document.querySelectorAll('.filter-btn');
    const notices = document.querySelectorAll('.notice');
    const emptyState = document.getElementById('emptyState');

    function applyFilter(filter) {
        let visibleCount = 0;

        notices.forEach(notice => {
            const category = notice.dataset.category;
            const isUnread = notice.dataset.read === '0';
            const isFlagged = notice.dataset.flagged === '1';

            let show = false;

            if (filter === 'all') {
                show = true;
            } else if (filter === 'unread') {
                show = isUnread;
            } else if (filter === 'flagged') {
                show = isFlagged;
            } else {
                show = category === filter;
            }

            notice.style.display = show ? 'flex' : 'none';

            if (show) {
                visibleCount++;
            }
        });

        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            applyFilter(this.dataset.filter);
        });
    });

    // INITIAL COUNTERS

    function updateUnreadCount() {
        const unread = document.querySelectorAll('.notice[data-read="0"]').length;

        document.getElementById('unreadCount').textContent = unread;

        const badge = document.getElementById('unreadBadge');

        badge.innerHTML = '<i class="fa-solid fa-circle"></i> ' + unread + ' New';
        badge.style.display = unread > 0 ? 'inline-flex' : 'none';
    }

    updateUnreadCount();
</script>

</body>
</html>
