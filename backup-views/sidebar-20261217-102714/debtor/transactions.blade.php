
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Track & Tally debtor transactions">

    <title>Transactions | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @php
        $selectedType = strtolower(trim((string) request('type', '')));
        $searchValue = request('search', '');

        if ($selectedType === 'credit') {
            $summaryTitle = 'CREDIT TRANSACTIONS';
            $summaryDescription = 'Total recorded credit transactions';
            $amountTitle = 'TOTAL CREDIT AMOUNT';
        } elseif ($selectedType === 'payment') {
            $summaryTitle = 'PAYMENT TRANSACTIONS';
            $summaryDescription = 'Total recorded payment transactions';
            $amountTitle = 'TOTAL PAYMENT AMOUNT';
        } else {
            $summaryTitle = 'ALL TRANSACTIONS';
            $summaryDescription = 'Total recorded transactions';
            $amountTitle = 'TOTAL TRANSACTION AMOUNT';
        }
    @endphp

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
            --blue: #355779;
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

        button, input, select {
            font: inherit;
        }

        a {
            text-decoration: none;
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
            color: var(--navy);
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

        /* SUMMARY */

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

        /* PANELS */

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

        .panel-heading > i {
            color: var(--gold);
            font-size: 16px;
            flex-shrink: 0;
        }

        /* FILTER FORM */

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .filter-group {
            min-width: 0;
        }

        .filter-group label {
            display: block;
            font-size: 8px;
            font-weight: 800;
            color: #8995a4;
            letter-spacing: .6px;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ba7b6;
            font-size: 12px;
        }

        .filter-input,
        .filter-select {
            width: 100%;
            height: 43px;
            border: 1px solid #e1e7ef;
            border-radius: 9px;
            outline: none;
            background: white;
            color: var(--navy);
            font-size: 10px;
            transition: .2s;
        }

        .filter-input {
            padding: 0 10px 0 34px;
        }

        .filter-select {
            padding: 0 10px;
            cursor: pointer;
        }

        .filter-input:focus,
        .filter-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(213,170,72,.12);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            grid-column: span 2;
        }

        .filter-btn,
        .reset-btn {
            min-height: 42px;
            flex: 1;
            padding: 10px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-size: 9px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .filter-btn {
            background: var(--navy);
            color: white;
            border: 1px solid var(--navy);
        }

        .filter-btn:hover {
            background: var(--navy2);
        }

        .reset-btn {
            background: #f2f4f7;
            color: #687589;
            border: 1px solid #e8edf3;
        }

        .reset-btn:hover {
            background: #e8edf3;
        }

        /* RECORD COUNT */

        .record-count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff8e8;
            color: #a47b25;
            border: 1px solid #f1e3c1;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* TRANSACTION LIST */

        .transaction-list {
            display: flex;
            flex-direction: column;
        }

        .transaction-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 16px 0;
            border-bottom: 1px solid #f0f2f5;
        }

        .transaction-item:last-child {
            border-bottom: none;
        }

        .transaction-left {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-width: 0;
            flex: 1;
        }

        .transaction-icon {
            width: 39px;
            height: 39px;
            min-width: 39px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 14px;
        }

        .transaction-icon.credit {
            color: var(--blue);
            background: #eaf1f9;
        }

        .transaction-icon.payment {
            color: var(--green);
            background: #e8f7ef;
        }

        .transaction-details {
            min-width: 0;
        }

        .transaction-details h4 {
            font-size: 10px;
            font-weight: 800;
            color: var(--navy);
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        .transaction-details p {
            font-size: 8px;
            color: var(--muted);
            margin-top: 5px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .transaction-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 7px;
        }

        .meta-tag {
            background: #f1f4f8;
            color: #718096;
            padding: 5px 7px;
            border-radius: 5px;
            font-size: 7px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .transaction-right {
            text-align: right;
            flex-shrink: 0;
        }

        .transaction-amount {
            font-size: 12px;
            font-weight: 900;
            color: var(--navy);
            overflow-wrap: anywhere;
        }

        .transaction-type {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 7px;
            font-weight: 800;
            margin-top: 7px;
        }

        .transaction-type.credit {
            background: #eaf1f9;
            color: var(--blue);
        }

        .transaction-type.payment {
            background: #e8f7ef;
            color: var(--green);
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

        /* PAGINATION */

        .pagination-wrapper {
            padding-top: 15px;
            border-top: 1px solid var(--border);
            margin-top: 5px;
            overflow-x: auto;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination-wrapper nav > div {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 3px;
        }

        .pagination-wrapper p {
            font-size: 9px;
            color: var(--muted);
        }

        .pagination-wrapper a,
        .pagination-wrapper span[aria-current="page"] span,
        .pagination-wrapper span[aria-disabled="true"] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border-radius: 7px;
            border: 1px solid var(--border);
            font-size: 9px;
            color: var(--navy);
        }

        .pagination-wrapper span[aria-current="page"] span {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
        }

        .pagination-wrapper a:hover {
            background: #fff6df;
            border-color: var(--gold);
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

        /* TABLET */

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

            .transaction-details h4 {
                font-size: 12px;
            }

            .transaction-details p {
                font-size: 10px;
            }

            .transaction-amount {
                font-size: 14px;
            }

            .bottom-nav {
                display: none;
            }
        }

        /* LAPTOP */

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

            .transaction-details h4 {
                font-size: 13px;
            }

            .transaction-details p {
                font-size: 10px;
            }

            .transaction-amount {
                font-size: 15px;
            }

            .bottom-nav {
                display: none;
            }
        }

        /* DESKTOP */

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
                padding: 38px;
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

            .transaction-item {
                padding: 20px 0;
            }

            .transaction-details h4 {
                font-size: 14px;
            }

            .transaction-details p {
                font-size: 11px;
            }

            .transaction-amount {
                font-size: 17px;
            }

            .transaction-type {
                font-size: 9px;
            }

            .filter-input,
            .filter-select {
                height: 47px;
                font-size: 12px;
            }

            .filter-btn,
            .reset-btn {
                font-size: 10px;
            }

            .bottom-nav {
                display: none;
            }
        }

        /* MOBILE */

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

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                grid-column: auto;
            }

            .transaction-item {
                gap: 8px;
            }

            .transaction-left {
                gap: 9px;
            }

            .transaction-icon {
                width: 34px;
                height: 34px;
                min-width: 34px;
                font-size: 12px;
            }

            .transaction-details h4 {
                font-size: 9px;
            }

            .transaction-details p {
                font-size: 8px;
            }

            .transaction-amount {
                font-size: 10px;
            }

            .transaction-type {
                font-size: 7px;
                padding: 5px 7px;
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

            .transaction-amount {
                font-size: 9px;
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
        a:focus-visible,
        input:focus-visible,
        select:focus-visible {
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

    <!-- SIDEBAR -->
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

            <a href="{{ route('debtor.transactions') }}"
               class="active"
               aria-current="page">
                <i class="fa-solid fa-receipt"></i>
                Transactions
            </a>

            <a href="{{ route('debtor.payment-history') }}">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Payment History
            </a>

            <a href="{{ route('debtor.notifications') }}">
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

                <p>
                    Contact your store owner if you have questions
                    about your account or transactions.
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
                    <i class="fa-solid fa-receipt"></i>
                    TRANSACTION HISTORY
                </div>

                <h1>
                    Your Account<br>
                    <span>Transactions</span>
                </h1>

                <p>
                    Monitor your credit transactions and recorded payments.
                    Review your transaction activities and account records
                    in one convenient place.
                </p>

            </div>

            <div class="welcome-icon">
                <i class="fa-solid fa-arrow-right-arrow-left"></i>
            </div>

        </section>

        <!-- TRANSACTION OVERVIEW -->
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

        <!-- SUMMARY CARDS -->
        <section class="info-grid">

            <div class="info-card">

                <div class="info-icon blue">
                    <i class="fa-solid fa-receipt"></i>
                </div>

                <div class="info-label">
                    {{ $summaryTitle }}
                </div>

                <div class="info-value">
                    {{ number_format($totalTransactions ?? 0) }}
                </div>

                <div class="info-description">
                    {{ $summaryDescription }}
                </div>

            </div>

            <div class="info-card">

                <div class="info-icon green">
                    <i class="fa-solid fa-peso-sign"></i>
                </div>

                <div class="info-label">
                    {{ $amountTitle }}
                </div>

                <div class="info-value">
                    ₱{{ number_format((float) ($totalAmount ?? 0), 2) }}
                </div>

                <div class="info-description">
                    Total amount based on your selected filter
                </div>

            </div>

        </section>

        <!-- FILTER PANEL -->
        <section class="panel">

            <div class="panel-heading">

                <div>
                    <h3>Filter Transactions</h3>
                    <p>Search records or select a transaction type.</p>
                </div>

                <i class="fa-solid fa-filter"></i>

            </div>

            <form action="{{ route('debtor.transactions') }}"
                  method="GET"
                  class="filter-form"
                  id="transactionFilterForm">

                <div class="filter-group">

                    <label for="search">
                        SEARCH TRANSACTIONS
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="filter-input"
                            placeholder="Search description, reference..."
                            value="{{ $searchValue }}"
                        >

                    </div>

                </div>

                <div class="filter-group">

                    <label for="type">
                        TRANSACTION TYPE
                    </label>

                    <select name="type"
                            id="type"
                            class="filter-select">

                        <option value=""
                            {{ $selectedType === '' ? 'selected' : '' }}>
                            All Types
                        </option>

                        <option value="credit"
                            {{ $selectedType === 'credit' ? 'selected' : '' }}>
                            Credit
                        </option>

                        <option value="payment"
                            {{ $selectedType === 'payment' ? 'selected' : '' }}>
                            Payment
                        </option>

                    </select>

                </div>

                <div class="filter-actions">

                    <button type="submit" class="filter-btn">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Apply Filter
                    </button>

                    <a href="{{ route('debtor.transactions') }}"
                       class="reset-btn">

                        <i class="fa-solid fa-rotate-left"></i>
                        Reset

                    </a>

                </div>

            </form>

        </section>

        <!-- TRANSACTION RECORDS -->
        <section class="panel">

            <div class="panel-heading">

                <div>
                    <h3>Transaction Records</h3>
                    <p>Your recorded credit and payment activities.</p>
                </div>

                <div class="record-count">
                    <i class="fa-solid fa-list"></i>
                    {{ number_format($transactions->total()) }} RECORDS
                </div>

            </div>

            @if(isset($tableUnavailable) && $tableUnavailable)

                <div class="notice">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Transaction records could not be loaded.
                    Please check your database configuration.
                </div>

                <div class="empty-state">

                    <div class="empty-icon">
                        <i class="fa-solid fa-database"></i>
                    </div>

                    <h3>Transaction Records Unavailable</h3>

                    <p>
                        Please check your transactions table and database configuration.
                    </p>

                </div>

            @elseif($transactions->count() > 0)

                <div class="transaction-list">

                    @foreach($transactions as $transaction)

                        @php
                            $transactionType = strtolower(
                                trim((string) ($transaction->type ?? ''))
                            );

                            $isPayment = str_contains($transactionType, 'payment')
                                || str_contains($transactionType, 'paid');

                            $isCredit = str_contains($transactionType, 'credit')
                                || str_contains($transactionType, 'borrow');

                            $displayType = $isPayment
                                ? 'Payment'
                                : ($isCredit ? 'Credit' : ucfirst($transactionType));

                            $iconClass = $isPayment ? 'payment' : 'credit';

                            $transactionIcon = $isPayment
                                ? 'fa-wallet'
                                : 'fa-file-invoice-dollar';

                            $transactionAmount = (float) (
                                $transaction->amount ?? 0
                            );

                            $transactionDate = !empty($transaction->created_at)
                                ? \Carbon\Carbon::parse(
                                    $transaction->created_at
                                )->format('M d, Y h:i A')
                                : 'Date unavailable';
                        @endphp

                        <div class="transaction-item">

                            <div class="transaction-left">

                                <div class="transaction-icon {{ $iconClass }}">
                                    <i class="fa-solid {{ $transactionIcon }}"></i>
                                </div>

                                <div class="transaction-details">

                                    <h4>
                                        {{ $transaction->description ?? $displayType . ' Transaction' }}
                                    </h4>

                                    <p>
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ $transactionDate }}
                                    </p>

                                    <div class="transaction-meta">

                                        <span class="meta-tag">
                                            <i class="fa-solid fa-tag"></i>
                                            {{ $displayType }}
                                        </span>

                                        @if(!empty($transaction->quantity))

                                            <span class="meta-tag">
                                                <i class="fa-solid fa-box"></i>
                                                Quantity: {{ $transaction->quantity }}
                                            </span>

                                        @endif

                                        @if(!empty($transaction->payment_method))

                                            <span class="meta-tag">
                                                <i class="fa-solid fa-credit-card"></i>
                                                {{ ucfirst($transaction->payment_method) }}
                                            </span>

                                        @endif

                                        @if(!empty($transaction->payment_reference))

                                            <span class="meta-tag">
                                                Reference: {{ $transaction->payment_reference }}
                                            </span>

                                        @endif

                                    </div>

                                </div>

                            </div>

                            <div class="transaction-right">

                                <div class="transaction-amount">
                                    ₱{{ number_format($transactionAmount, 2) }}
                                </div>

                                <span class="transaction-type {{ $iconClass }}">
                                    {{ strtoupper($displayType) }}
                                </span>

                            </div>

                        </div>

                    @endforeach

                </div>

                <!-- PAGINATION -->
                @if($transactions->hasPages())

                    <div class="pagination-wrapper">

                        {{ $transactions->withQueryString()->links() }}

                    </div>

                @endif

            @else

                <div class="empty-state">

                    <div class="empty-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>

                    <h3>No Transactions Found</h3>

                    <p>

                        @if($searchValue || $selectedType)

                            No transactions match your selected filter.
                            Try changing your search or transaction type.

                        @else

                            You don't have any recorded transactions yet.

                        @endif

                    </p>

                </div>

            @endif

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

        <a href="{{ route('debtor.transactions') }}" class="active">
            <i class="fa-solid fa-receipt"></i>
            <span>Transactions</span>
        </a>

        <button type="button"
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

        // OPEN AND CLOSE MENU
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

        // CLOSE MENU
        function closeMenu() {

            sidebar.classList.remove('show');
            overlay.classList.remove('show');

            document.body.classList.remove('menu-open');

            if (menuButton) {

                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.setAttribute('aria-label', 'Open menu');

            }
        }

        // ESCAPE KEY
        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {
                closeMenu();
            }

        });

        // CLOSE MENU AFTER NAVIGATION
        sidebar.querySelectorAll('.menu-links a').forEach(function(link) {

            link.addEventListener('click', function() {
                closeMenu();
            });

        });

        // AUTOMATICALLY APPLY TYPE FILTER
        document.getElementById('type').addEventListener('change', function() {

            document.getElementById('transactionFilterForm').submit();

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