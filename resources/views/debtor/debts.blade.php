
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>My Debts | Track&Tally</title>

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

        .welcome-contact {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #f1d48d;
            font-size: 11px;
            font-weight: 700;
            margin-top: 15px;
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

        /* DEBT SUMMARY */

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
            margin-bottom: 22px;
        }

        .info-card {
            min-width: 0;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 15px 13px;
            box-shadow: 0 5px 18px rgba(23,41,67,.035);
        }

        .info-icon {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .blue {
            background: #eaf1f9;
            color: #355779;
        }

        .gold {
            background: #fff5dc;
            color: #c39432;
        }

        .green {
            background: #e8f7ef;
            color: var(--green);
        }

        .red {
            background: #fff0f0;
            color: var(--red);
        }

        .info-label {
            color: var(--muted);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .info-value {
            margin-top: 7px;
            font-size: 15px;
            font-weight: 900;
            overflow-wrap: anywhere;
            line-height: 1.5;
        }

        .info-description {
            color: #a2acb8;
            font-size: 8px;
            line-height: 1.6;
            margin-top: 5px;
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

        .panel-heading i {
            color: var(--gold);
            font-size: 16px;
        }

        .panel-subtitle {
            font-size: 9px;
            color: var(--muted);
            margin-top: 5px;
            line-height: 1.7;
        }

        .secondary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            text-decoration: none;
            color: var(--navy);
            background: #fff8e8;
            border: 1px solid #f1e3c1;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .secondary-button:hover {
            background: #fce9b8;
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 580px;
        }

        th {
            background: #f7f8fb;
            color: #778196;
            text-align: left;
            font-size: 9px;
            font-weight: 800;
            padding: 13px 10px;
            white-space: nowrap;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid var(--border);
            font-size: 9px;
            color: #596477;
        }

        td strong {
            color: var(--navy);
            font-size: 10px;
        }

        .status {
            display: inline-block;
            background: #e8f7ef;
            color: var(--green);
            padding: 7px 9px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status.due {
            background: #fff0df;
            color: #b66a20;
        }

        .empty-state {
            text-align: center;
            padding: 22px 10px;
            color: var(--muted);
        }

        .empty-state strong {
            display: block;
            color: var(--navy);
            font-size: 11px;
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 9px;
            line-height: 1.8;
        }

        .activity-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            background: #fff8e8;
            color: #c39432;
            font-size: 19px;
            margin: 0 auto 12px;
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

        /* BOTTOM NAV */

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

        /* PHONE SIZE */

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

            .welcome p,
            .welcome-contact {
                font-size: 10px;
            }

            .section-heading h2 {
                font-size: 14px;
            }

            .info-grid {
                gap: 9px;
            }

            .info-card {
                padding: 13px 11px;
            }

            .info-value {
                font-size: 13px;
            }

            .panel {
                padding: 15px 13px;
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

            .welcome {
                padding: 17px 14px;
            }

            .welcome h1 {
                font-size: 19px;
            }

            .info-grid {
                gap: 7px;
            }

            .info-card {
                padding: 11px 9px;
            }

            .info-value {
                font-size: 11px;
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
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <a href="{{ route('debtor.debts') }}" class="active" aria-current="page">
                <i class="fa-solid fa-wallet"></i> My Debts
            </a>

            <a href="{{ route('debtor.transactions') }}">
                <i class="fa-solid fa-receipt"></i> Transactions
            </a>

            <a href="{{ route('debtor.payment-history') }}">
                <i class="fa-solid fa-clock-rotate-left"></i> Payment History
            </a>


            <a href="{{ route('debtor.notifications') }}">
              <i class="fa-solid fa-bell"></i>Notifications
            </a>


        </nav>

        <div class="menu-label">ACCOUNT</div>

        <nav class="menu-links">
                <a href="{{ route('debtor.profile') }}">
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

    <!-- APP HEADER -->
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
                    <i class="fa-solid fa-wallet"></i>
                    MY DEBT ACCOUNT
                </div>

                <h1>
                    Hello,<br>
                    <span>{{ $debtor->full_name }}!</span>
                </h1>

                <p>
                    Keep track of what you owe and stay updated
                    with your credit purchases and payments.
                </p>

                <div class="welcome-contact">
                    <i class="fa-solid fa-phone"></i>
                    {{ $debtor->contact_number }}
                </div>

            </div>

        </section>

        <!-- DEBT OVERVIEW -->
        <div class="section-heading">

            <div>
                <h2>Debt Overview</h2>
                <p>Here's your current debt account summary.</p>
            </div>

            <div class="account-tag">
                <i class="fa-solid fa-shield-halved"></i>
                MY ACCOUNT
            </div>

        </div>

        <!-- SUMMARY CARDS -->
        <section class="info-grid">

            <div class="info-card">

                <div class="info-icon red">
                    <i class="fa-solid fa-wallet"></i>
                </div>

                <div class="info-label">OUTSTANDING BALANCE</div>

                <div class="info-value" style="color:var(--red);">
                    ₱{{ number_format($outstandingBalance, 2) }}
                </div>

                <div class="info-description">
                    Your remaining balance
                </div>

            </div>

            <div class="info-card">

                <div class="info-icon blue">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>

                <div class="info-label">CREDIT SALES</div>

                <div class="info-value">
                    {{ number_format($activeDebts) }}
                </div>

                <div class="info-description">
                    Total recorded credit sales
                </div>

            </div>

            <div class="info-card">

                <div class="info-icon gold">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>

                <div class="info-label">TOTAL BORROWED</div>

                <div class="info-value">
                    ₱{{ number_format($borrowedTotal, 2) }}
                </div>

                <div class="info-description">
                    Total credit purchases
                </div>

            </div>

            <div class="info-card">

                <div class="info-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="info-label">TOTAL PAYMENTS</div>

                <div class="info-value">
                    ₱{{ number_format($paymentsTotal, 2) }}
                </div>

                <div class="info-description">
                    Payments recorded
                </div>

            </div>

        </section>

        <!-- DEBT RECORDS -->
        <section class="panel">

            <div class="panel-heading">

                <div>
                    <h3>Your Debt Records</h3>

                    <p class="panel-subtitle">
                        Your total credit purchases and remaining balance.
                    </p>
                </div>

                <i class="fa-solid fa-file-invoice-dollar"></i>

            </div>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Debt</th>
                            <th>Borrowed</th>
                            <th>Remaining</th>
                            <th>Due date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @if($borrowedTotal > 0)

                            <tr>

                                <td>
                                    <strong>Total credit balance</strong>
                                </td>

                                <td>
                                    ₱{{ number_format($borrowedTotal, 2) }}
                                </td>

                                <td>
                                    <strong>
                                        ₱{{ number_format($outstandingBalance, 2) }}
                                    </strong>
                                </td>

                                <td>Not set</td>

                                <td>
                                    @if($outstandingBalance > 0)
                                        <span class="status due">Outstanding</span>
                                    @else
                                        <span class="status">Paid</span>
                                    @endif
                                </td>

                            </tr>

                        @else

                            <tr>
                                <td colspan="5">

                                    <div class="empty-state">
                                        <strong>No credit records found</strong>
                                        <p>You currently have no recorded credit purchases.</p>
                                    </div>

                                </td>
                            </tr>

                        @endif

                    </tbody>

                </table>

            </div>

        </section>

        <!-- PAYMENT SCHEDULE -->
        <section class="panel" id="payment-schedule">

            <div class="panel-heading">

                <div>
                    <h3>Payment Schedule</h3>

                    <p class="panel-subtitle">
                        Check your upcoming payment information.
                    </p>
                </div>

                <i class="fa-solid fa-calendar-days"></i>

            </div>

            <div class="empty-state">

                <div class="activity-icon">
                    <i class="fa-regular fa-calendar"></i>
                </div>

                <strong>No Payment Schedule Available</strong>

                <p>
                    Your payment due dates and installment schedules
                    will appear here once they are recorded in your account.
                    Please contact your store owner for your next payment date.
                </p>

            </div>

        </section>

        <!-- HELPFUL REMINDER -->
        <section class="panel">

            <div class="panel-heading">
                <h3>Helpful Reminder</h3>
                <i class="fa-solid fa-lightbulb"></i>
            </div>

            <p class="panel-subtitle">
                Paying by the agreed due date helps keep your account up to date.
                Contact your store owner if you have questions about your balance
                or payment schedule.
            </p>

        </section>

        <!-- FOOTER -->
        <footer class="footer">

            © {{ date('Y') }} <span>Track&Tally</span>. All rights reserved.

            <br>

            Debtor Portal

            <i class="fa-solid fa-shield-halved" style="color:#d5aa48;"></i>

        </footer>

    </main>

    <!-- PHONE BOTTOM NAVIGATION -->
    <nav class="bottom-nav">

        <a href="{{ route('debtor.dashboard') }}">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>

        <a href="{{ route('debtor.debts') }}" class="active" aria-current="page">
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
    </script>

</body>
</html>
