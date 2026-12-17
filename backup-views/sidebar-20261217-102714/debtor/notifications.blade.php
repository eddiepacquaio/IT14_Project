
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
            --shadow:0 5px 18px rgba(23,41,67,.045);
        }

        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Inter',sans-serif;
        }

        html {
            scroll-behavior:smooth;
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

        button {
            font-family:inherit;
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

        /* HEADER */

        .app-header {
            width:100%;
            max-width:1180px;
            margin:auto;
            padding:20px 30px 15px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .header-actions {
            display:flex;
            align-items:center;
            gap:10px;
        }

        .icon-button {
            width:43px;
            height:43px;
            border:1px solid var(--border);
            border-radius:13px;
            background:white;
            color:var(--navy);
            font-size:16px;
            cursor:pointer;
            display:grid;
            place-items:center;
            transition:.2s;
        }

        .icon-button:hover {
            background:var(--navy);
            color:white;
        }

        .avatar {
            width:43px;
            height:43px;
            border-radius:13px;
            background:linear-gradient(135deg,#fff5dc,#e6c46e);
            display:grid;
            place-items:center;
            color:var(--navy);
            font-size:15px;
        }

        /* MAIN */

        .main {
            width:100%;
            max-width:1180px;
            margin:auto;
            padding:5px 30px 45px;
        }

        .date-label {
            color:var(--muted);
            font-size:11px;
            font-weight:700;
            margin:5px 0 18px;
        }

        /* FLASH MESSAGES */

        .flash-message {
            padding:13px 16px;
            margin-bottom:16px;
            border-radius:11px;
            font-size:12px;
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

        /* WELCOME */

        .welcome {
            position:relative;
            overflow:hidden;
            background:linear-gradient(135deg,#355779,#172943 80%);
            border-radius:23px;
            padding:34px 35px;
            color:white;
            margin-bottom:30px;
            box-shadow:0 12px 28px rgba(23,41,67,.15);
        }

        .welcome::before {
            content:"";
            position:absolute;
            width:260px;
            height:260px;
            border-radius:50%;
            background:rgba(213,170,72,.12);
            right:-75px;
            top:-130px;
        }

        .welcome::after {
            content:"";
            position:absolute;
            width:150px;
            height:150px;
            border-radius:50%;
            background:rgba(255,255,255,.035);
            right:130px;
            bottom:-100px;
        }

        .welcome-content {
            position:relative;
            z-index:2;
        }

        .welcome-tag {
            display:inline-flex;
            align-items:center;
            gap:8px;
            background:rgba(213,170,72,.17);
            border:1px solid rgba(213,170,72,.3);
            color:#f1d48d;
            padding:8px 13px;
            border-radius:30px;
            font-size:10px;
            font-weight:800;
            letter-spacing:1px;
            margin-bottom:17px;
        }

        .welcome h1 {
            font-size:clamp(25px,3vw,35px);
            font-weight:900;
            line-height:1.35;
        }

        .welcome h1 span {
            color:var(--gold);
        }

        .welcome p {
            color:#c7d3df;
            font-size:12px;
            line-height:1.9;
            margin-top:11px;
            max-width:500px;
        }

        .welcome-contact {
            display:inline-flex;
            align-items:center;
            gap:9px;
            color:#f1d48d;
            font-size:12px;
            font-weight:700;
            margin-top:19px;
        }

        /* SECTION HEADINGS */

        .section-heading {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-bottom:16px;
        }

        .section-heading h2 {
            font-size:19px;
            font-weight:900;
        }

        .section-heading p {
            font-size:11px;
            color:var(--muted);
            margin-top:6px;
        }

        .account-tag {
            background:#fff8e8;
            color:#a47b25;
            border:1px solid #f1e3c1;
            padding:9px 12px;
            border-radius:10px;
            font-size:10px;
            font-weight:800;
            white-space:nowrap;
        }

        /* INFORMATION CARDS */

        .info-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:16px;
            margin-bottom:28px;
        }

        .info-card {
            min-width:0;
            background:white;
            border:1px solid var(--border);
            border-radius:17px;
            padding:21px 20px;
            box-shadow:var(--shadow);
            transition:transform .2s,box-shadow .2s;
        }

        .info-card:hover {
            transform:translateY(-3px);
            box-shadow:0 10px 25px rgba(23,41,67,.08);
        }

        .info-icon {
            width:43px;
            height:43px;
            display:grid;
            place-items:center;
            border-radius:13px;
            margin-bottom:16px;
            font-size:17px;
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
            font-size:10px;
            font-weight:800;
            letter-spacing:.5px;
        }

        .info-value {
            margin-top:8px;
            font-size:27px;
            font-weight:900;
        }

        .info-description {
            color:#a2acb8;
            font-size:10px;
            line-height:1.6;
            margin-top:6px;
        }

        /* PANELS */

        .panel {
            background:white;
            border:1px solid var(--border);
            border-radius:19px;
            padding:24px;
            margin-bottom:18px;
            box-shadow:var(--shadow);
        }

        .panel-heading {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-bottom:19px;
        }

        .panel-heading h3 {
            font-size:16px;
            font-weight:900;
        }

        .panel-heading p {
            color:var(--muted);
            font-size:10px;
            margin-top:6px;
            line-height:1.7;
        }

        .panel-heading > i {
            color:var(--gold);
            font-size:20px;
        }

        .unread-badge {
            background:#fff1ef;
            color:var(--red);
            border:1px solid #f8d9d5;
            padding:8px 12px;
            border-radius:20px;
            font-size:10px;
            font-weight:800;
            white-space:nowrap;
        }

        /* FILTERS */

        .filter-container {
            display:flex;
            align-items:center;
            gap:8px;
            overflow-x:auto;
            padding:3px 1px 14px;
            margin-bottom:8px;
            scrollbar-width:thin;
            scrollbar-color:#e1e5eb transparent;
        }

        .filter-container::-webkit-scrollbar {
            height:4px;
        }

        .filter-container::-webkit-scrollbar-thumb {
            background:#e1e5eb;
            border-radius:10px;
        }

        .filter-btn {
            border:1px solid var(--border);
            background:#fff;
            color:#8491a1;
            border-radius:30px;
            padding:10px 15px;
            font-size:10px;
            font-weight:800;
            cursor:pointer;
            white-space:nowrap;
            transition:.2s;
        }

        .filter-btn:hover {
            border-color:var(--gold);
            color:#a47b25;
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
            font-size:10px;
            font-weight:800;
            cursor:pointer;
            white-space:nowrap;
        }

        .mark-read:hover {
            color:var(--navy);
        }

        /* NOTIFICATION LIST */

        .notice-list {
            display:flex;
            flex-direction:column;
        }

        .notice {
            position:relative;
            display:flex;
            align-items:flex-start;
            gap:15px;
            padding:20px 13px;
            border-bottom:1px solid #f0f2f5;
            border-radius:11px;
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
            width:47px;
            height:47px;
            flex-shrink:0;
            border-radius:14px;
            display:grid;
            place-items:center;
            font-size:17px;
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
            gap:10px;
        }

        .notice-content h4 {
            font-size:13px;
            line-height:1.6;
            font-weight:800;
            color:var(--navy);
            overflow-wrap:anywhere;
        }

        .notice-content p {
            color:#8491a1;
            font-size:11px;
            line-height:1.8;
            margin-top:7px;
            overflow-wrap:anywhere;
        }

        .notice-time {
            display:flex;
            flex-wrap:wrap;
            align-items:center;
            gap:7px;
            color:#a1aab5;
            font-size:9px;
            margin-top:11px;
        }

        .notice-time a {
            color:#b58b35;
            text-decoration:none;
            font-weight:800;
        }

        .notice-time a:hover {
            text-decoration:underline;
        }

        .unread-dot {
            width:8px;
            height:8px;
            min-width:8px;
            border-radius:50%;
            background:var(--gold);
            margin-top:6px;
        }

        .notice.read .unread-dot {
            visibility:hidden;
        }

        .notice-category {
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:6px 9px;
            border-radius:20px;
            font-size:8px;
            font-weight:800;
            margin-top:9px;
            background:#f1f5f9;
            color:#65758a;
        }

        .notice-actions {
            display:flex;
            flex-wrap:wrap;
            gap:8px;
            margin-top:12px;
        }

        .notice-action-form {
            display:inline-flex;
        }

        .notice-action-btn {
            border:1px solid #e8ecf1;
            background:white;
            color:#7b8795;
            border-radius:8px;
            padding:8px 11px;
            font-size:9px;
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

        /* EMPTY STATE */

        .empty-state {
            display:none;
            text-align:center;
            padding:45px 20px;
        }

        .empty-state i {
            font-size:37px;
            color:#d5aa48;
            margin-bottom:15px;
        }

        .empty-state h4 {
            font-size:14px;
            margin-bottom:8px;
        }

        .empty-state p {
            font-size:11px;
            color:var(--muted);
            line-height:1.8;
            max-width:380px;
            margin:auto;
        }

        /* INFORMATION ROWS */

        .account-row {
            display:flex;
            align-items:center;
            gap:15px;
            padding:16px 0;
            border-bottom:1px solid #f0f2f5;
        }

        .account-row:last-child {
            border-bottom:none;
        }

        .row-icon {
            width:42px;
            height:42px;
            flex-shrink:0;
            border-radius:12px;
            background:#fff5dc;
            color:#bd9132;
            display:grid;
            place-items:center;
            font-size:15px;
        }

        .row-info h4 {
            font-size:12px;
            font-weight:800;
        }

        .row-info p {
            font-size:10px;
            color:var(--muted);
            margin-top:5px;
            line-height:1.7;
        }

        /* FOOTER */

        .footer {
            text-align:center;
            padding:20px 0 10px;
            color:#a1aab5;
            font-size:10px;
            line-height:1.9;
        }

        .footer span {
            color:#b28a36;
            font-weight:800;
        }

        /* SIDEBAR */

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
            width:min(320px,85vw);
            height:100%;
            background:linear-gradient(180deg,#172943,#102035);
            color:white;
            padding:25px 21px;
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
            margin-bottom:30px;
        }

        .sidebar .brand-name {
            color:white;
        }

        .sidebar .brand-logo {
            background:white;
            padding:3px;
        }

        .close-menu {
            width:38px;
            height:38px;
            border:1px solid rgba(255,255,255,.12);
            background:rgba(255,255,255,.08);
            color:white;
            border-radius:11px;
            cursor:pointer;
        }

        .menu-label {
            color:#8292a7;
            font-size:10px;
            font-weight:800;
            letter-spacing:1.4px;
            margin:12px 0 13px;
        }

        .menu-links {
            display:flex;
            flex-direction:column;
            gap:7px;
        }

        .menu-links a {
            display:flex;
            align-items:center;
            gap:13px;
            padding:14px;
            color:#bdc9d7;
            text-decoration:none;
            border-radius:11px;
            font-size:12px;
            font-weight:600;
            transition:.2s;
        }

        .menu-links a i {
            width:20px;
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
            padding:16px;
            margin:20px 0;
            border:1px solid rgba(255,255,255,.1);
            background:rgba(255,255,255,.07);
            border-radius:13px;
        }

        .help-card i {
            color:var(--gold);
            margin-bottom:9px;
        }

        .help-card h4 {
            font-size:12px;
            margin-bottom:7px;
        }

        .help-card p {
            color:#a9b7c8;
            font-size:10px;
            line-height:1.7;
        }

        .logout-form {
            width:100%;
        }

        .logout-btn {
            width:100%;
            padding:14px;
            border:1px solid rgba(214,69,69,.2);
            border-radius:11px;
            background:rgba(214,69,69,.13);
            color:#ffaaaa;
            font-size:12px;
            font-weight:800;
            cursor:pointer;
        }

        /* MOBILE BOTTOM NAVIGATION */

        .bottom-nav {
            position:fixed;
            z-index:900;
            bottom:0;
            left:0;
            right:0;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            padding:10px 8px calc(10px + env(safe-area-inset-bottom));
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
            gap:5px;
            color:#94a0ae;
            text-decoration:none;
            font-size:9px;
            font-weight:700;
            cursor:pointer;
            min-height:45px;
        }

        .bottom-nav i {
            font-size:17px;
        }

        .bottom-nav .active {
            color:#bd9132;
        }

        body.menu-open {
            overflow:hidden;
        }

        /* =====================================
           SMALL MOBILE - UP TO 360PX
        ===================================== */

        @media(max-width:360px) {
            .app-header {
                padding:12px 12px 9px;
            }

            .brand-logo {
                width:33px;
                height:33px;
            }

            .brand-name {
                font-size:15px;
            }

            .avatar,
            .icon-button {
                width:34px;
                height:34px;
            }

            .main {
                padding:5px 12px calc(90px + env(safe-area-inset-bottom));
            }

            .welcome {
                padding:18px 15px;
                border-radius:16px;
            }

            .welcome h1 {
                font-size:20px;
            }

            .welcome p {
                font-size:9px;
            }

            .section-heading h2 {
                font-size:14px;
            }

            .section-heading p {
                font-size:9px;
            }

            .account-tag {
                padding:7px;
                font-size:8px;
            }

            .info-grid {
                gap:8px;
            }

            .info-card {
                padding:12px 10px;
            }

            .info-icon {
                width:32px;
                height:32px;
                font-size:12px;
            }

            .info-label {
                font-size:7px;
            }

            .info-value {
                font-size:18px;
            }

            .info-description {
                font-size:7px;
            }

            .panel {
                padding:13px 11px;
                border-radius:14px;
            }

            .panel-heading h3 {
                font-size:12px;
            }

            .panel-heading p {
                font-size:8px;
            }

            .unread-badge {
                padding:6px 7px;
                font-size:8px;
            }

            .filter-btn {
                padding:8px 10px;
                font-size:8px;
            }

            .notice {
                gap:8px;
                padding:13px 5px;
            }

            .notice-icon {
                width:32px;
                height:32px;
                border-radius:9px;
                font-size:12px;
            }

            .notice-content h4 {
                font-size:9px;
            }

            .notice-content p {
                font-size:8px;
            }

            .notice-time {
                font-size:7px;
            }

            .notice-action-btn {
                padding:6px 7px;
                font-size:7px;
            }

            .row-icon {
                width:32px;
                height:32px;
            }

            .row-info h4 {
                font-size:9px;
            }

            .row-info p {
                font-size:8px;
            }
        }

        /* =====================================
           MOBILE - 361PX TO 768PX
        ===================================== */

        @media(min-width:361px) and (max-width:768px) {
            .app-header,
            .main {
                width:100%;
                max-width:560px;
            }

            .app-header {
                padding:15px 18px 11px;
            }

            .brand-logo {
                width:37px;
                height:37px;
            }

            .brand-name {
                font-size:17px;
            }

            .avatar,
            .icon-button {
                width:38px;
                height:38px;
            }

            .main {
                padding:5px 18px calc(95px + env(safe-area-inset-bottom));
            }

            .welcome {
                padding:23px 20px;
                border-radius:18px;
            }

            .welcome h1 {
                font-size:23px;
            }

            .welcome p,
            .welcome-contact {
                font-size:10px;
            }

            .section-heading h2 {
                font-size:15px;
            }

            .info-grid {
                gap:11px;
            }

            .info-card {
                padding:15px 13px;
            }

            .info-value {
                font-size:21px;
            }

            .panel {
                padding:17px 14px;
            }

            .notice {
                gap:10px;
                padding:15px 7px;
            }

            .notice-icon {
                width:38px;
                height:38px;
                border-radius:11px;
                font-size:13px;
            }

            .notice-content h4 {
                font-size:10px;
            }

            .notice-content p {
                font-size:9px;
            }

            .sidebar {
                width:min(290px,85vw);
            }
        }

        /* =====================================
           TABLET - 769PX TO 1024PX
        ===================================== */

        @media(min-width:769px) and (max-width:1024px) {
            .app-header {
                max-width:900px;
                padding:22px 28px 16px;
            }

            .main {
                max-width:900px;
                padding:5px 28px 40px;
            }

            .welcome {
                padding:30px;
            }

            .welcome h1 {
                font-size:29px;
            }

            .info-grid {
                grid-template-columns:repeat(2,minmax(0,1fr));
                gap:17px;
            }

            .info-card {
                padding:20px;
            }

            .info-value {
                font-size:25px;
            }

            .panel {
                padding:22px;
            }

            .notice {
                padding:19px 12px;
            }

            .notice-content h4 {
                font-size:12px;
            }

            .notice-content p {
                font-size:10px;
            }

            .bottom-nav {
                display:none;
            }
        }

        /* =====================================
           LAPTOP - 1025PX TO 1366PX
        ===================================== */

        @media(min-width:1025px) and (max-width:1366px) {
            .app-header {
                max-width:1120px;
                padding:22px 32px 17px;
            }

            .main {
                max-width:1120px;
                padding:5px 32px 45px;
            }

            .welcome {
                padding:32px;
            }

            .info-grid {
                grid-template-columns:repeat(2,minmax(0,1fr));
                gap:18px;
            }

            .info-card {
                padding:22px;
            }

            .panel {
                padding:24px;
            }

            .bottom-nav {
                display:none;
            }
        }

        /* =====================================
           DESKTOP - ABOVE 1366PX
        ===================================== */

        @media(min-width:1367px) {
            .app-header {
                max-width:1400px;
                padding:27px 45px 20px;
            }

            .main {
                max-width:1400px;
                padding:7px 45px 55px;
            }

            .welcome {
                padding:40px;
                border-radius:25px;
                margin-bottom:35px;
            }

            .welcome h1 {
                font-size:38px;
            }

            .welcome p {
                font-size:13px;
                max-width:570px;
            }

            .section-heading h2 {
                font-size:21px;
            }

            .info-grid {
                gap:20px;
            }

            .info-card {
                padding:25px;
            }

            .info-value {
                font-size:30px;
            }

            .panel {
                padding:30px;
                margin-bottom:22px;
            }

            .notice {
                padding:23px 16px;
            }

            .notice-icon {
                width:52px;
                height:52px;
                font-size:19px;
            }

            .notice-content h4 {
                font-size:14px;
            }

            .notice-content p {
                font-size:12px;
            }

            .bottom-nav {
                display:none;
            }
        }

        /* REDUCED MOTION */

        @media(prefers-reduced-motion:reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior:auto !important;
                transition:none !important;
                animation:none !important;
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

            <div class="info-value" id="totalCount">
                {{ $totalNotifications }}
            </div>

            <div class="info-description">
                Account updates displayed
            </div>

        </div>

        <div class="info-card">

            <div class="info-icon green">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>

            <div class="info-label">UNREAD NOTIFICATIONS</div>

            <div class="info-value" id="unreadCount">
                {{ $unreadNotifications }}
            </div>

            <div class="info-description">
                Updates you have not read
            </div>

        </div>

    </section>

    <!-- RECENT NOTIFICATIONS -->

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

            <div style="font-size:11px;font-weight:800;">
                Filter notifications
            </div>

            @if($unreadNotifications > 0)
                <form method="POST"
                      action="{{ route('debtor.notifications.read-all') }}"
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

                    <p>
                        Your account updates will appear here when a credit
                        or payment is recorded.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="empty-state" id="emptyState">

            <i class="fa-regular fa-bell-slash"></i>

            <h4>No notifications found</h4>

            <p>
                There are no notifications in this category right now.
            </p>

        </div>

    </section>

    <!-- STAY INFORMED -->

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

                <p>
                    Notifications are based on payments recorded by your store owner.
                </p>

            </div>

        </div>

        <div class="account-row">

            <div class="row-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>

            <div class="row-info">

                <h4>Credit Updates</h4>

                <p>
                    Notifications appear when a new credit transaction is recorded.
                </p>

            </div>

        </div>

        <div class="account-row">

            <div class="row-icon">
                <i class="fa-solid fa-flag"></i>
            </div>

            <div class="row-info">

                <h4>Important Notifications</h4>

                <p>
                    Use the flag button to keep important account updates easy to find.
                </p>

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

    <button type="button" class="active" onclick="toggleMenu()">
        <i class="fa-solid fa-bars"></i>
        <span>More</span>
    </button>

</nav>

<script>
    /* =====================================
       SIDEBAR MENU
    ===================================== */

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

    /* =====================================
       NOTIFICATION FILTERS
    ===================================== */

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

    /* =====================================
       INITIAL NOTIFICATION COUNTERS
    ===================================== */

    function updateUnreadCount() {

        const unread = document.querySelectorAll(
            '.notice[data-read="0"]'
        ).length;

        document.getElementById('unreadCount').textContent = unread;

        const badge = document.getElementById('unreadBadge');

        badge.innerHTML =
            '<i class="fa-solid fa-circle"></i> ' + unread + ' New';

        badge.style.display = unread > 0 ? 'inline-flex' : 'none';
    }

    updateUnreadCount();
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
