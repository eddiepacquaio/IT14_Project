
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Track & Tally payment history">

    <title>Payment History | Track&Tally</title>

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

        html {
            scroll-behavior: smooth;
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

        button {
            font: inherit;
        }

        /* BRAND */

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
            border-radius: 11px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 900;
            letter-spacing: -.7px;
            white-space: nowrap;
        }

        .brand-name span {
            color: var(--gold);
        }

        /* HEADER */

        .app-header {
            width: 100%;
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
            transition: .2s;
        }

        .icon-button:hover {
            background: var(--navy);
            color: white;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: linear-gradient(135deg, #fff5dc, #e6c46e);
            display: grid;
            place-items: center;
            color: var(--navy);
            flex-shrink: 0;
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
            max-width: 85%;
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

        .welcome-icon {
            position: absolute;
            right: 25px;
            bottom: 22px;
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: rgba(255,255,255,.12);
            color: #f1d48d;
            font-size: 27px;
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
            line-height: 1.6;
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
            flex-shrink: 0;
        }

        /* SUMMARY CARDS */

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
            padding: 16px 14px;
            box-shadow: 0 5px 18px rgba(23,41,67,.035);
            transition: transform .2s, box-shadow .2s;
        }

        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 22px rgba(23,41,67,.07);
        }

        .info-card.full {
            grid-column: span 2;
        }

        .info-icon {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            margin-bottom: 12px;
            font-size: 15px;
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

        .info-label {
            color: var(--muted);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .info-value {
            margin-top: 7px;
            font-size: 18px;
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

        /* PANEL */

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 17px 15px;
            margin-bottom: 13px;
            box-shadow: 0 5px 18px rgba(23,41,67,.035);
            min-width: 0;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 13px;
        }

        .panel-heading h3 {
            font-size: 13px;
            font-weight: 900;
        }

        .panel-heading p {
            font-size: 9px;
            color: var(--muted);
            margin-top: 5px;
            line-height: 1.6;
        }

        .panel-heading i {
            color: var(--gold);
            font-size: 16px;
            flex-shrink: 0;
        }

        .view-debts {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 15px;
            background: var(--navy);
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
            transition: .2s;
        }

        .view-debts:hover {
            background: var(--navy2);
            transform: translateY(-1px);
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd3dd transparent;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 570px;
        }

        thead {
            background: #f5f7fa;
        }

        th {
            padding: 13px 11px;
            text-align: left;
            color: #8995a4;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 14px 11px;
            color: #536174;
            font-size: 9px;
            border-bottom: 1px solid #f0f2f5;
            white-space: nowrap;
        }

        tbody tr {
            transition: background .2s;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .payment-date {
            color: var(--navy);
            font-weight: 800;
        }

        .reference-text {
            font-weight: 700;
        }

        .method-text {
            color: #687589;
            font-weight: 600;
        }

        .amount-text {
            color: var(--green);
            font-size: 10px;
            font-weight: 900;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #eaf8ef;
            color: var(--green);
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .status::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--green);
        }

        /* EMPTY STATE */

        .empty-state {
            text-align: center;
            padding: 35px 10px;
            white-space: normal;
        }

        .empty-icon {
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

        .empty-state h3 {
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 9px;
            line-height: 1.8;
        }

        /* NOTICE */

        .notice {
            padding: 13px 14px;
            border-radius: 10px;
            background: #fff4df;
            border: 1px solid #f4dfb8;
            color: #8a5b00;
            font-size: 10px;
            line-height: 1.7;
            margin-bottom: 15px;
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
            height: 100dvh;
            background: linear-gradient(180deg, #172943, #102035);
            color: white;
            padding: 22px 18px;
            transform: translateX(105%);
            transition: transform .3s ease;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overscroll-behavior: contain;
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
            flex-shrink: 0;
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
            transition: .2s;
        }

        .logout-btn:hover {
            background: rgba(214,69,69,.22);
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

        /* =========================================
           TABLET: 769px - 1024px
        ========================================= */

        @media (min-width: 769px) and (max-width: 1024px) {
            .app-header,
            .main {
                max-width: 820px;
            }

            .app-header {
                padding: 20px 28px 14px;
            }

            .main {
                padding: 10px 28px 60px;
            }

            .welcome {
                padding: 30px 28px;
            }

            .welcome h1 {
                font-size: 30px;
            }

            .welcome p {
                font-size: 12px;
                max-width: 75%;
            }

            .info-grid {
                gap: 15px;
            }

            .info-card {
                padding: 20px;
            }

            .info-value {
                font-size: 21px;
            }

            .panel {
                padding: 21px;
            }

            th {
                font-size: 9px;
            }

            td {
                font-size: 10px;
            }

            .bottom-nav {
                display: none;
            }
        }

        /* =========================================
           LAPTOP: 1025px - 1366px
        ========================================= */

        @media (min-width: 1025px) and (max-width: 1366px) {
            .app-header,
            .main {
                max-width: 1000px;
            }

            .app-header {
                padding: 22px 30px 15px;
            }

            .main {
                padding: 10px 30px 60px;
            }

            .brand-logo {
                width: 45px;
                height: 45px;
            }

            .brand-name {
                font-size: 21px;
            }

            .welcome {
                padding: 34px 32px;
                border-radius: 22px;
            }

            .welcome h1 {
                font-size: 32px;
            }

            .welcome p {
                font-size: 12px;
                max-width: 70%;
            }

            .welcome-icon {
                width: 75px;
                height: 75px;
                font-size: 30px;
            }

            .section-heading h2 {
                font-size: 18px;
            }

            .section-heading p {
                font-size: 11px;
            }

            .info-grid {
                gap: 16px;
            }

            .info-card {
                padding: 21px;
            }

            .info-value {
                font-size: 22px;
            }

            .panel {
                padding: 22px;
                border-radius: 18px;
            }

            .panel-heading h3 {
                font-size: 15px;
            }

            .panel-heading p {
                font-size: 10px;
            }

            th {
                padding: 15px;
                font-size: 9px;
            }

            td {
                padding: 16px 15px;
                font-size: 10px;
            }

            .bottom-nav {
                display: none;
            }
        }

        /* =========================================
           DESKTOP: 1367px AND ABOVE
        ========================================= */

        @media (min-width: 1367px) {
            .app-header,
            .main {
                max-width: 1150px;
            }

            .app-header {
                padding: 25px 35px 17px;
            }

            .main {
                padding: 12px 35px 70px;
            }

            .brand-logo {
                width: 48px;
                height: 48px;
            }

            .brand-name {
                font-size: 22px;
            }

            .icon-button,
            .avatar {
                width: 44px;
                height: 44px;
            }

            .welcome {
                padding: 38px 38px;
                border-radius: 24px;
                margin-bottom: 28px;
            }

            .welcome h1 {
                font-size: 36px;
            }

            .welcome p {
                font-size: 13px;
                max-width: 65%;
            }

            .welcome-icon {
                width: 85px;
                height: 85px;
                font-size: 34px;
                right: 35px;
                bottom: 30px;
            }

            .section-heading h2 {
                font-size: 19px;
            }

            .section-heading p {
                font-size: 11px;
            }

            .info-grid {
                gap: 18px;
                margin-bottom: 27px;
            }

            .info-card {
                padding: 24px;
                border-radius: 18px;
            }

            .info-icon {
                width: 43px;
                height: 43px;
                font-size: 17px;
            }

            .info-label {
                font-size: 9px;
            }

            .info-value {
                font-size: 25px;
            }

            .info-description {
                font-size: 9px;
            }

            .panel {
                padding: 26px;
                border-radius: 19px;
                margin-bottom: 17px;
            }

            .panel-heading h3 {
                font-size: 16px;
            }

            .panel-heading p {
                font-size: 11px;
            }

            th {
                padding: 17px;
                font-size: 9px;
            }

            td {
                padding: 18px 17px;
                font-size: 11px;
            }

            .amount-text {
                font-size: 12px;
            }

            .status {
                font-size: 9px;
            }

            .view-debts {
                padding: 13px 18px;
                font-size: 10px;
            }

            .bottom-nav {
                display: none;
            }
        }

        /* =========================================
           MOBILE: 768px AND BELOW
        ========================================= */

        @media (max-width: 768px) {
            .app-header,
            .main {
                width: 100%;
                max-width: 520px;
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

            .welcome-content {
                max-width: 83%;
            }

            .welcome h1 {
                font-size: 21px;
            }

            .welcome p {
                font-size: 10px;
            }

            .welcome-icon {
                width: 48px;
                height: 48px;
                right: 16px;
                bottom: 17px;
                font-size: 19px;
                border-radius: 14px;
            }

            .section-heading h2 {
                font-size: 14px;
            }

            .section-heading p {
                font-size: 9px;
            }

            .info-grid {
                gap: 9px;
                margin-bottom: 18px;
            }

            .info-card {
                padding: 13px 11px;
                border-radius: 13px;
            }

            .info-icon {
                width: 33px;
                height: 33px;
                font-size: 13px;
                margin-bottom: 10px;
            }

            .info-value {
                font-size: 15px;
            }

            .panel {
                padding: 15px 13px;
                border-radius: 14px;
            }

            .panel-heading h3 {
                font-size: 12px;
            }

            .panel-heading p {
                font-size: 8px;
            }

            .table-wrap {
                margin: 0 -2px;
                width: calc(100% + 4px);
            }

            .sidebar {
                width: min(280px, 85vw);
            }

            .bottom-nav {
                display: grid;
            }
        }

        /* SMALL MOBILE */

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

            .welcome-content {
                max-width: 85%;
            }

            .welcome h1 {
                font-size: 19px;
            }

            .welcome p {
                font-size: 9px;
            }

            .welcome-icon {
                width: 40px;
                height: 40px;
                right: 12px;
                bottom: 14px;
                font-size: 16px;
            }

            .info-grid {
                gap: 7px;
            }

            .info-card {
                padding: 11px 9px;
            }

            .info-value {
                font-size: 13px;
            }

            .info-label {
                font-size: 7px;
            }

            .account-tag {
                font-size: 8px;
                padding: 6px 7px;
            }

            .panel {
                padding: 13px 11px;
            }

            .section-heading h2 {
                font-size: 13px;
            }

            .section-heading p {
                font-size: 8px;
            }

            .bottom-nav a,
            .bottom-nav button {
                font-size: 7px;
            }

            .bottom-nav i {
                font-size: 15px;
            }
        }

        /* ACCESSIBILITY */

        button:focus-visible,
        a:focus-visible {
            outline: 3px solid rgba(213,170,72,.65);
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- MENU OVERLAY -->
    <div class="overlay" id="overlay" onclick="closeMenu()"></div>

    <!-- DASHBOARD SLIDE OUT MENU -->
    <aside class="sidebar" id="sidebar" aria-label="Debtor navigation">

        <div class="sidebar-top">

            <div class="brand">
                <img src="{{ asset('icon.png') }}"
                     alt="Track&Tally Logo"
                     class="brand-logo">

                <div class="brand-name">
                    Track<span>&</span>Tally
                </div>
            </div>

            <button class="close-menu"
                    type="button"
                    onclick="closeMenu()"
                    aria-label="Close menu">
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

            <a href="{{ route('debtor.payment-history') }}" class="active" aria-current="page">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Payment History
            </a>

            <a href="{{ route('debtor.notifications') }}">
                <i class="fa-solid fa-bell"></i>
                Notifications
            </a>

        </nav>

        <!-- ACCOUNT MENU -->
        <div class="menu-label">ACCOUNT</div>

        <nav class="menu-links">

            <a href="{{ route('debtor.profile') }}">
                <i class="fa-solid fa-user"></i>
                My Profile
            </a>

        </nav>

        <!-- SIDEBAR BOTTOM -->
        <div class="menu-bottom">

            <div class="help-card">
                <i class="fa-solid fa-circle-question"></i>

                <h4>Need Assistance?</h4>

                <p>
                    Contact your store owner if you have questions
                    about your account or payments.
                </p>
            </div>

            <form method="POST"
                  action="{{ route('debtor.logout') }}"
                  class="logout-form">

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
            <img src="{{ asset('icon.png') }}"
                 alt="Track&Tally Logo"
                 class="brand-logo">

            <div class="brand-name">
                Track<span>&</span>Tally
            </div>
        </div>

        <div class="header-actions">

            <div class="avatar">
                <i class="fa-solid fa-user"></i>
            </div>

            <button class="icon-button"
                    id="menuButton"
                    type="button"
                    onclick="toggleMenu()"
                    aria-label="Open menu"
                    aria-expanded="false"
                    aria-controls="sidebar">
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

        <!-- WELCOME BANNER -->
        <section class="welcome">

            <div class="welcome-content">

                <div class="welcome-tag">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    PAYMENT HISTORY
                </div>

                <h1>
                    Your Payment<br>
                    <span>Records</span>
                </h1>

                <p>
                    Review your recorded payments, check payment amounts,
                    and stay updated with your account.
                </p>

            </div>

            <div class="welcome-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>

        </section>

        <!-- PAYMENT OVERVIEW -->
        <div class="section-heading">

            <div>
                <h2>Payment Overview</h2>
                <p>Here's a summary of your payment activity.</p>
            </div>

            <div class="account-tag">
                <i class="fa-solid fa-shield-halved"></i>
                MY ACCOUNT
            </div>

        </div>

        <!-- SUMMARY CARDS -->
        <section class="info-grid">

            <div class="info-card">

                <div class="info-icon green">
                    <i class="fa-solid fa-peso-sign"></i>
                </div>

                <div class="info-label">TOTAL PAID</div>

                <div class="info-value">
                    ₱{{ number_format($totalPaid, 2) }}
                </div>

                <div class="info-description">
                    Total recorded payments
                </div>

            </div>

            <div class="info-card">

                <div class="info-icon blue">
                    <i class="fa-solid fa-receipt"></i>
                </div>

                <div class="info-label">PAYMENTS MADE</div>

                <div class="info-value">
                    {{ $paymentCount }}
                </div>

                <div class="info-description">
                    Number of recorded payments
                </div>

            </div>

            <div class="info-card full">

                <div class="info-icon gold">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>

                <div class="info-label">NEXT DUE DATE</div>

                <div class="info-value">
                    {{ $nextDue ? \Carbon\Carbon::parse($nextDue)->format('M d, Y') : 'No upcoming due date' }}
                </div>

                <div class="info-description">
                    Your next scheduled payment date
                </div>

            </div>

        </section>

        <!-- PAYMENT RECORDS -->
        <section class="panel">

            <div class="panel-heading">

                <div>
                    <h3>Payment Records</h3>
                    <p>Your recorded payment transactions.</p>
                </div>

                <i class="fa-solid fa-clock-rotate-left"></i>

            </div>

            @if(session('success'))
                <div class="notice">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($tableUnavailable)
                <div class="notice">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Payment records could not be loaded. Please check your
                    transactions table and its debtor ID and amount columns.
                </div>
            @endif

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Payment Date</th>
                            <th>Reference</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($payments as $payment)

                            <tr>

                                <td class="payment-date">
                                    {{ $payment->display_date }}
                                </td>

                                <td class="reference-text">
                                    {{ $payment->display_reference }}
                                </td>

                                <td class="method-text">
                                    {{ $payment->display_method }}
                                </td>

                                <td>
                                    <span class="amount-text">
                                        ₱{{ number_format($payment->display_amount, 2) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="status">
                                        {{ ucfirst($payment->display_status) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5">

                                    <div class="empty-state">

                                        <div class="empty-icon">
                                            <i class="fa-solid fa-receipt"></i>
                                        </div>

                                        <h3>No payments yet</h3>

                                        <p>
                                            Your recorded payments will appear
                                            here once they are available.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- VIEW DEBTS -->
        <section class="panel">

            <div class="panel-heading">

                <div>
                    <h3>Manage Your Debts</h3>
                    <p>Check your outstanding balance and due dates.</p>
                </div>

                <i class="fa-solid fa-wallet"></i>

            </div>

            <a href="{{ route('debtor.debts') }}" class="view-debts">
                <i class="fa-solid fa-arrow-right"></i>
                View My Debts
            </a>

        </section>

        <!-- FOOTER -->
        <footer class="footer">

            © {{ date('Y') }} <span>Track&Tally</span>. All rights reserved.

            <br>

            Debtor Portal

            <i class="fa-solid fa-shield-halved"
               style="color:#d5aa48;"></i>

        </footer>

    </main>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="bottom-nav" aria-label="Mobile navigation">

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

        <button type="button"
                class="active"
                onclick="toggleMenu()"
                aria-label="Open more menu">
            <i class="fa-solid fa-bars"></i>
            <span>More</span>
        </button>

    </nav>

    <!-- JAVASCRIPT -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuButton = document.getElementById('menuButton');

        function toggleMenu() {
            const isOpen = !sidebar.classList.contains('show');

            sidebar.classList.toggle('show', isOpen);
            overlay.classList.toggle('show', isOpen);
            document.body.classList.toggle('menu-open', isOpen);

            if (menuButton) {
                menuButton.setAttribute('aria-expanded', isOpen);
                menuButton.setAttribute(
                    'aria-label',
                    isOpen ? 'Close menu' : 'Open menu'
                );
            }
        }

        function closeMenu() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            document.body.classList.remove('menu-open');

            if (menuButton) {
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.setAttribute('aria-label', 'Open menu');
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });

        // Close menu when clicking a sidebar navigation link.
        sidebar.querySelectorAll('.menu-links a').forEach(function(link) {
            link.addEventListener('click', function() {
                closeMenu();
            });
        });
    </script>

@if(request()->is('inventory/restock', 'inventory/stock-history', 'inventory/*/edit'))
<script>
window.addEventListener('load', () => {
    const all = [...document.querySelectorAll('body *')];
    const side = all.find(e => /main menu/i.test(e.textContent) && ['fixed', 'sticky'].includes(getComputedStyle(e).position))
        || document.querySelector('aside, .sidebar');
    if (side) side.style.setProperty('display', 'none', 'important');
    document.querySelectorAll('.fa-bars').forEach(i => (i.closest('button, a') || i).style.setProperty('display', 'none', 'important'));
    all.forEach(e => {
        const s = getComputedStyle(e);
        ['margin-left', 'padding-left'].forEach(p => {
            const v = parseFloat(s.getPropertyValue(p));
            if (v >= 200 && v <= 360) e.style.setProperty(p, p === 'padding-left' ? '24px' : '0', 'important');
        });
        if (s.display === 'grid' && side && e === side.parentElement) e.style.display = 'block';
    });
});
</script>
@endif
@if(request()->is('inventory/restock', 'inventory/stock-history', 'inventory/*/edit'))
<script>
/* center-page */
window.addEventListener('load', () => {
    let node = [...document.querySelectorAll('body *')].find(e => /main menu/i.test(e.textContent) && ['fixed', 'sticky'].includes(getComputedStyle(e).position))
        || document.querySelector('aside, .sidebar');
    let main = null;
    while (node && node !== document.body && !main) {
        main = [...node.parentElement.children].find(e => e !== node && !['SCRIPT', 'STYLE'].includes(e.tagName) && e.offsetWidth > 500);
        node = node.parentElement;
    }
    if (!main) return;
    const set = (p, v) => main.style.setProperty(p, v, 'important');
    set('box-sizing', 'border-box');
    set('width', '100%');
    set('max-width', '1300px');
    set('margin', '0 auto');
    set('padding-left', '32px');
    set('padding-right', '32px');
});
</script>
@endif

<style>
/* table-align */
table th, table td{text-align:left!important;vertical-align:middle!important;padding-left:18px!important;padding-right:18px!important}
table th > *, table td > *{text-align:left!important;justify-content:flex-start!important;margin-left:0!important;margin-right:0!important}
</style>

<style>
/* readable-text */
@media screen and (max-width:1024px){
    img{max-width:100%}
    input,select,textarea,button{font-size:16px!important;min-height:44px}
    table{display:block;max-width:100%;overflow-x:auto}
    th,td{white-space:nowrap}
}
</style>
<script>
window.addEventListener('load', () => {
    const grow = () => document.querySelectorAll('body *').forEach(e => {
        if (['SCRIPT', 'STYLE', 'I', 'svg'].includes(e.tagName)) return;
        const hasText = [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim());
        if (hasText && parseFloat(getComputedStyle(e).fontSize) < 14) e.style.setProperty('font-size', '14px', 'important');
    });
    grow();
    setTimeout(grow, 800);
});
</script>
</body>
</html>
