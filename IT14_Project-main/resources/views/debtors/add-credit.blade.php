
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#14263c">
    <meta name="description" content="Record a new credit sale in Track&Tally.">
    <title>Add Credit Sale | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy: #1c3049;
            --navy-dark: #14263c;
            --navy-soft: #304e6b;
            --gold: #c49a45;
            --gold-light: #f8f0df;
            --cream: #f5f4ef;
            --white: #ffffff;
            --text: #26364a;
            --muted: #87919d;
            --border: #e8e8e2;
            --green: #2e7d32;
            --red: #c84b4b;
            --shadow: 0 12px 35px rgba(28,48,73,.07);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background:
                radial-gradient(ellipse at 5% 5%, rgba(196,154,69,.09), transparent 28%),
                radial-gradient(ellipse at 95% 40%, rgba(48,78,107,.07), transparent 30%),
                var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        button, input, textarea, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* TOPBAR */

        .topbar {
            min-height: 72px;
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid rgba(196,154,69,.18);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(12px);
            box-shadow: 0 5px 22px rgba(20,38,60,.045);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy);
            text-decoration: none;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 19px;
            letter-spacing: -.5px;
            transition: .25s ease;
        }

        .brand:hover {
            transform: translateY(-2px);
        }

        .brand-mark {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: var(--navy);
            background: linear-gradient(145deg, #f7e7bd, var(--gold));
            box-shadow: 0 5px 12px rgba(196,154,69,.2);
            transition: .3s ease;
        }

        .brand:hover .brand-mark {
            transform: rotate(-7deg) scale(1.06);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 800;
            background: #f7f8f5;
            padding: 9px 13px;
            border-radius: 30px;
            border: 1px solid #e9eee8;
        }

        .secure-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #43a66a;
            box-shadow: 0 0 0 4px rgba(67,166,106,.12);
        }

        /* PAGE */

        .page {
            width: min(1160px, 92%);
            margin: 34px auto 60px;
            animation: pageAppear .5s ease both;
        }

        @keyframes pageAppear {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--navy-soft);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            margin-bottom: 22px;
            padding: 9px 13px;
            border-radius: 10px;
            transition: .25s ease;
        }

        .back-link:hover {
            color: var(--gold);
            background: white;
            transform: translateX(-4px);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 25px;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 1.7px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        h1 {
            margin: 0;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: clamp(25px, 4vw, 36px);
            letter-spacing: -1.2px;
            line-height: 1.2;
        }

        .heading-subtitle {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin: 8px 0 0;
            max-width: 560px;
        }

        .debtor-chip {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 230px;
            background: var(--white);
            border: 1px solid var(--border);
            padding: 11px 15px;
            border-radius: 15px;
            box-shadow: 0 4px 14px rgba(28,48,73,.04);
            transition: .25s ease;
        }

        .debtor-chip:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 23px rgba(28,48,73,.08);
        }

        .debtor-avatar {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: var(--gold-light);
            color: var(--gold);
            font-size: 16px;
        }

        .debtor-chip small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .debtor-chip strong {
            display: block;
            color: var(--navy);
            font-size: 13px;
        }

        /* ALERTS */

        .alert {
            padding: 14px 16px;
            border-radius: 13px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            color: #23683a;
            background: #eaf6ed;
            border: 1px solid #cce8d2;
        }

        .alert-error {
            color: #9e3535;
            background: #fff0ef;
            border: 1px solid #f3d0ce;
        }

        .alert ul {
            margin: 7px 0 0;
            padding-left: 18px;
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 90% 15%, rgba(255,255,255,.12), transparent 28%),
                linear-gradient(120deg, var(--navy-dark), var(--navy-soft));
            color: white;
            border-radius: 23px;
            padding: 27px 29px;
            display: flex;
            align-items: center;
            gap: 17px;
            margin-bottom: 23px;
            box-shadow: 0 12px 25px rgba(20,38,60,.14);
            border: 1px solid rgba(255,255,255,.1);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            right: -55px;
            top: -100px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 140px;
            height: 140px;
            right: 45px;
            bottom: -105px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 50%;
        }

        .hero-icon {
            position: relative;
            z-index: 1;
            width: 57px;
            height: 57px;
            flex: 0 0 57px;
            border-radius: 17px;
            display: grid;
            place-items: center;
            color: #f2d38d;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.14);
            font-size: 22px;
            box-shadow: 0 8px 20px rgba(0,0,0,.12);
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h2 {
            margin: 0 0 5px;
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
        }

        .hero p {
            margin: 0;
            color: rgba(255,255,255,.7);
            font-size: 12px;
            line-height: 1.7;
        }

        /* MAIN LAYOUT */

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(300px, .85fr);
            gap: 22px;
            align-items: start;
        }

        .main-column,
        .side-column {
            display: grid;
            gap: 20px;
            min-width: 0;
        }

        /* CARDS */

        .card {
            position: relative;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: var(--shadow);
            transition: box-shadow .25s ease, border-color .25s ease;
        }

        .card:hover {
            border-color: rgba(196,154,69,.38);
            box-shadow: 0 16px 38px rgba(28,48,73,.09);
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 19px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f0efe9;
        }

        .card-icon {
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: var(--gold-light);
            color: var(--navy);
            font-size: 17px;
            box-shadow: 0 4px 11px rgba(196,154,69,.12);
            transition: .25s ease;
        }

        .card:hover .card-icon {
            transform: translateY(-2px);
        }

        .card-heading h3 {
            margin: 0 0 3px;
            font-size: 15px;
            font-weight: 800;
            color: var(--navy);
        }

        .card-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        .count-pill {
            margin-left: auto;
            padding: 7px 11px;
            border-radius: 30px;
            color: white;
            background: var(--navy);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(28,48,73,.12);
        }

        /* SEARCH */

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fafaf8;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0 14px;
            height: 49px;
            margin-bottom: 14px;
            color: var(--muted);
            transition: .25s ease;
        }

        .search-box:focus-within {
            background: white;
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(196,154,69,.1);
        }

        .search-box input {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--text);
            font-size: 13px;
        }

        .search-box input::placeholder {
            color: #a7adb3;
        }

        /* PRODUCT LIST */

        .product-list {
            display: grid;
            gap: 10px;
            max-height: 490px;
            overflow-y: auto;
            padding: 2px 4px 2px 2px;
            scrollbar-width: thin;
            scrollbar-color: #d7c69e #f5f4ef;
        }

        .product {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 14px;
            transition: .2s ease;
            position: relative;
            overflow: hidden;
            background: white;
        }

        .product::before {
            content: "";
            position: absolute;
            left: 0;
            top: 12px;
            bottom: 12px;
            width: 3px;
            background: var(--gold);
            border-radius: 0 5px 5px 0;
            opacity: 0;
            transition: .2s ease;
        }

        .product:hover {
            border-color: #d7bd82;
            background: #fffdf8;
        }

        .product:hover::before,
        .product.selected::before {
            opacity: 1;
        }

        .product.selected {
            border-color: var(--gold);
            background: #fffdf7;
            box-shadow: 0 5px 15px rgba(196,154,69,.09);
        }

        .product-icon {
            width: 45px;
            height: 45px;
            flex: 0 0 45px;
            display: grid;
            place-items: center;
            background: #f4f2eb;
            color: var(--navy);
            border: 1px solid #eeece4;
            border-radius: 13px;
            transition: .25s ease;
        }

        .product:hover .product-icon,
        .product.selected .product-icon {
            background: var(--gold-light);
            color: #9b752e;
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .product-name {
            font-size: 13px;
            color: var(--navy);
            font-weight: 800;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.5;
        }

        .product-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 6px;
        }

        .product-price {
            color: var(--navy-soft);
            font-size: 12px;
            font-weight: 800;
        }

        .stock {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 20px;
            padding: 4px 8px;
            font-size: 9px;
            font-weight: 800;
        }

        .stock.good {
            background: #edf7ee;
            color: var(--green);
        }

        .stock.low {
            background: #fff5dc;
            color: #96701e;
        }

        .stock.empty {
            background: #f0f0f0;
            color: #888;
        }

        .product-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .mode-select {
            max-width: 115px;
            padding: 8px 6px;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--navy);
            background: white;
            font-size: 10px;
            outline: none;
            cursor: pointer;
            min-height: 35px;
            transition: .2s ease;
        }

        .mode-select:focus {
            border-color: var(--gold);
            outline: 3px solid rgba(196,154,69,.1);
        }

        .add-btn,
        .qty-btn {
            border: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-weight: 800;
        }

        .add-btn {
            gap: 6px;
            min-width: 72px;
            height: 36px;
            padding: 0 11px;
            color: white;
            background: var(--navy);
            font-size: 11px;
            box-shadow: 0 4px 10px rgba(28,48,73,.12);
            transition: .2s ease;
        }

        .add-btn:not(:disabled):hover {
            background: var(--gold);
            color: var(--navy-dark);
            transform: translateY(-2px);
        }

        .add-btn:disabled {
            background: #aeb4bb;
            cursor: not-allowed;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 7px;
            background: var(--cream);
            padding: 3px;
            border-radius: 30px;
            border: 1px solid #eee9dc;
        }

        .qty-btn {
            width: 29px;
            height: 29px;
            background: white;
            color: var(--navy);
            border: 1px solid var(--border);
            transition: .2s ease;
        }

        .qty-btn:hover {
            background: var(--navy);
            color: white;
        }

        .qty-value {
            min-width: 19px;
            text-align: center;
            color: var(--navy);
            font-size: 12px;
            font-weight: 900;
        }

        .empty-products {
            text-align: center;
            padding: 35px 15px;
            color: var(--muted);
            font-size: 12px;
            border: 1px dashed #dedbd1;
            border-radius: 14px;
            background: #fcfcfa;
        }

        .empty-products i {
            display: block;
            font-size: 27px;
            margin-bottom: 10px;
            color: #c5c9c9;
        }

        /* DESCRIPTION */

        .field-label {
            display: block;
            margin-bottom: 8px;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
        }

        .description {
            width: 100%;
            min-height: 112px;
            resize: vertical;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: #fafaf8;
            padding: 14px;
            color: var(--text);
            font-size: 13px;
            line-height: 1.7;
            outline: none;
            transition: .2s;
        }

        .description:focus,
        .search-box:focus-within {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(196,154,69,.1);
        }

        /* AMOUNT CARD */

        .amount-card {
            position: relative;
            overflow: hidden;
            color: white;
            background:
                radial-gradient(circle at 95% 0%, rgba(255,255,255,.12), transparent 30%),
                linear-gradient(145deg, var(--navy), var(--navy-dark));
            border-radius: 21px;
            padding: 24px;
            box-shadow: 0 12px 25px rgba(20,38,60,.16);
            border: 1px solid rgba(255,255,255,.12);
        }

        .amount-card::after {
            content: "₱";
            position: absolute;
            right: 15px;
            bottom: -50px;
            font-family: 'Manrope', sans-serif;
            font-size: 170px;
            font-weight: 800;
            color: rgba(255,255,255,.035);
            pointer-events: none;
        }

        .amount-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .amount-eyebrow {
            color: #e5c77f;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        .amount-title {
            margin-top: 5px;
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
        }

        .amount-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(255,255,255,.1);
            color: #f3d58e;
            font-size: 20px;
        }

        .amount-input-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 22px;
            padding-bottom: 9px;
            border-bottom: 2px solid rgba(243,213,142,.35);
            position: relative;
            z-index: 1;
        }

        .peso {
            color: #f3d58e;
            font-size: 31px;
            font-weight: 800;
        }

        .amount-input {
            width: 100%;
            min-width: 0;
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 32px;
            font-weight: 800;
            background: transparent;
            border: 0;
            outline: 0;
        }

        .amount-input::placeholder {
            color: rgba(255,255,255,.35);
        }

        .amount-input:disabled {
            opacity: .9;
        }

        .amount-divider {
            height: 1px;
            background: rgba(255,255,255,.13);
            margin: 18px 0 14px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .total-row span:first-child {
            color: rgba(255,255,255,.65);
            font-size: 11px;
        }

        .total-row strong {
            color: #f3d58e;
            font-size: 16px;
        }

        /* CREDIT OVERVIEW */

        .limit-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: linear-gradient(145deg, #fcfcfa, #f7f6f0);
        }

        .limit-item {
            padding: 8px;
            border-radius: 10px;
        }

        .limit-item small {
            display: block;
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }

        .limit-item strong {
            color: var(--navy);
            font-size: 14px;
        }

        .limit-item.remaining {
            grid-column: 1/-1;
            background: #edf7ee;
            padding: 12px;
        }

        .limit-item.remaining strong {
            color: var(--green);
            font-size: 17px;
        }

        /* SAVE CARD */

        .save-card {
            padding: 20px;
            border-radius: 19px;
            border: 1px solid #eadfca;
            background: linear-gradient(135deg, #fffdf8, #f8f2e6);
            box-shadow: 0 8px 22px rgba(196,154,69,.07);
        }

        .save-note {
            display: flex;
            gap: 10px;
            color: #7c7d78;
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 16px;
            padding: 12px;
            background: rgba(255,255,255,.65);
            border-radius: 11px;
        }

        .save-note i {
            color: var(--gold);
            margin-top: 2px;
        }

        .save-btn {
            position: relative;
            overflow: hidden;
            width: 100%;
            min-height: 51px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            border: 0;
            border-radius: 13px;
            color: white;
            background: linear-gradient(110deg, var(--navy), #263f5d);
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 7px 15px rgba(28,48,73,.18);
            transition: .2s;
        }

        .save-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -110%;
            width: 70%;
            height: 100%;
            background: linear-gradient(100deg, transparent, rgba(255,255,255,.18), transparent);
            transform: skewX(-20deg);
            transition: .5s ease;
        }

        .save-btn:hover::before {
            left: 130%;
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 19px rgba(28,48,73,.23);
        }

        .save-btn:disabled {
            opacity: .65;
            cursor: wait;
            transform: none;
        }

        .cancel-link {
            display: block;
            text-align: center;
            margin-top: 13px;
            padding: 8px;
            color: var(--muted);
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
        }

        .cancel-link:hover {
            color: var(--navy);
        }

        /* FOOTER */

        .footer {
            margin-top: 38px;
            padding: 20px 0;
            border-top: 1px solid #e3e2db;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            color: #969b9e;
            font-size: 10px;
            line-height: 1.6;
        }

        .footer strong {
            color: var(--navy-soft);
        }

        /* CREDIT LIMIT MODAL */

        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(10,25,47,.72);
            backdrop-filter: blur(5px);
            overflow-y: auto;
        }

        .modal-overlay.show {
            display: flex;
        }

        .credit-modal {
            width: min(440px, 100%);
            max-height: 90vh;
            overflow-y: auto;
            padding: 27px;
            background: white;
            border: 1px solid rgba(255,255,255,.7);
            border-radius: 25px;
            box-shadow: 0 25px 70px rgba(0,0,0,.25);
            animation: modalIn .22s ease-out;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .warning-icon {
            width: 67px;
            height: 67px;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            border-radius: 22px;
            background: #fff3cc;
            color: #a77a1e;
            font-size: 27px;
            box-shadow: 0 7px 17px rgba(167,122,30,.12);
        }

        .credit-modal h2 {
            margin: 0;
            text-align: center;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
        }

        .modal-subtitle {
            margin: 8px 0 19px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.65;
        }

        .current-balance {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px;
            border: 1px solid #f0dc9a;
            border-radius: 15px;
            background: #fff9e7;
            margin-bottom: 13px;
        }

        .current-balance small,
        .requested small {
            display: block;
            color: #98752b;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: .7px;
            margin-bottom: 4px;
        }

        .current-balance strong,
        .requested strong {
            color: var(--navy);
            font-size: 18px;
        }

        .unpaid {
            color: #9b7625;
            background: #ffefbd;
            border-radius: 30px;
            padding: 6px 9px;
            font-size: 8px;
            font-weight: 900;
            white-space: nowrap;
        }

        .modal-summary {
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 6px 13px;
            background: #fbfbf8;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            font-size: 11px;
        }

        .summary-row:last-child {
            border-bottom: 0;
        }

        .summary-row span {
            color: var(--muted);
        }

        .summary-row strong {
            color: var(--navy);
        }

        .summary-row .green {
            color: var(--green);
        }

        .requested {
            padding: 14px;
            border: 1px solid #f0dc9a;
            border-radius: 14px;
            background: #fff9e9;
            margin-top: 13px;
        }

        .modal-warning {
            display: flex;
            gap: 9px;
            padding: 12px;
            margin: 13px 0 16px;
            border-radius: 13px;
            background: #f7f6f0;
            color: #74766f;
            font-size: 11px;
            line-height: 1.6;
        }

        .modal-warning i {
            color: var(--gold);
            margin-top: 2px;
        }

        .modal-close {
            width: 100%;
            min-height: 49px;
            border: 0;
            border-radius: 13px;
            background: var(--navy);
            color: white;
            font-size: 12px;
            font-weight: 800;
            transition: .2s ease;
        }

        .modal-close:hover {
            background: var(--gold);
            color: var(--navy-dark);
        }

        /* TABLET LANDSCAPE */

        @media (min-width: 851px) and (max-width: 1100px) {
            .page {
                width: 94%;
                margin-top: 28px;
            }

            .layout {
                grid-template-columns: minmax(0, 1.2fr) minmax(270px, .8fr);
                gap: 16px;
            }

            .main-column,
            .side-column {
                gap: 16px;
            }

            .card {
                padding: 17px;
            }

            .amount-card {
                padding: 19px;
            }

            .product {
                gap: 8px;
                padding: 10px;
            }

            .product-actions {
                gap: 5px;
            }

            .mode-select {
                max-width: 95px;
            }

            .add-btn {
                min-width: 58px;
                padding: 0 8px;
            }

            .debtor-chip {
                min-width: 210px;
            }
        }

        /* TABLET PORTRAIT */

        @media (min-width: 601px) and (max-width: 850px) {
            .topbar {
                min-height: 68px;
                padding: 0 4%;
            }

            .page {
                width: 94%;
                margin: 26px auto 45px;
            }

            .page-heading {
                align-items: center;
            }

            .layout {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .main-column {
                gap: 18px;
            }

            .side-column {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
                align-items: stretch;
            }

            .amount-card,
            .save-card {
                grid-column: 1 / -1;
            }

            .card {
                padding: 20px;
            }

            .product-list {
                max-height: 430px;
            }

            .product {
                padding: 13px;
            }

            .product-icon {
                width: 45px;
                height: 45px;
                flex-basis: 45px;
            }

            .amount-input {
                font-size: 34px;
            }

            .limit-card {
                min-height: 135px;
            }

            .save-btn {
                min-height: 53px;
                font-size: 14px;
            }
        }

        /* MOBILE */

        @media (max-width: 600px) {
            .topbar {
                min-height: 63px;
                padding: 0 4%;
            }

            .brand {
                font-size: 16px;
            }

            .topbar-right {
                font-size: 9px;
                padding: 7px 9px;
            }

            .page {
                width: 93%;
                margin: 20px auto 35px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .heading-subtitle {
                font-size: 12px;
            }

            .debtor-chip {
                width: 100%;
                min-width: 0;
            }

            .hero {
                padding: 19px;
                border-radius: 18px;
                gap: 12px;
            }

            .hero-icon {
                width: 47px;
                height: 47px;
                flex-basis: 47px;
            }

            .hero h2 {
                font-size: 16px;
            }

            .hero p {
                font-size: 11px;
            }

            .card {
                padding: 16px;
                border-radius: 17px;
            }

            .card-heading {
                gap: 9px;
            }

            .card-heading h3 {
                font-size: 14px;
            }

            .side-column {
                grid-template-columns: 1fr;
            }

            .product-list {
                max-height: 390px;
            }

            .product {
                flex-wrap: wrap;
                gap: 8px;
                padding: 10px;
            }

            .product-icon {
                width: 37px;
                height: 37px;
                flex-basis: 37px;
            }

            .product-info {
                flex-basis: calc(100% - 55px);
            }

            .product-actions {
                width: 100%;
                justify-content: flex-end;
                gap: 5px;
                padding-top: 8px;
                border-top: 1px solid #f0efe9;
            }

            .mode-select {
                max-width: 125px;
                min-height: 37px;
                font-size: 10px;
            }

            .add-btn {
                min-width: 80px;
                height: 37px;
                padding: 0 8px;
            }

            .qty-btn {
                width: 32px;
                height: 32px;
            }

            .amount-input {
                font-size: 29px;
            }

            .limit-card {
                gap: 8px;
            }

            .footer {
                flex-direction: column;
                gap: 8px;
            }
        }

        /* SMALL MOBILE */

        @media (max-width: 380px) {
            .brand {
                font-size: 14px;
                gap: 7px;
            }

            .brand-mark {
                width: 34px;
                height: 34px;
            }

            .topbar-right {
                font-size: 8px;
            }

            .card {
                padding: 13px;
            }

            .count-pill {
                padding: 6px 8px;
                font-size: 9px;
            }

            .product-name {
                font-size: 12px;
            }

            .product-price {
                font-size: 10px;
            }

            .limit-item strong {
                font-size: 12px;
            }

            .credit-modal {
                padding: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
        <x-responsive-assets />
</head>

<body>
    <x-responsive-nav audience="store" />

<header class="topbar">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-mark">
            <i class="fa-solid fa-chart-simple"></i>
        </span>
        <span>Track<span style="color:var(--gold)">&</span>Tally</span>
    </a>

    <div class="topbar-right">
        <span class="secure-dot"></span>
        SECURE TRANSACTION
    </div>
</header>

<main class="page">

    <a href="{{ route('debtors.show', $debtorRecord->id) }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Back to debtor details
    </a>

    <div class="page-heading">
        <div>
            <div class="eyebrow">Debtor management / New transaction</div>
            <h1>Log credit sale</h1>
            <p class="heading-subtitle">
                Record products or an amount to add to the customer's outstanding balance.
            </p>
        </div>

        <div class="debtor-chip">
            <div class="debtor-avatar">
                <i class="fa-solid fa-user"></i>
            </div>
            <div>
                <small>CREDIT ACCOUNT FOR</small>
                <strong>{{ $debtorRecord->full_name }}</strong>
            </div>
        </div>
    </div>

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
            <strong>
                <i class="fa-solid fa-circle-exclamation"></i>
                Please check the following:
            </strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="hero">
        <div class="hero-icon">
            <i class="fa-solid fa-receipt"></i>
        </div>

        <div class="hero-content">
            <h2>New credit sale</h2>
            <p>
                Select inventory products or enter a manual amount.
                The transaction will be added to this debtor's balance after saving.
            </p>
        </div>
    </section>

    <form id="creditForm"
          method="POST"
          action="{{ route('debtors.credit.store', $debtorRecord->id) }}">

        @csrf

        <div class="layout">

            <div class="main-column">

                <!-- PRODUCTS -->

                <section class="card">

                    <div class="card-heading">
                        <div class="card-icon">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>

                        <div>
                            <h3>Products</h3>
                            <p>Choose inventory items for this credit sale</p>
                        </div>

                        <span class="count-pill" id="selectedCount">
                            0 selected
                        </span>
                    </div>

                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="productSearch"
                            placeholder="Search products by name..."
                        >
                    </div>

                    <div class="product-list" id="productList">

                        @forelse($products as $product)

                            @php
                                $stock = (float) $product->stock_quantity;

                                $itemAvailable =
                                    (float) ($product->item_price ?? 0) > 0
                                    && (float) ($product->measurement_value ?? 0) > 0;
                            @endphp

                            <div class="product"
                                 data-id="{{ $product->id }}"
                                 data-name="{{ strtolower($product->name) }}"
                                 data-stock="{{ $stock }}"
                                 data-package-price="{{ $product->unit_price }}"
                                 data-item-price="{{ $product->item_price ?? 0 }}"
                                 data-measurement="{{ max(1, (int) ($product->measurement_value ?? 1)) }}"
                                 data-item-available="{{ $itemAvailable ? '1' : '0' }}">

                                <div class="product-icon">
                                    <i class="fa-solid fa-cube"></i>
                                </div>

                                <div class="product-info">

                                    <div class="product-name">
                                        {{ $product->name }}
                                    </div>

                                    <div class="product-meta">

                                        <span class="product-price">
                                            ₱{{ number_format((float) $product->unit_price, 2) }} / package
                                        </span>

                                        @if($stock <= 0)

                                            <span class="stock empty">
                                                No stock
                                            </span>

                                        @elseif($stock <= 5)

                                            <span class="stock low">
                                                {{ \App\Support\DisplayFormat::quantityWithUnit($stock, $product->unit) }} left
                                            </span>

                                        @else

                                            <span class="stock good">
                                                {{ \App\Support\DisplayFormat::quantityWithUnit($stock, $product->unit) }} in stock
                                            </span>

                                        @endif

                                    </div>
                                </div>

                                <div class="product-actions">

                                    @if($itemAvailable)

                                        <select class="mode-select" aria-label="Sale type">
                                            <option value="package">Package</option>
                                            <option value="item">Single item</option>
                                        </select>

                                    @endif

                                    <button
                                        type="button"
                                        class="add-btn"
                                        onclick="addProduct(this)"
                                        {{ $stock <= 0 ? 'disabled' : '' }}
                                    >
                                        <i class="fa-solid fa-plus"></i>
                                        Add
                                    </button>

                                </div>

                            </div>

                        @empty

                            <div class="empty-products">
                                <i class="fa-solid fa-box-open"></i>
                                No inventory products available yet.
                            </div>

                        @endforelse

                    </div>

                </section>

                <!-- DESCRIPTION -->

                <section class="card">

                    <div class="card-heading">

                        <div class="card-icon">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>

                        <div>
                            <h3>Description</h3>
                            <p>Add a note about this credit transaction</p>
                        </div>

                    </div>

                    <label class="field-label" for="description">
                        Transaction description
                    </label>

                    <textarea
                        class="description"
                        id="description"
                        name="description"
                        maxlength="1000"
                        placeholder="Example: Rice, canned goods, groceries, or other details..."
                    >{{ old('description') }}</textarea>

                </section>

            </div>

            <!-- RIGHT SIDEBAR -->

            <aside class="side-column">

                <!-- AMOUNT -->

                <section class="amount-card">

                    <div class="amount-top">

                        <div>
                            <div class="amount-eyebrow">
                                CREDIT AMOUNT
                            </div>

                            <div class="amount-title" id="amountTitle">
                                Amount to add
                            </div>
                        </div>

                        <div class="amount-icon">
                            <i class="fa-solid fa-wallet"></i>
                        </div>

                    </div>

                    <div class="amount-input-wrap">

                        <span class="peso">₱</span>

                        <input
                            class="amount-input"
                            type="number"
                            id="manualAmount"
                            name="amount"
                            min="0.01"
                            step="0.01"
                            placeholder="0.00"
                            value="{{ old('amount') }}"
                        >

                    </div>

                    <div class="amount-divider"></div>

                    <div class="total-row">
                        <span id="amountCaption">Outstanding credit</span>
                        <strong id="totalAmount">₱0.00</strong>
                    </div>

                </section>

                <!-- CREDIT OVERVIEW -->

                <section class="card">

                    <div class="card-heading">

                        <div class="card-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <div>
                            <h3>Credit overview</h3>
                            <p>Current account limit</p>
                        </div>

                    </div>

                    <div class="limit-card">

                        <div class="limit-item">
                            <small>CREDIT LIMIT</small>

                            <strong>
                                ₱{{ number_format((float) ($debtorRecord->credit_limit ?? 0), 2) }}
                            </strong>
                        </div>

                        <div class="limit-item">
                            <small>CURRENT UTANG</small>

                            <strong>
                                ₱{{ number_format($currentBalance, 2) }}
                            </strong>
                        </div>

                        <div class="limit-item remaining">

                            <small>REMAINING CREDIT</small>

                            <strong>
                                @if((float) ($debtorRecord->credit_limit ?? 0) > 0)

                                    ₱{{ number_format(max(0, (float) $debtorRecord->credit_limit - $currentBalance), 2) }}

                                @else

                                    No limit set

                                @endif
                            </strong>

                        </div>

                    </div>

                    @if((float) ($debtorRecord->credit_limit ?? 0) <= 0)

                        <p style="font-size:10px;color:var(--muted);line-height:1.6;margin:12px 0 0">
                            <i class="fa-solid fa-circle-info"></i>
                            This debtor has no credit limit set.
                        </p>

                    @endif

                </section>

                <!-- SAVE -->

                <section class="save-card">

                    <div class="save-note">
                        <i class="fa-solid fa-circle-info"></i>

                        <span>
                            This credit sale will be added to the debtor's outstanding balance.
                            Selected inventory items will also be deducted from stock.
                        </span>
                    </div>

                    <button
                        type="submit"
                        class="save-btn"
                        id="saveButton"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save credit sale
                    </button>

                    <a
                        href="{{ route('debtors.show', $debtorRecord->id) }}"
                        class="cancel-link"
                    >
                        Cancel and go back
                    </a>

                </section>

            </aside>

        </div>

        <div id="hiddenItems"></div>

    </form>

    <footer class="footer">

        <div>
            <strong>Track&Tally</strong>
            &nbsp; Simple and organized store management.
        </div>

        <div>
            <i class="fa-solid fa-lock"></i>
            Your transaction is securely recorded.
        </div>

    </footer>

</main>

<!-- CREDIT LIMIT WARNING MODAL -->

<div class="modal-overlay" id="creditModal">

    <div class="credit-modal">

        <div class="warning-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <h2>May Utang Pa</h2>

        <p class="modal-subtitle">
            {{ $debtorRecord->full_name }} still has an outstanding balance.
            This new credit would exceed the allowed credit limit.
        </p>

        <div class="current-balance">

            <div>
                <small>CURRENT UTANG</small>
                <strong id="modalCurrent">₱0.00</strong>
            </div>

            <span class="unpaid">
                <i class="fa-solid fa-circle-exclamation"></i>
                UNPAID
            </span>

        </div>

        <div class="modal-summary">

            <div class="summary-row">
                <span>Credit limit</span>
                <strong id="modalLimit">₱0.00</strong>
            </div>

            <div class="summary-row">
                <span>Current balance</span>
                <strong id="modalBalance">₱0.00</strong>
            </div>

            <div class="summary-row">
                <span>Remaining credit</span>
                <strong class="green" id="modalRemaining">₱0.00</strong>
            </div>

        </div>

        <div class="requested">
            <small>NEW CREDIT REQUESTED</small>
            <strong id="modalRequested">₱0.00</strong>
        </div>

        <div class="modal-warning">
            <i class="fa-solid fa-circle-info"></i>

            <span>
                Please reduce the purchase amount or ask the customer to make a payment first.
            </span>
        </div>

        <button
            type="button"
            class="modal-close"
            onclick="closeCreditModal()"
        >
            Okay, Got It &nbsp;
            <i class="fa-solid fa-check"></i>
        </button>

    </div>

</div>

<script>
    const creditLimit = Number(@json((float) ($debtorRecord->credit_limit ?? 0)));
    const currentBalance = Number(@json((float) $currentBalance));

    const products = [...document.querySelectorAll('.product')];

    const cart = {};

    const money = value => new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
    }).format(Number(value) || 0);


    function getProductPrice(product, mode) {

        return mode === 'item'
            ? Number(product.dataset.itemPrice || 0)
            : Number(product.dataset.packagePrice || 0);

    }


    function getStockPerSale(product, mode) {

        return mode === 'item'
            ? 1
            : Math.max(1, Number(product.dataset.measurement || 1));

    }


    function getCartTotal() {

        return Object.values(cart).reduce((total, item) => {

            return total + item.quantity *
                getProductPrice(item.element, item.mode);

        }, 0);

    }


    function getCartCount() {

        return Object.values(cart).reduce((total, item) => {

            return total + item.quantity;

        }, 0);

    }


    function updateTotals() {

        const hasProducts = getCartCount() > 0;

        const total = hasProducts
            ? getCartTotal()
            : Number(document.getElementById('manualAmount').value || 0);

        document.getElementById('manualAmount').disabled = hasProducts;

        document.getElementById('amountTitle').textContent = hasProducts
            ? 'Total of selected products'
            : 'Amount to add';

        document.getElementById('amountCaption').textContent = hasProducts
            ? 'Products credit total'
            : 'Outstanding credit';

        document.getElementById('totalAmount').textContent = money(total);

        document.getElementById('selectedCount').textContent =
            getCartCount() + ' selected';

        renderHiddenInputs();

    }


    function renderHiddenInputs() {

        const container = document.getElementById('hiddenItems');

        container.innerHTML = '';

        Object.values(cart).forEach((item, index) => {

            const fields = {

                [`items[${index}][product_id]`]: item.id,

                [`items[${index}][quantity]`]: item.quantity,

                [`items[${index}][sale_mode]`]: item.mode

            };

            Object.entries(fields).forEach(([name, value]) => {

                const input = document.createElement('input');

                input.type = 'hidden';

                input.name = name;

                input.value = value;

                container.appendChild(input);

            });

        });

    }


    function addProduct(button) {

        const element = button.closest('.product');

        const id = element.dataset.id;

        const modeSelect = element.querySelector('.mode-select');

        const mode = modeSelect ? modeSelect.value : 'package';

        const existing = cart[id];

        const nextQuantity = (existing?.quantity || 0) + 1;

        const stockNeeded =
            nextQuantity * getStockPerSale(element, mode);

        const availableStock = Number(element.dataset.stock);

        if (stockNeeded > availableStock) {

            alert(
                'Not enough stock available for ' +
                element.querySelector('.product-name').textContent + '.'
            );

            return;

        }

        const newItemAmount = getProductPrice(element, mode);

        const requestedTotal = getCartTotal() + newItemAmount;

        if (
            creditLimit > 0 &&
            currentBalance + requestedTotal > creditLimit
        ) {

            showCreditModal(requestedTotal);

            return;

        }

        cart[id] = {

            id: id,

            element: element,

            quantity: nextQuantity,

            mode: mode

        };

        renderProduct(element);

        updateTotals();

    }


    function changeQuantity(id, change) {

        const item = cart[id];

        if (!item) return;

        const nextQuantity = item.quantity + change;

        if (nextQuantity <= 0) {

            delete cart[id];

            renderProduct(item.element);

            updateTotals();

            return;

        }

        const stockNeeded =
            nextQuantity * getStockPerSale(item.element, item.mode);

        if (stockNeeded > Number(item.element.dataset.stock)) {

            alert('Not enough stock available.');

            return;

        }

        const proposedTotal = getCartTotal() +
            change * getProductPrice(item.element, item.mode);

        if (
            creditLimit > 0 &&
            currentBalance + proposedTotal > creditLimit
        ) {

            showCreditModal(proposedTotal);

            return;

        }

        item.quantity = nextQuantity;

        renderProduct(item.element);

        updateTotals();

    }


    function renderProduct(element) {

        const id = element.dataset.id;

        const item = cart[id];

        const actions = element.querySelector('.product-actions');

        element.classList.toggle('selected', Boolean(item));

        if (item) {

            actions.innerHTML = `

                <div class="qty-control">

                    <button type="button"
                        class="qty-btn"
                        onclick="changeQuantity('${id}', -1)"
                        aria-label="Decrease quantity">

                        <i class="fa-solid fa-minus"></i>

                    </button>

                    <span class="qty-value">${item.quantity}</span>

                    <button type="button"
                        class="qty-btn"
                        onclick="changeQuantity('${id}', 1)"
                        aria-label="Increase quantity">

                        <i class="fa-solid fa-plus"></i>

                    </button>

                </div>

            `;

        } else {

            const canChooseItem =
                element.dataset.itemAvailable === '1';

            actions.innerHTML = `

                ${canChooseItem ? `

                    <select class="mode-select" aria-label="Sale type">

                        <option value="package">Package</option>

                        <option value="item">Single item</option>

                    </select>

                ` : ''}

                <button type="button"
                    class="add-btn"
                    onclick="addProduct(this)">

                    <i class="fa-solid fa-plus"></i>
                    Add

                </button>

            `;

        }

    }


    function showCreditModal(requested) {

        const remaining = Math.max(0, creditLimit - currentBalance);

        document.getElementById('modalCurrent').textContent =
            money(currentBalance);

        document.getElementById('modalLimit').textContent =
            money(creditLimit);

        document.getElementById('modalBalance').textContent =
            money(currentBalance);

        document.getElementById('modalRemaining').textContent =
            money(remaining);

        document.getElementById('modalRequested').textContent =
            money(requested);

        document.getElementById('creditModal').classList.add('show');

    }


    function closeCreditModal() {

        document.getElementById('creditModal').classList.remove('show');

    }


    // MANUAL AMOUNT

    document.getElementById('manualAmount').addEventListener('input', function () {

        updateTotals();

    });


    // PRODUCT SEARCH

    document.getElementById('productSearch').addEventListener('input', function () {

        const search = this.value.toLowerCase().trim();

        products.forEach(product => {

            const name = product.dataset.name || '';

            product.style.display =
                name.includes(search) ? 'flex' : 'none';

        });

    });


    // CLOSE MODAL WHEN CLICKING OUTSIDE

    document.getElementById('creditModal').addEventListener('click', function (event) {

        if (event.target === this) {

            closeCreditModal();

        }

    });


    // CLOSE MODAL USING ESCAPE

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeCreditModal();

        }

    });


    // FORM SUBMISSION

    document.getElementById('creditForm').addEventListener('submit', function (event) {

        const count = getCartCount();

        const amount = count > 0
            ? getCartTotal()
            : Number(document.getElementById('manualAmount').value || 0);

        if (!Number.isFinite(amount) || amount <= 0) {

            event.preventDefault();

            alert('Select products or enter an amount greater than zero.');

            return;

        }

        if (
            creditLimit > 0 &&
            currentBalance + amount > creditLimit
        ) {

            event.preventDefault();

            showCreditModal(amount);

            return;

        }

        const button = document.getElementById('saveButton');

        button.disabled = true;

        button.innerHTML = `
            <i class="fa-solid fa-spinner fa-spin"></i>
            Saving credit sale...
        `;

    });


    // INITIAL TOTALS

    updateTotals();

</script>

</body>
</html>
