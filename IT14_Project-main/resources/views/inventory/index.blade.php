
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Inventory | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --navy: #172B4D;
            --navy-light: #29456F;
            --navy-dark: #10213D;
            --gold: #D9A928;
            --gold-light: #F0C75E;
            --gold-soft: #FBF5E5;
            --cream: #F5F3ED;
            --white: #FFFFFF;
            --text: #27364B;
            --muted: #8993A3;
            --border: #E8E9EC;
            --green: #218653;
            --green-soft: #EAF6EF;
            --red: #D94B45;
            --red-soft: #FDEDEC;
            --orange: #DC8B28;
            --shadow: 0 8px 30px rgba(23,43,77,.06);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, sans-serif;
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select {
            font-family: inherit;
        }

        /* =====================================
           SIDEBAR - SAME AS DEBTORS PAGE
        ===================================== */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 245px;
            height: 100vh;
            padding: 25px 14px;
            background: var(--navy);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            transition: transform .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 34px;
        }

        .brand img {
            width: 43px;
            height: 43px;
            object-fit: contain;
            border-radius: 10px;
            background: white;
            padding: 3px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 900;
            letter-spacing: -.7px;
            color: white;
        }

        .brand-name span {
            color: var(--gold-light);
        }

        .menu-label {
            color: #9AABC2;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            padding: 0 14px;
            margin: 8px 0 13px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 47px;
            padding: 12px 14px;
            color: #D3DCE9;
            text-decoration: none;
            border-radius: 11px;
            border-left: 3px solid transparent;
            font-size: 12px;
            font-weight: 600;
            transition: .2s ease;
        }

        .nav-link i {
            width: 19px;
            text-align: center;
            font-size: 14px;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .nav-link.active {
            background: #344A69;
            border-left-color: var(--gold);
            color: white;
            font-weight: 800;
        }

        .nav-link.active i {
            color: var(--gold-light);
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 23px 10px 17px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--gold);
            color: var(--navy);
            font-size: 15px;
            font-weight: 900;
        }

        .profile-info {
            min-width: 0;
        }

        .profile-info strong {
            display: block;
            color: white;
            font-size: 11px;
            font-weight: 800;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .profile-info small {
            display: block;
            color: #A9B8CC;
            font-size: 10px;
            margin-top: 4px;
        }

        .logout-button {
            width: 100%;
            min-height: 42px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            border: 0;
            border-radius: 11px;
            background: #2B4161;
            color: white;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #405779;
        }

        /* MOBILE SIDEBAR */

        .mobile-menu-button {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            width: 43px;
            height: 43px;
            border: 0;
            border-radius: 11px;
            background: var(--navy);
            color: white;
            font-size: 17px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(10,20,35,.5);
            z-index: 900;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .main {
            width: calc(100% - 245px);
            max-width: 1600px;
            margin-left: 245px;
            padding: 34px 40px 55px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            margin-bottom: 32px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .date-display {
            display: flex;
            align-items: center;
            gap: 9px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 12px 15px;
            font-size: 11px;
            font-weight: 700;
            color: var(--navy);
            box-shadow: 0 3px 10px rgba(23,36,59,.03);
        }

        .date-display i {
            color: var(--gold);
        }

        /* BUTTONS */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 19px;
            border: none;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .25s;
        }

        .btn-primary {
            background: var(--gold);
            color: var(--navy);
            box-shadow: 0 5px 15px rgba(217,169,40,.22);
        }

        .btn-primary:hover {
            background: #e8b83c;
            color: var(--navy);
            transform: translateY(-3px);
            box-shadow: 0 9px 20px rgba(217,169,40,.3);
        }

        .btn-dark {
            background: var(--navy);
            color: white;
        }

        .btn-dark:hover {
            background: var(--navy-light);
            color: white;
            transform: translateY(-2px);
        }

        .btn-light {
            background: white;
            border: 1px solid var(--border);
            color: var(--navy);
        }

        .btn-light:hover {
            background: #f1f2f5;
        }

        /* ALERTS */

        .alert {
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 22px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            color: #126b49;
            background: #e7f7ef;
            border: 1px solid #c8ebd9;
        }

        .alert-error {
            color: #a92e2e;
            background: #fff0f0;
            border: 1px solid #f2cece;
        }

        /* INVENTORY INTRO */

        .inventory-intro {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 25px 28px;
            margin-bottom: 25px;
            border-radius: 16px;
            background: linear-gradient(115deg,#192e50,#304b70);
            color: white;
            box-shadow: 0 10px 25px rgba(25,46,80,.12);
        }

        .inventory-intro::before {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 35px solid rgba(255,255,255,.045);
            border-radius: 50%;
            right: 100px;
            top: -125px;
        }

        .inventory-intro::after {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            background: rgba(217,169,40,.10);
            border-radius: 50%;
            right: -45px;
            bottom: -95px;
        }

        .inventory-browser-heading {
            align-items: center;
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin: 0 0 20px;
        }

        .inventory-browser-heading h2 {
            color: var(--text);
            font-size: 19px;
            font-weight: 900;
        }

        .inventory-browser-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .inventory-browser-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-end;
        }

        .bulk-tool-links {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin: -7px 0 25px;
        }

        .bulk-tool-link {
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 60px;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
            box-shadow: var(--shadow);
            transition: border-color .2s, transform .2s;
        }

        .bulk-tool-link:hover {
            border-color: var(--gold);
            transform: translateY(-2px);
        }

        .bulk-tool-link i {
            color: #b98712;
            font-size: 16px;
        }

        .intro-content {
            position: relative;
            z-index: 2;
        }

        .intro-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255,255,255,.11);
            color: #f7d77c;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .intro-content h2 {
            font-size: 21px;
            font-weight: 900;
            letter-spacing: -.5px;
            margin-bottom: 7px;
        }

        .intro-content p {
            font-size: 11px;
            color: #c8d4e4;
            line-height: 1.7;
        }

        .intro-decoration {
            position: relative;
            z-index: 2;
            width: 85px;
            height: 85px;
            border-radius: 23px;
            background: rgba(217,169,40,.17);
            border: 1px solid rgba(217,169,40,.35);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 37px;
            transform: rotate(5deg);
        }

        /* SUMMARY CARDS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 19px;
            margin-bottom: 28px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 23px;
            box-shadow: var(--shadow);
            transition: .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(23,36,59,.10);
            border-color: #e4d5aa;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            right: -35px;
            bottom: -50px;
            width: 125px;
            height: 125px;
            background: var(--gold-soft);
            border-radius: 50%;
            opacity: .75;
            pointer-events: none;
        }

        .stat-card.red-card::after {
            background: #fff0f0;
        }

        .stat-card.green-card::after {
            background: #e9f7f0;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 1;
        }

        .stat-label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gold-soft);
            color: #b98712;
            font-size: 17px;
            transition: .3s;
        }

        .stat-card:hover .stat-icon {
            transform: rotate(-8deg) scale(1.08);
        }

        .red-card .stat-icon {
            background: #fff0f0;
            color: var(--red);
        }

        .green-card .stat-icon {
            background: #e9f7f0;
            color: var(--green);
        }

        .stat-value {
            margin-top: 18px;
            color: var(--navy);
            font-size: 29px;
            font-weight: 900;
            letter-spacing: -1px;
            position: relative;
            z-index: 1;
        }

        .stat-note {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
            position: relative;
            z-index: 1;
        }

        .stat-bottom {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 15px;
            font-size: 9px;
            color: var(--green);
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        /* STOCK SUMMARY BUTTONS */

        .stock-summary-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
            position: relative;
            z-index: 2;
        }

        .stock-summary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 11px;
            border-radius: 8px;
            font-size: 9px;
            font-weight: 800;
            transition: .2s;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .stock-summary-btn.low {
            color: #a96312;
            background: #fff4e5;
            border-color: #f5dfbd;
        }

        .stock-summary-btn.low:hover {
            background: #ffe9c9;
            transform: translateY(-2px);
        }

        .stock-summary-btn.out {
            color: #c13c3c;
            background: #fff0f0;
            border-color: #f2cece;
        }

        .stock-summary-btn.out:hover {
            background: #ffe1e1;
            transform: translateY(-2px);
        }

        /* INVENTORY PANEL */

        .inventory-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .panel-header {
            padding: 25px 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title h2 {
            color: var(--navy);
            font-size: 17px;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .panel-title h2 i {
            color: var(--gold);
        }

        .panel-title p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
        }

        .panel-tools {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #9aa3b1;
            font-size: 12px;
            pointer-events: none;
        }

        .search-box input {
            width: 245px;
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            padding: 0 13px 0 38px;
            font-size: 11px;
            color: var(--text);
            transition: .2s;
            background: #fcfcfd;
        }

        .search-box input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(217,169,40,.1);
            background: white;
        }

        .sr-only {
            clip: rect(0, 0, 0, 0);
            clip-path: inset(50%);
            height: 1px;
            overflow: hidden;
            position: absolute;
            white-space: nowrap;
            width: 1px;
        }

        .inventory-category-form {
            display: flex;
            min-width: 190px;
        }

        .inventory-category-form select {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--navy);
            cursor: pointer;
            font-size: 12px;
            min-height: 42px;
            padding: 8px 10px;
            width: 100%;
        }

        .inventory-category-form select:focus {
            border-color: var(--gold);
            outline: 2px solid rgba(217,169,40,.18);
        }

        /* STOCK FILTERS */

        .stock-filter-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            padding: 16px 25px;
            background: #fcfcfd;
            border-bottom: 1px solid var(--border);
        }

        .filter-label {
            font-size: 9px;
            font-weight: 900;
            color: #929baa;
            letter-spacing: .8px;
            margin-right: 5px;
        }

        .stock-filter-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 34px;
            padding: 8px 13px;
            border: 1px solid #e7e9ef;
            border-radius: 8px;
            background: white;
            color: #697487;
            font-size: 10px;
            font-weight: 800;
            cursor: pointer;
            transition: .22s ease;
        }

        .stock-filter-btn:hover {
            border-color: var(--gold);
            color: var(--navy);
            transform: translateY(-1px);
        }

        .stock-filter-btn.active {
            background: var(--navy);
            border-color: var(--navy);
            color: white;
            box-shadow: 0 4px 10px rgba(25,46,80,.16);
        }

        .filter-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 20px;
            background: rgba(0,0,0,.06);
            font-size: 8px;
        }

        .stock-filter-btn.active .filter-count {
            background: rgba(255,255,255,.18);
            color: white;
        }

        .product-selection-toolbar {
            align-items: center;
            background: var(--tt-surface, #fff);
            border: 1px solid var(--tt-border, var(--border));
            border-radius: 12px;
            color: var(--tt-muted, var(--muted));
            display: flex;
            gap: 14px;
            justify-content: space-between;
            margin: 0 0 14px;
            min-height: 66px;
            padding: 12px 16px;
        }

        .product-selection-message {
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .selection-edit-button[hidden] {
            display: none;
        }

        .product-selection-actions {
            align-items: center;
            display: flex;
            flex: 0 0 auto;
            gap: 10px;
        }

        .product-selection-delete-form[hidden] {
            display: none;
        }

        .selection-delete-button {
            background: var(--tt-surface-secondary, #fff0f0);
            border: 1px solid #f3c5c5;
            color: var(--red);
            height: 46px;
            min-height: 46px;
            padding: 0 16px;
            width: auto;
        }

        .product-grid {
            display: grid;
            gap: 13px;
            grid-template-columns: repeat(auto-fit, minmax(235px, 1fr));
            padding: 18px;
        }

        .product-card {
            background: var(--tt-surface, #fff);
            border: 1px solid var(--tt-border, var(--border));
            border-radius: 14px;
            min-width: 0;
            overflow: hidden;
            transition: border-color .2s, box-shadow .2s;
        }

        .product-card.is-selected {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(217, 169, 40, .2);
        }

        .product-select-card {
            background: transparent;
            border: 0;
            color: var(--tt-text, var(--text));
            cursor: pointer;
            display: block;
            min-height: 180px;
            padding: 16px;
            text-align: left;
            width: 100%;
        }

        .product-select-card:focus-visible {
            outline: 3px solid var(--gold);
            outline-offset: 2px;
        }

        .product-card-heading {
            align-items: center;
            display: flex;
            gap: 12px;
            min-width: 0;
        }

        .product-card-heading .product-icon {
            height: 48px;
            width: 48px;
        }

        .product-card-identity {
            min-width: 0;
        }

        .product-card-identity .product-name {
            font-size: 14px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .product-card-category {
            color: var(--tt-muted, var(--muted));
            display: block;
            font-size: 11px;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .product-card-selection-label {
            color: var(--gold);
            display: block;
            font-size: 10px;
            font-weight: 800;
            margin-top: 6px;
        }

        .product-card-facts {
            display: grid;
            gap: 10px 12px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin-top: 16px;
        }

        .product-card-fact {
            color: var(--tt-muted, var(--muted));
            display: flex;
            flex-direction: column;
            font-size: 10px;
            gap: 4px;
            min-width: 0;
        }

        .product-card-fact strong {
            color: var(--tt-text, var(--navy));
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .product-card-empty {
            background: var(--tt-surface, #fff);
            border: 1px solid var(--tt-border, var(--border));
            border-radius: 14px;
            grid-column: 1 / -1;
        }

        .product-icon {
            width: 41px;
            height: 41px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #fff5dc;
            color: #bd8b17;
            font-size: 16px;
        }

        .product-icon img {
            width: 100%;
            height: 100%;
            border-radius: inherit;
            object-fit: cover;
        }

        .product-name {
            font-size: 11px;
            color: var(--navy);
            font-weight: 800;
        }

        .stock-number {
            color: var(--navy);
            font-weight: 900;
        }

        .stock-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .stock-status.in-stock {
            color: var(--green);
            background: #e9f7f0;
        }

        .stock-status.low-stock {
            color: var(--orange);
            background: #fff4e5;
        }

        .stock-status.out-stock {
            color: var(--red);
            background: #fff0f0;
        }

        .stock-status i {
            font-size: 6px;
        }

        /* ACTION BUTTONS */

        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: white;
            color: var(--navy);
            cursor: pointer;
            font-size: 11px;
            transition: .22s;
        }

        .action-btn.delete:hover {
            background: #fff0f0;
            border-color: #f3c5c5;
            color: var(--red);
            transform: translateY(-2px);
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 65px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            background: var(--gold-soft);
            color: #bd8b17;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 26px;
        }

        .empty-state h3 {
            color: var(--navy);
            font-size: 16px;
            font-weight: 900;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 11px;
            margin: 9px 0 20px;
            line-height: 1.7;
        }

        .panel-footer {
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--muted);
            font-size: 10px;
            gap: 10px;
            background: #fcfcfd;
        }

        .panel-footer i {
            color: var(--gold);
            margin-right: 5px;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .main {
                padding: 28px 24px;
            }

            .stats-grid {
                gap: 12px;
            }

            .panel-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .panel-tools {
                flex-wrap: wrap;
                width: 100%;
            }

            .search-box {
                flex: 1 1 100%;
            }

            .search-box input {
                width: 100%;
            }

            .inventory-category-form {
                flex: 1 1 100%;
            }

            .bulk-tool-links {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .mobile-menu-button {
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .main {
                width: 100%;
                margin-left: 0;
                padding: 75px 15px 35px;
            }

            .topbar {
                align-items: flex-start;
                justify-content: flex-end;
                gap: 12px;
            }

            .topbar-right {
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .date-display {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .bulk-tool-links {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stat-card {
                padding: 19px;
            }

            .stat-value {
                font-size: 25px;
            }

            .inventory-intro {
                padding: 22px;
            }

            .inventory-browser-heading {
                align-items: stretch;
                flex-direction: column;
            }

            .inventory-browser-actions {
                justify-content: flex-start;
            }

            .intro-content h2 {
                font-size: 18px;
            }

            .intro-decoration {
                width: 60px;
                height: 60px;
                font-size: 25px;
            }

            .panel-header {
                padding: 19px;
            }

            .panel-tools {
                flex-wrap: wrap;
            }

            .inventory-category-form {
                flex: 1 1 100%;
            }

            .inventory-category-form select {
                min-width: 0;
            }

            .search-box {
                flex-basis: 100%;
            }

            .stock-filter-group {
                padding: 15px;
            }

            .stock-filter-btn {
                font-size: 9px;
                padding: 8px 10px;
            }

            .panel-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .product-selection-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .product-selection-actions {
                align-items: stretch;
                flex-direction: column;
                width: 100%;
            }

            .product-selection-actions form,
            .product-selection-actions .btn,
            .selection-delete-button {
                min-height: 46px;
                width: 100%;
            }
        }

        @media (min-width: 761px) and (max-width: 1024px) {
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .product-grid {
                grid-template-columns: minmax(0, 1fr);
                padding: 14px;
            }

            .product-select-card {
                min-height: 0;
            }
        }

        @media (max-width: 420px) {
            .topbar-right .btn {
                padding: 10px 11px;
                font-size: 10px;
            }

            .panel-title h2 {
                font-size: 14px;
            }

            .intro-decoration {
                display: none;
            }

            .bulk-tool-links {
                grid-template-columns: 1fr;
            }

        }

        @media print {
            .sidebar,
            .mobile-menu-button,
            .sidebar-overlay,
            .topbar-right,
            .product-selection-actions,
            .stock-filter-group {
                display: none !important;
            }

            .main {
                width: 100%;
                margin: 0;
                padding: 15px;
            }

            body {
                background: white;
            }

            .inventory-panel,
            .stat-card,
            .inventory-intro {
                box-shadow: none;
            }
        }
    </style>
        <x-responsive-assets />
        <link rel="stylesheet" href="{{ asset('css/store-owner-profile.css') }}">
        <link rel="stylesheet" href="{{ asset('css/tracktally-unified.css') }}">
</head>

<body>
    <x-responsive-nav audience="store" />

@php
    $products = $products ?? collect();
    $search = $search ?? request('search', '');

    $totalProducts = $products->count();

    $totalStock = $products->sum(function ($product) {
        return (float) ($product->stock_quantity ?? 0);
    });

    $lowStockCount = $products->filter(function ($product) {
        $stock = (float) ($product->stock_quantity ?? 0);
        $threshold = (float) ($product->low_stock_threshold ?? 5);

        return $stock > 0 && $stock <= $threshold;
    })->count();

    $outOfStockCount = $products->filter(function ($product) {
        return (float) ($product->stock_quantity ?? 0) <= 0;
    })->count();

    $inStockCount = $products->filter(function ($product) {
        $stock = (float) ($product->stock_quantity ?? 0);
        $threshold = (float) ($product->low_stock_threshold ?? 5);

        return $stock > 0 && $stock > $threshold;
    })->count();

    $storeName = session('store_name', 'My Store');
@endphp

<div class="app">

    {{-- MOBILE MENU BUTTON --}}

    <button class="mobile-menu-button"
            id="mobileMenuButton"
            type="button"
            aria-label="Open navigation">
        <i class="fa-solid fa-bars"></i>
    </button>

    {{-- SIDEBAR OVERLAY --}}

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- SIDEBAR - SAME AS DEBTORS PAGE --}}

    <aside class="sidebar" id="sidebar">

        <div class="brand">

            <img
                src="{{ asset('icon.png') }}"
                alt="Track&Tally Logo"
                onerror="this.style.display='none';"
            >

            <div class="brand-name">
                Track<span>&</span>Tally
            </div>

        </div>

        <div class="menu-label">MAIN MENU</div>

        <nav class="nav-menu">

            <a href="{{ url('/dashboard') }}" class="nav-link">
                <i class="fa-solid fa-house"></i>
                <span>Home</span>
            </a>

            <a href="{{ route('debtors.index') }}" class="nav-link">
                <i class="fa-solid fa-users"></i>
                <span>Debtors</span>
            </a>

            <a href="{{ route('sell.index') }}" class="nav-link">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Sell</span>
            </a>

            <a href="{{ route('inventory.index') }}" class="nav-link active">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Inventory</span>
            </a>

            <a href="{{ route('reports.index') }}" class="nav-link">
                <i class="fa-solid fa-chart-column"></i>
                <span>Reports</span>
            </a>

        </nav>

        <div class="sidebar-bottom store-owner-sidebar-bottom">
            @include('components.store-owner-profile', ['storeName' => $storeName])

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Log Out</span>
                </button>
            </form>

        </div>

    </aside>

    {{-- MAIN CONTENT --}}

    <main class="main">

        {{-- TOPBAR --}}

        <header class="topbar">

            <div class="topbar-right">

                <div class="date-display">
                    <i class="far fa-calendar"></i>
                    {{ now()->format('F d, Y') }}
                </div>

                <a href="{{ route('receipt.index') }}" class="btn btn-dark">
                    <i class="fas fa-receipt"></i>
                    Scan Receipt
                </a>

                <a href="{{ route('inventory.bulk.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Bulk Add Products
                </a>

            </div>

        </header>

        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))
            <div class="alert alert-success" id="successAlert">
                <i class="fas fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- INFO MESSAGE --}}

        @if(session('info'))
            <div class="alert alert-success">
                <i class="fas fa-circle-info"></i>
                {{ session('info') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-circle-exclamation"></i>

                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- INVENTORY INTRO --}}

        <section class="inventory-intro">

            <div class="intro-content">

                <div class="intro-label">
                    <i class="fas fa-chart-line"></i>
                    INVENTORY OVERVIEW
                </div>

                <h2>Manage Your Store Inventory</h2>

                <p>
                    Keep track of your products, monitor stock availability,
                    and maintain accurate product information.
                </p>

            </div>

            <div class="intro-decoration">
                <i class="fas fa-boxes-stacked"></i>
            </div>

        </section>

        <div class="inventory-browser-heading">
            <div>
                <h2>Inventory Browser</h2>
                <p>Filter products, search your inventory, and manage selected items.</p>
            </div>
            <div class="inventory-browser-actions">
                <a class="btn btn-light" href="{{ route('inventory.categories.index') }}">
                    <i class="fas fa-tags" aria-hidden="true"></i>
                    Manage Categories
                </a>
            </div>
        </div>

            <nav class="bulk-tool-links" aria-label="Bulk inventory tools">
                <a class="bulk-tool-link" href="{{ route('inventory.bulk.restock') }}">
                    <i class="fas fa-boxes-stacked" aria-hidden="true"></i>
                    <span>Bulk Restock</span>
                </a>
                <a class="bulk-tool-link" href="{{ route('inventory.import') }}">
                    <i class="fas fa-file-import" aria-hidden="true"></i>
                    <span>Import CSV / Excel</span>
                </a>
                <a class="bulk-tool-link" href="{{ route('inventory.stock-history') }}">
                    <i class="fas fa-clock-rotate-left" aria-hidden="true"></i>
                    <span>Stock History</span>
                </a>
            </nav>

        {{-- SUMMARY CARDS --}}

        <section class="stats-grid">

            {{-- TOTAL PRODUCTS --}}

            <div class="stat-card">

                <div class="stat-top">
                    <span class="stat-label">TOTAL PRODUCTS</span>

                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                </div>

                <div class="stat-value">
                    {{ number_format($totalProducts) }}
                </div>

                <div class="stat-note">
                    Products registered in your inventory
                </div>

                <div class="stat-bottom">
                    <i class="fas fa-check-circle"></i>
                    Product inventory overview
                </div>

            </div>

            {{-- TOTAL STOCK --}}

            <div class="stat-card green-card">

                <div class="stat-top">
                    <span class="stat-label">TOTAL STOCK UNITS</span>

                    <div class="stat-icon">
                        <i class="fas fa-cubes"></i>
                    </div>
                </div>

                <div class="stat-value">
                    {{ \App\Support\DisplayFormat::quantity($totalStock) }}
                </div>

                <div class="stat-note">
                    Combined quantity of all products
                </div>

                <div class="stat-bottom">
                    <i class="fas fa-boxes-stacked"></i>
                    Available inventory quantity
                </div>

            </div>

            {{-- LOW / OUT OF STOCK --}}

            <div class="stat-card red-card">

                <div class="stat-top">
                    <span class="stat-label">LOW / OUT OF STOCK</span>

                    <div class="stat-icon">
                        <i class="fas fa-triangle-exclamation"></i>
                    </div>
                </div>

                <div class="stat-value">
                    {{ number_format($lowStockCount + $outOfStockCount) }}
                </div>

                <div class="stat-note">
                    Products that need inventory attention
                </div>

                <div class="stock-summary-actions">

                    <button type="button"
                            class="stock-summary-btn low"
                            onclick="setStockFilter('low')">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $lowStockCount }} Low Stock
                    </button>

                    <button type="button"
                            class="stock-summary-btn out"
                            onclick="setStockFilter('out')">
                        <i class="fas fa-circle-xmark"></i>
                        {{ $outOfStockCount }} Out of Stock
                    </button>

                </div>

            </div>

        </section>

        {{-- BROWSE PRODUCTS --}}

        <section class="inventory-panel">

            <div class="panel-header">

                <div class="panel-title">

                    <h2>
                        <i class="fas fa-boxes-stacked"></i>
                        Products
                    </h2>

                    <p>
                        Showing {{ $totalProducts }} {{ \Illuminate\Support\Str::plural('product', $totalProducts) }}
                        @if($activeCategory)
                            in {{ $activeCategory->name }}
                        @else
                            in your inventory
                        @endif
                    </p>

                </div>

                <div class="panel-tools">

                    <form action="{{ route('inventory.index') }}"
                          method="GET"
                          class="search-box">
                        <input type="hidden" name="category_id" value="{{ $categoryId }}">
                        <input type="hidden" name="sort" value="{{ $sortBy }}">
                        <input type="hidden" name="direction" value="{{ $sortDirection }}">

                        <i class="fas fa-search"></i>

                        <input
                            type="text"
                            name="search"
                            id="searchInput"
                            value="{{ $search }}"
                            placeholder="Search product or category..."
                        >

                    </form>

                    <form action="{{ route('inventory.index') }}" method="GET" class="inventory-category-form">
                        <input type="hidden" name="search" value="{{ $search }}">
                        <input type="hidden" name="sort" value="{{ $sortBy }}">
                        <input type="hidden" name="direction" value="{{ $sortDirection }}">
                        <label class="sr-only" for="inventory-category">Filter by category</label>
                        <select
                            id="inventory-category"
                            name="category_id"
                            aria-label="Filter by category"
                            onchange="this.form.submit()"
                        >
                            <option value="" @selected($categoryId === null)>All Products ({{ $allProductsCount }})</option>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected((int) $categoryId === (int) $category->id)
                                >
                                    {{ $category->name }} ({{ $category->product_count }})
                                </option>
                            @endforeach
                        </select>
                    </form>

                </div>

            </div>

            {{-- STOCK FILTER BUTTONS --}}

            <div class="stock-filter-group">

                <span class="filter-label">FILTER STOCK:</span>

                <button type="button"
                        class="stock-filter-btn active"
                        data-filter="all"
                        onclick="setStockFilter('all')">

                    <i class="fas fa-layer-group"></i>
                    All Stock

                    <span class="filter-count">
                        {{ $totalProducts }}
                    </span>

                </button>

                <button type="button"
                        class="stock-filter-btn"
                        data-filter="in"
                        onclick="setStockFilter('in')">

                    <i class="fas fa-circle-check"></i>
                    In Stock

                    <span class="filter-count">
                        {{ $inStockCount }}
                    </span>

                </button>

                <button type="button"
                        class="stock-filter-btn"
                        data-filter="low"
                        onclick="setStockFilter('low')">

                    <i class="fas fa-triangle-exclamation"></i>
                    Low Stock

                    <span class="filter-count">
                        {{ $lowStockCount }}
                    </span>

                </button>

                <button type="button"
                        class="stock-filter-btn"
                        data-filter="out"
                        onclick="setStockFilter('out')">

                    <i class="fas fa-circle-xmark"></i>
                    Out of Stock

                    <span class="filter-count">
                        {{ $outOfStockCount }}
                    </span>

                </button>

            </div>

            <div class="product-selection-toolbar">
                <p class="product-selection-message" id="productSelectionMessage" aria-live="polite">
                    Select a product to enable Edit and Delete actions.
                </p>
                <div class="product-selection-actions">
                    <a
                        class="btn btn-primary selection-edit-button"
                        id="editSelectedProduct"
                        href="#"
                        aria-disabled="true"
                        hidden
                    >
                        <i class="fas fa-pen" aria-hidden="true"></i>
                        Edit Product
                    </a>
                    <form
                        class="product-selection-delete-form"
                        id="deleteSelectedProductForm"
                        action="#"
                        method="POST"
                        onsubmit="return confirmDelete(this);"
                        hidden
                    >
                        @csrf
                        @method('DELETE')
                        <button class="action-btn delete selection-delete-button" type="submit">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                            Delete Product
                        </button>
                    </form>
                </div>
            </div>

            <div class="product-grid" id="productGrid" aria-label="Products">
                @forelse($products as $product)
                    @php
                        $stock = (float) ($product->stock_quantity ?? 0);
                        $threshold = (float) ($product->low_stock_threshold ?? 5);

                        if ($stock <= 0) {
                            $status = 'out';
                            $statusText = 'Out of Stock';
                            $statusClass = 'out-stock';
                        } elseif ($stock <= $threshold) {
                            $status = 'low';
                            $statusText = 'Low Stock';
                            $statusClass = 'low-stock';
                        } else {
                            $status = 'in';
                            $statusText = 'In Stock';
                            $statusClass = 'in-stock';
                        }
                    @endphp

                    <article class="product-card" data-status="{{ $status }}">
                        <button
                            class="product-select-card"
                            type="button"
                            data-product-select
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}"
                            data-edit-url="{{ route('inventory.edit', $product->id) }}"
                            data-delete-url="{{ route('inventory.destroy', $product->id) }}"
                            aria-pressed="false"
                            aria-label="Select {{ $product->name }} for editing"
                        >
                            <span class="product-card-heading">
                                <span class="product-icon">
                                    @if(!empty($product->image_path))
                                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="">
                                    @else
                                        <i class="fas fa-box" aria-hidden="true"></i>
                                    @endif
                                </span>
                                <span class="product-card-identity">
                                    <span class="product-name">{{ $product->name }}</span>
                                    <span class="product-card-category">
                                        {{ $product->category_name ?: ($product->category ?: 'Other') }}
                                    </span>
                                    <span class="product-card-selection-label">Tap to select and edit</span>
                                </span>
                            </span>
                            <span class="product-card-facts">
                                <span class="product-card-fact">
                                    Selling price
                                    <strong>₱{{ number_format((float) ($product->item_price ?? 0), 2) }}</strong>
                                </span>
                                <span class="product-card-fact">
                                    Package price
                                    <strong>₱{{ number_format((float) ($product->unit_price ?? 0), 2) }}</strong>
                                </span>
                                <span class="product-card-fact">
                                    Stock quantity
                                    <strong class="stock-number">{{ \App\Support\DisplayFormat::quantityWithUnit($stock, $product->unit ?: 'piece') }}</strong>
                                </span>
                                <span class="product-card-fact">
                                    Stock status
                                    <strong>
                                        <span class="stock-status {{ $statusClass }}">
                                            <i class="fas fa-circle" aria-hidden="true"></i>
                                            {{ $statusText }}
                                        </span>
                                    </strong>
                                </span>
                            </span>
                        </button>
                    </article>
                @empty
                    <div class="product-card-empty">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fas fa-box-open" aria-hidden="true"></i></div>
                            <h3>No Products Found</h3>
                            <p>
                                @if($search || $categoryId !== null)
                                    No products match the current search or category.
                                @else
                                    Your inventory is currently empty. Add products with bulk entry.
                                @endif
                            </p>
                            @if($search || $categoryId !== null)
                                <a href="{{ route('inventory.index') }}" class="btn btn-dark">Show All Products</a>
                            @else
                                <a href="{{ route('inventory.bulk.create') }}" class="btn btn-primary">Bulk Add Products</a>
                            @endif
                        </div>
                    </div>
                @endforelse
                <div class="product-card-empty" id="noCardFilterResults" style="display:none;">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fas fa-filter" aria-hidden="true"></i></div>
                        <h3>No Matching Products</h3>
                        <p>No products match the selected stock filter.</p>
                        <button type="button" class="btn btn-dark" onclick="setStockFilter('all')">
                            <i class="fas fa-rotate-left" aria-hidden="true"></i>
                            Show All Products
                        </button>
                    </div>
                </div>
            </div>

            {{-- PANEL FOOTER --}}

            <div class="panel-footer">

                <span id="productCount">
                    Showing {{ $products->count() }} product(s)
                </span>

                <span>
                    <i class="fas fa-shield-halved"></i>
                    Track&Tally Inventory Management
                </span>

            </div>

        </section>

    </main>

</div>

<script>
    /* =====================================
       MOBILE SIDEBAR
    ===================================== */

    const sidebar = document.getElementById('sidebar');
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    }

    if (mobileMenuButton) {
        mobileMenuButton.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('show');
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    /* =====================================
       DELETE CONFIRMATION
    ===================================== */

    function confirmDelete(form) {
        return confirm(
            'Are you sure you want to delete this product from your inventory?'
        );
    }

    /* =====================================
       STOCK FILTER BUTTONS
    ===================================== */

    const stockFilterButtons = document.querySelectorAll('.stock-filter-btn');
    const productCards = document.querySelectorAll('.product-card[data-status]');
    const noCardFilterResults = document.getElementById('noCardFilterResults');
    const productCount = document.getElementById('productCount');
    const productSelectionMessage = document.getElementById('productSelectionMessage');
    const editSelectedProduct = document.getElementById('editSelectedProduct');
    const deleteSelectedProductForm = document.getElementById('deleteSelectedProductForm');
    const productSelectionButtons = document.querySelectorAll('[data-product-select]');
    let selectedProductId = null;

    function clearProductSelection() {
        selectedProductId = null;

        document.querySelectorAll('.product-card').forEach(function(card) {
            card.classList.remove('is-selected');
        });
        document.querySelectorAll('.product-card-selection-label').forEach(function(label) {
            label.textContent = 'Tap to select and edit';
        });
        productSelectionButtons.forEach(function(button) {
            button.setAttribute('aria-pressed', 'false');
        });

        if (editSelectedProduct) {
            editSelectedProduct.hidden = true;
            editSelectedProduct.href = '#';
            editSelectedProduct.setAttribute('aria-disabled', 'true');
            editSelectedProduct.removeAttribute('aria-label');
        }

        if (deleteSelectedProductForm) {
            deleteSelectedProductForm.hidden = true;
            deleteSelectedProductForm.action = '#';
        }

        if (productSelectionMessage) {
            productSelectionMessage.textContent = 'Select a product to enable Edit and Delete actions.';
        }
    }

    function selectProduct(button) {
        selectedProductId = button.dataset.productId;
        const productName = button.dataset.productName;

        document.querySelectorAll('.product-card').forEach(function(card) {
            const cardButton = card.querySelector('.product-select-card');
            const isSelected = cardButton && cardButton.dataset.productId === selectedProductId;
            card.classList.toggle('is-selected', isSelected);
            const selectionLabel = card.querySelector('.product-card-selection-label');
            if (selectionLabel) {
                selectionLabel.textContent = isSelected ? 'Selected for editing' : 'Tap to select and edit';
            }
        });
        productSelectionButtons.forEach(function(productButton) {
            productButton.setAttribute(
                'aria-pressed',
                productButton.dataset.productId === selectedProductId ? 'true' : 'false'
            );
        });

        if (editSelectedProduct) {
            editSelectedProduct.href = button.dataset.editUrl;
            editSelectedProduct.hidden = false;
            editSelectedProduct.setAttribute('aria-disabled', 'false');
            editSelectedProduct.setAttribute('aria-label', 'Edit ' + productName);
        }

        if (deleteSelectedProductForm) {
            deleteSelectedProductForm.action = button.dataset.deleteUrl;
            deleteSelectedProductForm.hidden = false;
        }

        if (productSelectionMessage) {
            productSelectionMessage.textContent = productName + ' selected. Edit or delete this product.';
        }
    }

    productSelectionButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            selectProduct(button);
        });
    });

    function setStockFilter(selected) {

        let visibleCount = 0;

        productCards.forEach(function(card) {
            const show = selected === 'all' || selected === card.dataset.status;
            card.style.display = show ? '' : 'none';
            if (show) {
                visibleCount++;
            }
        });

        stockFilterButtons.forEach(function(button) {

            button.classList.toggle(
                'active',
                button.dataset.filter === selected
            );

        });

        if (noCardFilterResults) {
            noCardFilterResults.style.display =
                visibleCount === 0 && productCards.length > 0
                    ? ''
                    : 'none';
        }

        if (selectedProductId !== null) {
            const selectedCard = Array.from(productCards).find(function(card) {
                const cardButton = card.querySelector('.product-select-card');
                return cardButton && cardButton.dataset.productId === selectedProductId;
            });

            if (selectedCard && selectedCard.style.display === 'none') {
                clearProductSelection();
            }
        }

        if (productCount) {

            productCount.textContent =
                'Showing ' + visibleCount + ' product(s)';

        }

    }

    const initialStockFilter = @json($initialStockFilter ?? 'all');

    if (initialStockFilter !== 'all') {
        setStockFilter(initialStockFilter);
    } else {
        setStockFilter('all');
    }

    /* =====================================
       SEARCH INPUT
    ===================================== */

    const searchInput = document.getElementById('searchInput');

    if (searchInput) {

        searchInput.addEventListener('keydown', function(event) {

            if (event.key === 'Enter') {
                this.form.submit();
            }

        });

    }

    /* =====================================
       AUTO-HIDE SUCCESS MESSAGE
    ===================================== */

    setTimeout(function() {

        const alert = document.getElementById('successAlert');

        if (alert) {

            alert.style.transition = 'opacity .5s';
            alert.style.opacity = '0';

            setTimeout(function() {
                alert.remove();
            }, 500);

        }

    }, 4000);

</script>

</body>
</html>
