
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>My Profile | Track&Tally</title>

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

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        /* BRAND */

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

        /* HEADER */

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

        .icon-button {
            width: 40px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            color: var(--navy);
            font-size: 15px;
            cursor: pointer;
            display: grid;
            place-items: center;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: linear-gradient(135deg, #fff5dc, #e6c46e);
            display: grid;
            place-items: center;
            color: var(--navy);
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* MAIN */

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

        /* WELCOME */

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #355779, #172943 80%);
            border-radius: 20px;
            padding: 25px 22px;
            color: white;
            margin-bottom: 23px;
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
            margin-bottom: 14px;
        }

        .welcome h1 {
            font-size: clamp(21px, 6vw, 27px);
            font-weight: 900;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .welcome h1 span {
            color: var(--gold);
        }

        .welcome p {
            color: #c7d3df;
            font-size: 11px;
            line-height: 1.8;
            margin-top: 9px;
        }

        /* SECTION */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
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
            line-height: 1.7;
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

        /* PROFILE CARD */

        .profile-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 15px;
            margin-bottom: 13px;
            box-shadow: 0 5px 18px rgba(23,41,67,.035);
            text-align: center;
        }

        .large-avatar {
            width: 100px;
            height: 100px;
            border-radius: 25px;
            margin: 0 auto 13px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #fff5dc, #e6c46e);
            color: var(--navy);
            font-size: 34px;
            font-weight: 900;
            overflow: hidden;
        }

        .large-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-card h2 {
            font-size: 16px;
            font-weight: 900;
            overflow-wrap: anywhere;
        }

        .profile-card > p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 6px;
        }

        .active-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eaf8ef;
            color: var(--green);
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: 800;
            margin-top: 13px;
        }

        /* PANELS */

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 17px 15px;
            margin-bottom: 13px;
            box-shadow: 0 5px 18px rgba(23,41,67,.035);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 11px;
        }

        .panel-heading h3 {
            font-size: 13px;
            font-weight: 900;
        }

        .panel-heading p {
            font-size: 9px;
            color: var(--muted);
            margin-top: 5px;
            line-height: 1.7;
        }

        .panel-heading i {
            color: var(--gold);
            font-size: 16px;
        }

        .readonly-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #eaf1f9;
            color: #355779;
            padding: 7px 9px;
            border-radius: 8px;
            font-size: 8px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* INFORMATION ROWS */

        .account-row {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f2f5;
        }

        .account-row:last-child {
            border-bottom: none;
        }

        .row-icon {
            width: 34px;
            height: 34px;
            min-width: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #f1f5f9;
            color: var(--navy2);
            font-size: 12px;
        }

        .row-info {
            flex: 1;
            min-width: 0;
        }

        .row-info h4 {
            font-size: 10px;
            font-weight: 800;
        }

        .row-info p {
            color: var(--muted);
            font-size: 8px;
            margin-top: 4px;
        }

        .row-value {
            max-width: 48%;
            text-align: right;
            font-size: 9px;
            font-weight: 800;
            overflow-wrap: anywhere;
            line-height: 1.5;
        }

        /* NATIONAL ID */

        .national-preview {
            width: 100%;
            min-height: 170px;
            margin-top: 13px;
            background: #f5f7fa;
            border: 1px dashed #ccd5e0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 12px;
        }

        .national-preview img {
            display: block;
            max-width: 100%;
            max-height: 260px;
            object-fit: contain;
            border-radius: 7px;
        }

        .no-image {
            text-align: center;
            color: #9aa5b3;
            padding: 20px;
        }

        .no-image i {
            display: block;
            font-size: 35px;
            margin-bottom: 12px;
        }

        .no-image span {
            font-size: 9px;
        }

        /* PASSWORD */

        .password-fields {
            display: grid;
            gap: 15px;
            margin-top: 17px;
        }

        .password-field label {
            display: block;
            color: #718096;
            font-size: 9px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .password-input {
            position: relative;
        }

        .password-input input {
            width: 100%;
            padding: 13px 42px 13px 12px;
            background: #f8f9fb;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            color: var(--navy);
            font-size: 10px;
        }

        .password-input input:focus {
            border-color: var(--gold);
            background: white;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #8491a1;
            cursor: pointer;
        }

        .save-password {
            width: 100%;
            border: 0;
            background: linear-gradient(135deg, #d5aa48, #bd9132);
            color: var(--navy);
            padding: 13px 18px;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 900;
            cursor: pointer;
            margin-top: 4px;
        }

        .save-password:hover {
            filter: brightness(.96);
        }

        /* ALERTS */

        .alert {
            padding: 13px 14px;
            border-radius: 10px;
            font-size: 10px;
            margin-bottom: 14px;
            line-height: 1.7;
        }

        .alert-success {
            background: #e8f8f1;
            color: #16835d;
            border: 1px solid #c6ecdc;
        }

        .alert-error {
            background: #fff0ef;
            color: #bd3d3d;
            border: 1px solid #f2d0cc;
        }

        .field-error {
            display: block;
            color: var(--red);
            font-size: 9px;
            margin-top: 6px;
        }

        /* NOTE */

        .account-note {
            margin-top: 14px;
            padding: 12px;
            background: #fff8e8;
            border: 1px solid #f1e3c1;
            border-radius: 10px;
            color: #8a806c;
            font-size: 9px;
            line-height: 1.8;
        }

        .account-note i {
            color: #c39534;
            margin-right: 5px;
        }

        /* FOOTER */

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

        /* SLIDE MENU */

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

        /* BOTTOM NAVIGATION */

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

        .bottom-nav i {
            font-size: 16px;
        }

        .bottom-nav .active {
            color: #bd9132;
        }

        body.menu-open {
            overflow: hidden;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .app-header,
            .main {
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

            .avatar,
            .icon-button {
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

            .welcome p {
                font-size: 10px;
            }

            .section-heading h2 {
                font-size: 14px;
            }

            .panel {
                padding: 15px 13px;
            }

            .account-row {
                gap: 8px;
            }

            .row-value {
                font-size: 8px;
            }

            .sidebar {
                width: min(280px, 85vw);
            }
        }

        @media (min-width: 769px) {
            .bottom-nav {
                display: none;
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

            .welcome {
                padding: 17px 14px;
            }

            .welcome h1 {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | Debtor Information
    |--------------------------------------------------------------------------
    | These field names must match your debtors table.
    */

    $debtorName = $debtor->full_name ?? session('debtor_name', 'Customer');
    $debtorContact = $debtor->contact_number ?? session('debtor_contact', 'Not provided');
    $debtorId = $debtor->id ?? session('debtor_id', 'N/A');

    $profilePicture = $debtor->profile_picture ?? null;
    $nationalIdImage = $debtor->national_id_image ?? null;
    $nationalIdNumber = $debtor->national_id_number ?? null;

    $email = $debtor->email ?? null;
    $address = $debtor->address ?? null;

    $initial = strtoupper(substr(trim($debtorName), 0, 1));

    $createdAt = !empty($debtor->created_at)
        ? \Carbon\Carbon::parse($debtor->created_at)
        : null;
@endphp

<!-- MENU OVERLAY -->
<div class="overlay" id="overlay" onclick="closeMenu()"></div>

<!-- SLIDE OUT MENU -->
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

        @if(\Illuminate\Support\Facades\Route::has('debtor.notifications'))
            <a href="{{ route('debtor.notifications') }}">
                <i class="fa-solid fa-bell"></i>
                Notifications
            </a>
        @endif

    </nav>

    <div class="menu-label">ACCOUNT</div>

    <nav class="menu-links">
        <a href="{{ route('debtor.profile') }}" class="active">
            <i class="fa-solid fa-user"></i>
            My Profile
        </a>
    </nav>

    <div class="menu-bottom">

        <div class="help-card">
            <i class="fa-solid fa-circle-question"></i>
            <h4>Need Assistance?</h4>
            <p>Contact your store owner if you have questions about your account or personal information.</p>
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

<!-- APP HEADER -->
<header class="app-header">

    <div class="brand">
        <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo" class="brand-logo">
        <div class="brand-name">Track<span>&</span>Tally</div>
    </div>

    <div class="header-actions">

        <div class="avatar">
            @if($profilePicture)
                <img src="{{ asset('storage/' . $profilePicture) }}" alt="Profile Picture">
            @else
                <i class="fa-solid fa-user"></i>
            @endif
        </div>

        <button class="icon-button" type="button" onclick="toggleMenu()" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
        </button>

    </div>
</header>

<!-- MAIN CONTENT -->
<main class="main">

    <div class="date-label">
        <i class="fa-regular fa-calendar"></i>
        {{ now()->format('l, F d, Y') }}
    </div>

    <!-- WELCOME -->
    <section class="welcome">

        <div class="welcome-content">

            <div class="welcome-tag">
                <i class="fa-solid fa-user"></i>
                MY ACCOUNT PROFILE
            </div>

            <h1>
                Hello,<br>
                <span>{{ $debtorName }}!</span>
            </h1>

            <p>
                View your registered personal information and
                identification details. You can only change your password.
            </p>

        </div>

    </section>

    <!-- ALERT MESSAGES -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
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
            <strong><i class="fa-solid fa-circle-exclamation"></i> Please check the following:</strong>

            <ul style="padding-left:20px;margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- PROFILE SUMMARY -->
    <div class="section-heading">
        <div>
            <h2>Profile Information</h2>
            <p>Your registered debtor account details.</p>
        </div>

        <div class="account-tag">
            <i class="fa-solid fa-shield-halved"></i>
            READ ONLY
        </div>
    </div>

    <section class="profile-card">

        <div class="large-avatar">
            @if($profilePicture)
                <img src="{{ asset('storage/' . $profilePicture) }}" alt="Profile Picture">
            @else
                {{ $initial }}
            @endif
        </div>

        <h2>{{ $debtorName }}</h2>

        <p>Debtor Account</p>

        <div class="active-badge">
            <i class="fa-solid fa-circle-check"></i>
            ACTIVE ACCOUNT
        </div>

    </section>

    <!-- PERSONAL INFORMATION -->
    <section class="panel">

        <div class="panel-heading">

            <div>
                <h3>Personal Information</h3>
                <p>Your registered information. These details cannot be edited here.</p>
            </div>

            <span class="readonly-tag">
                <i class="fa-solid fa-lock"></i>
                READ ONLY
            </span>

        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="row-info">
                <h4>Full Name</h4>
                <p>Registered debtor name</p>
            </div>

            <div class="row-value">
                {{ $debtorName }}
            </div>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-phone"></i>
            </div>

            <div class="row-info">
                <h4>Contact Number</h4>
                <p>Registered phone number</p>
            </div>

            <div class="row-value">
                {{ $debtorContact ?: 'Not provided' }}
            </div>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-envelope"></i>
            </div>

            <div class="row-info">
                <h4>Email Address</h4>
                <p>Registered email</p>
            </div>

            <div class="row-value">
                {{ $email ?: 'Not provided' }}
            </div>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>

            <div class="row-info">
                <h4>Address</h4>
                <p>Registered home address</p>
            </div>

            <div class="row-value">
                {{ $address ?: 'Not provided' }}
            </div>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-id-card"></i>
            </div>

            <div class="row-info">
                <h4>National ID Number</h4>
                <p>Registered identification number</p>
            </div>

            <div class="row-value">
                {{ $nationalIdNumber ?: 'Not provided' }}
            </div>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-hashtag"></i>
            </div>

            <div class="row-info">
                <h4>Account ID</h4>
                <p>Debtor account reference</p>
            </div>

            <div class="row-value">
                {{ $debtorId }}
            </div>
        </div>

        <div class="account-row">
            <div class="row-icon">
                <i class="fa-solid fa-calendar"></i>
            </div>

            <div class="row-info">
                <h4>Registration Date</h4>
                <p>Date your account was created</p>
            </div>

            <div class="row-value">
                {{ $createdAt ? $createdAt->format('M d, Y') : 'Not available' }}
            </div>
        </div>

        <div class="account-note">
            <i class="fa-solid fa-lock"></i>
            Your personal information is read-only. Contact your store owner if you need to correct your registered information.
        </div>

    </section>

    <!-- NATIONAL ID -->
    <section class="panel">

        <div class="panel-heading">

            <div>
                <h3>National ID</h3>
                <p>Your registered identification document.</p>
            </div>

            <i class="fa-solid fa-id-card"></i>

        </div>

        <div class="national-preview">

            @if($nationalIdImage)
                <img
                    src="{{ asset('storage/' . $nationalIdImage) }}"
                    alt="Registered National ID"
                >
            @else
                <div class="no-image">
                    <i class="fa-solid fa-id-card"></i>
                    <span>No National ID image registered.</span>
                </div>
            @endif

        </div>

        <div class="account-note">
            <i class="fa-solid fa-shield-halved"></i>
            Your identification document is displayed for viewing only. It cannot be changed through this page.
        </div>

    </section>

    <!-- CHANGE PASSWORD -->
    <section class="panel">

        <div class="panel-heading">

            <div>
                <h3>Change Password</h3>
                <p>Only your account password can be changed here.</p>
            </div>

            <i class="fa-solid fa-key"></i>

        </div>

        <form
            action="{{ route('debtor.profile.password') }}"
            method="POST"
            class="password-fields"
        >
            @csrf
            @method('PUT')

            <!-- CURRENT PASSWORD -->
            <div class="password-field">

                <label for="current_password">CURRENT PASSWORD</label>

                <div class="password-input">
                    <input
                        type="password"
                        name="current_password"
                        id="current_password"
                        placeholder="Enter current password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="current_password"
                        aria-label="Show current password"
                    >
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

                @error('current_password')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>

            <!-- NEW PASSWORD -->
            <div class="password-field">

                <label for="password">NEW PASSWORD</label>

                <div class="password-input">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Enter new password"
                        required
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password"
                        aria-label="Show new password"
                    >
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>

            <!-- CONFIRM PASSWORD -->
            <div class="password-field">

                <label for="password_confirmation">CONFIRM NEW PASSWORD</label>

                <div class="password-input">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        placeholder="Confirm new password"
                        required
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password_confirmation"
                        aria-label="Show confirm password"
                    >
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

            </div>

            <button type="submit" class="save-password">
                <i class="fa-solid fa-lock"></i>
                &nbsp; UPDATE PASSWORD
            </button>

        </form>

        <div class="account-note">
            <i class="fa-solid fa-circle-info"></i>
            Enter your current password before setting a new one. Keep your password private.
        </div>

    </section>

    <!-- FOOTER -->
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

    <a href="{{ route('debtor.transactions') }}">
        <i class="fa-solid fa-receipt"></i>
        <span>Transactions</span>
    </a>

    <button type="button" onclick="toggleMenu()">
        <i class="fa-solid fa-bars"></i>
        <span>More</span>
    </button>

</nav>

<!-- JAVASCRIPT -->
<script>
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

    // SHOW / HIDE PASSWORD
    document.querySelectorAll('.toggle-password').forEach(function(button) {

        button.addEventListener('click', function() {

            const target = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');

            if (target.type === 'password') {
                target.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                target.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }

        });

    });
</script>

</body>
</html>
