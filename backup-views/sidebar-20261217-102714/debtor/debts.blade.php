
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#172943">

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
            --white: #ffffff;
            --shadow: 0 8px 25px rgba(23,41,67,.045);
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

        /* BRAND */

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            object-fit: contain;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 900;
            letter-spacing: -.8px;
            white-space: nowrap;
        }

        .brand-name span {
            color: var(--gold);
        }

        /* HEADER */

        .app-header {
            width: 100%;
            max-width: 1180px;
            margin: auto;
            padding: 20px 30px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .icon-button {
            width: 44px;
            height: 44px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: white;
            color: var(--navy);
            font-size: 16px;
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
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: linear-gradient(135deg, #fff5dc, #e6c46e);
            display: grid;
            place-items: center;
            color: var(--navy);
            font-size: 16px;
        }

        /* MAIN */

        .main {
            width: 100%;
            max-width: 1180px;
            margin: auto;
            padding: 8px 30px 45px;
        }

        .date-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            margin: 5px 0 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* WELCOME */

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #355779, #172943 80%);
            border-radius: 25px;
            padding: 35px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(23,41,67,.14);
        }

        .welcome::before {
            content: "";
            position: absolute;
            width: 270px;
            height: 270px;
            border-radius: 50%;
            background: rgba(213,170,72,.12);
            right: -70px;
            top: -135px;
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255,255,255,.035);
            right: 120px;
            bottom: -110px;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(213,170,72,.17);
            border: 1px solid rgba(213,170,72,.3);
            color: #f1d48d;
            padding: 9px 14px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            margin-bottom: 18px;
        }

        .welcome h1 {
            font-size: clamp(27px, 3vw, 36px);
            font-weight: 900;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .welcome h1 span {
            color: var(--gold);
        }

        .welcome p {
            color: #c7d3df;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 12px;
            max-width: 650px;
        }

        .welcome-contact {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #f1d48d;
            font-size: 13px;
            font-weight: 700;
            margin-top: 18px;
        }

        /* SECTION */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 16px;
        }

        .section-heading h2 {
            font-size: 20px;
            font-weight: 900;
        }

        .section-heading p {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
        }

        .account-tag {
            background: #fff8e8;
            color: #a47b25;
            border: 1px solid #f1e3c1;
            padding: 9px 13px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* DEBT SUMMARY */

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .info-card {
            min-width: 0;
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 22px 20px;
            box-shadow: var(--shadow);
            transition: transform .2s, box-shadow .2s;
        }

        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(23,41,67,.08);
        }

        .info-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            margin-bottom: 15px;
            font-size: 17px;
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
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .info-value {
            margin-top: 9px;
            font-size: 20px;
            font-weight: 900;
            overflow-wrap: anywhere;
            line-height: 1.5;
        }

        .info-description {
            color: #a2acb8;
            font-size: 10px;
            line-height: 1.6;
            margin-top: 6px;
        }

        /* PANELS */

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 19px;
            padding: 23px 22px;
            margin-bottom: 18px;
            box-shadow: var(--shadow);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .panel-heading h3 {
            font-size: 16px;
            font-weight: 900;
        }

        .panel-heading i {
            color: var(--gold);
            font-size: 19px;
        }

        .panel-subtitle {
            font-size: 11px;
            color: var(--muted);
            margin-top: 6px;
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
            font-size: 10px;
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
            -webkit-overflow-scrolling: touch;
            border-radius: 10px;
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
            font-size: 10px;
            font-weight: 800;
            padding: 15px 12px;
            white-space: nowrap;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 11px;
            color: #596477;
        }

        td strong {
            color: var(--navy);
            font-size: 12px;
        }

        .status {
            display: inline-block;
            background: #e8f7ef;
            color: var(--green);
            padding: 8px 11px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status.due {
            background: #fff0df;
            color: #b66a20;
        }

        .empty-state {
            text-align: center;
            padding: 30px 15px;
            color: var(--muted);
        }

        .empty-state strong {
            display: block;
            color: var(--navy);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 11px;
            line-height: 1.8;
        }

        .activity-icon {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: #fff8e8;
            color: #c39432;
            font-size: 20px;
            margin: 0 auto 14px;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            padding: 22px 0 10px;
            color: #a1aab5;
            font-size: 10px;
            line-height: 1.9;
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
            width: 320px;
            max-width: 88vw;
            height: 100%;
            background: linear-gradient(180deg, #172943, #102035);
            color: white;
            padding: 27px 22px;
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
            margin-bottom: 30px;
        }

        .sidebar .brand-name {
            color: white;
        }

        .sidebar .brand-logo {
            background: white;
            padding: 3px;
        }

        .close-menu {
            width: 39px;
            height: 39px;
            border: 1px solid rgba(255,255,255,.12);
            background: rgba(255,255,255,.08);
            color: white;
            border-radius: 11px;
            cursor: pointer;
            font-size: 15px;
        }

        .menu-label {
            color: #8292a7;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            margin: 12px 0 14px;
        }

        .menu-links {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu-links a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px;
            color: #bdc9d7;
            text-decoration: none;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .menu-links a:hover {
            background: rgba(255,255,255,.08);
        }

        .menu-links a i {
            width: 20px;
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
            padding: 17px;
            margin: 22px 0;
            border: 1px solid rgba(255,255,255,.1);
            background: rgba(255,255,255,.07);
            border-radius: 14px;
        }

        .help-card i {
            color: var(--gold);
            margin-bottom: 10px;
            font-size: 17px;
        }

        .help-card h4 {
            font-size: 12px;
            margin-bottom: 7px;
        }

        .help-card p {
            color: #a9b7c8;
            font-size: 10px;
            line-height: 1.7;
        }

        .logout-form {
            width: 100%;
        }

        .logout-btn {
            width: 100%;
            padding: 15px;
            border: 1px solid rgba(214,69,69,.2);
            border-radius: 12px;
            background: rgba(214,69,69,.13);
            color: #ffaaaa;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .logout-btn:hover {
            background: rgba(214,69,69,.25);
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
            padding: 11px 8px calc(11px + env(safe-area-inset-bottom));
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
            gap: 5px;
            color: #94a0ae;
            text-decoration: none;
            font-size: 9px;
            font-weight: 700;
            cursor: pointer;
            min-height: 45px;
        }

        .bottom-nav i {
            font-size: 18px;
        }

        .bottom-nav .active {
            color: #bd9132;
        }

        body.menu-open {
            overflow: hidden;
        }

        /* SMALL MOBILE: 320px - 399px */

        @media (max-width: 399px) {

            .app-header {
                padding: 12px 13px 10px;
            }

            .brand {
                gap: 8px;
            }

            .brand-logo {
                width: 33px;
                height: 33px;
            }

            .brand-name {
                font-size: 15px;
            }

            .avatar,
            .icon-button {
                width: 34px;
                height: 34px;
            }

            .header-actions {
                gap: 7px;
            }

            .main {
                padding: 5px 13px calc(88px + env(safe-area-inset-bottom));
            }

            .date-label {
                font-size: 10px;
                margin-bottom: 14px;
            }

            .welcome {
                padding: 19px 15px;
                border-radius: 17px;
                margin-bottom: 21px;
            }

            .welcome-tag {
                font-size: 8px;
                padding: 7px 10px;
                margin-bottom: 12px;
            }

            .welcome h1 {
                font-size: 20px;
            }

            .welcome p,
            .welcome-contact {
                font-size: 10px;
            }

            .section-heading h2 {
                font-size: 14px;
            }

            .section-heading p {
                font-size: 9px;
            }

            .account-tag {
                font-size: 8px;
                padding: 7px;
            }

            .info-grid {
                gap: 8px;
            }

            .info-card {
                padding: 12px 10px;
                border-radius: 13px;
            }

            .info-icon {
                width: 31px;
                height: 31px;
                font-size: 12px;
                margin-bottom: 10px;
            }

            .info-label {
                font-size: 7px;
            }

            .info-value {
                font-size: 13px;
            }

            .info-description {
                font-size: 7px;
            }

            .panel {
                padding: 14px 11px;
                border-radius: 14px;
            }

            .panel-heading h3 {
                font-size: 12px;
            }

            .panel-subtitle {
                font-size: 8px;
            }

            th {
                font-size: 8px;
                padding: 11px 8px;
            }

            td {
                font-size: 8px;
                padding: 12px 8px;
            }

            td strong {
                font-size: 9px;
            }

            .status {
                font-size: 7px;
                padding: 6px 8px;
            }

            .empty-state strong {
                font-size: 10px;
            }

            .empty-state p {
                font-size: 8px;
            }

            .footer {
                font-size: 8px;
            }
        }

        /* MOBILE: 400px - 599px */

        @media (min-width: 400px) and (max-width: 599px) {

            .app-header {
                max-width: 100%;
                padding: 14px 17px 11px;
            }

            .brand-logo {
                width: 36px;
                height: 36px;
            }

            .brand-name {
                font-size: 16px;
            }

            .avatar,
            .icon-button {
                width: 37px;
                height: 37px;
            }

            .main {
                max-width: 100%;
                padding: 5px 17px calc(92px + env(safe-area-inset-bottom));
            }

            .welcome {
                padding: 23px 20px;
                border-radius: 19px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .welcome p,
            .welcome-contact {
                font-size: 11px;
            }

            .section-heading h2 {
                font-size: 16px;
            }

            .info-card {
                padding: 15px 13px;
            }

            .info-value {
                font-size: 16px;
            }

            .panel {
                padding: 17px 14px;
            }

            .panel-heading h3 {
                font-size: 13px;
            }
        }

        /* TABLET PORTRAIT: 600px - 768px */

        @media (min-width: 600px) and (max-width: 768px) {

            .app-header {
                max-width: 720px;
                padding: 21px 28px 15px;
            }

            .brand-logo {
                width: 42px;
                height: 42px;
            }

            .brand-name {
                font-size: 19px;
            }

            .avatar,
            .icon-button {
                width: 43px;
                height: 43px;
            }

            .main {
                max-width: 720px;
                padding: 10px 28px calc(100px + env(safe-area-inset-bottom));
            }

            .date-label {
                font-size: 12px;
                margin-bottom: 20px;
            }

            .welcome {
                padding: 31px 28px;
                border-radius: 23px;
            }

            .welcome h1 {
                font-size: 30px;
            }

            .welcome p,
            .welcome-contact {
                font-size: 12px;
            }

            .section-heading h2 {
                font-size: 19px;
            }

            .section-heading p {
                font-size: 11px;
            }

            .info-grid {
                gap: 13px;
            }

            .info-card {
                padding: 19px;
            }

            .info-value {
                font-size: 18px;
            }

            .panel {
                padding: 21px;
            }

            .panel-heading h3 {
                font-size: 15px;
            }

            th {
                font-size: 10px;
            }

            td {
                font-size: 10px;
            }
        }

        /* TABLET LANDSCAPE / SMALL LAPTOP: 769px - 1024px */

        @media (min-width: 769px) and (max-width: 1024px) {

            .app-header {
                max-width: 940px;
                padding: 22px 35px 16px;
            }

            .main {
                max-width: 940px;
                padding: 10px 35px 40px;
            }

            .welcome {
                padding: 34px;
            }

            .welcome h1 {
                font-size: 32px;
            }

            .info-grid {
                gap: 17px;
            }

            .info-card {
                padding: 22px;
            }

            .info-value {
                font-size: 19px;
            }

            .panel {
                padding: 24px;
            }

            .bottom-nav {
                display: none;
            }
        }

        /* LAPTOP: 1025px - 1366px */

        @media (min-width: 1025px) and (max-width: 1366px) {

            .app-header {
                max-width: 1120px;
                padding: 23px 38px 17px;
            }

            .main {
                max-width: 1120px;
                padding: 10px 38px 40px;
            }

            .welcome {
                padding: 38px;
                border-radius: 25px;
            }

            .welcome h1 {
                font-size: 35px;
            }

            .welcome p {
                font-size: 13px;
            }

            .section-heading h2 {
                font-size: 21px;
            }

            .info-grid {
                gap: 18px;
            }

            .info-card {
                padding: 24px;
            }

            .info-value {
                font-size: 21px;
            }

            .panel {
                padding: 25px;
            }

            .panel-heading h3 {
                font-size: 17px;
            }

            th {
                font-size: 11px;
            }

            td {
                font-size: 12px;
            }

            .bottom-nav {
                display: none;
            }
        }

        /* DESKTOP: 1367px AND ABOVE */

        @media (min-width: 1367px) {

            .app-header {
                max-width: 1380px;
                padding: 28px 45px 20px;
            }

            .main {
                max-width: 1380px;
                padding: 12px 45px 55px;
            }

            .brand-logo {
                width: 48px;
                height: 48px;
            }

            .brand-name {
                font-size: 22px;
            }

            .avatar,
            .icon-button {
                width: 48px;
                height: 48px;
            }

            .date-label {
                font-size: 13px;
                margin-bottom: 23px;
            }

            .welcome {
                padding: 45px;
                border-radius: 29px;
                margin-bottom: 35px;
            }

            .welcome h1 {
                font-size: 40px;
            }

            .welcome p {
                font-size: 14px;
                max-width: 750px;
            }

            .welcome-tag {
                font-size: 11px;
                padding: 10px 16px;
            }

            .welcome-contact {
                font-size: 14px;
            }

            .section-heading {
                margin-bottom: 20px;
            }

            .section-heading h2 {
                font-size: 23px;
            }

            .section-heading p {
                font-size: 13px;
            }

            .account-tag {
                font-size: 11px;
                padding: 10px 15px;
            }

            .info-grid {
                gap: 20px;
                margin-bottom: 30px;
            }

            .info-card {
                padding: 28px;
                border-radius: 21px;
            }

            .info-icon {
                width: 48px;
                height: 48px;
                font-size: 19px;
            }

            .info-label {
                font-size: 11px;
            }

            .info-value {
                font-size: 24px;
            }

            .info-description {
                font-size: 11px;
            }

            .panel {
                padding: 29px;
                border-radius: 22px;
                margin-bottom: 22px;
            }

            .panel-heading h3 {
                font-size: 19px;
            }

            .panel-heading i {
                font-size: 21px;
            }

            .panel-subtitle {
                font-size: 12px;
            }

            th {
                font-size: 12px;
                padding: 17px 15px;
            }

            td {
                font-size: 13px;
                padding: 19px 15px;
            }

            td strong {
                font-size: 14px;
            }

            .status {
                font-size: 10px;
                padding: 9px 13px;
            }

            .empty-state {
                padding: 38px 20px;
            }

            .empty-state strong {
                font-size: 15px;
            }

            .empty-state p {
                font-size: 12px;
            }

            .activity-icon {
                width: 62px;
                height: 62px;
                font-size: 22px;
            }

            .footer {
                font-size: 11px;
                padding-top: 28px;
            }

            .bottom-nav {
                display: none;
            }
        }

        /* LANDSCAPE SHORT SCREENS */

        @media (max-height: 500px) and (orientation: landscape) {
            .sidebar {
                padding-top: 15px;
                padding-bottom: 15px;
            }

            .sidebar-top {
                margin-bottom: 15px;
            }

            .help-card {
                margin: 12px 0;
            }
        }

        /* REDUCED MOTION */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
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
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>

            <a href="{{ route('debtor.debts') }}" class="active" aria-current="page">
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
