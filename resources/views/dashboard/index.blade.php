
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172B4D">
    <title>Dashboard | Track&Tally</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy: #172B4D;
            --navy-light: #243D63;
            --gold: #D9A928;
            --cream: #F7F5EF;
            --white: #FFFFFF;
            --text: #27364B;
            --muted: #8993A3;
            --border: #E8E9EC;
            --green: #218653;
            --red: #D94B45;
            --shadow: 0 5px 20px rgba(23, 43, 77, .055);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        a, button {
            -webkit-tap-highlight-color: transparent;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 245px;
            height: 100vh;
            height: 100dvh;
            background:
                radial-gradient(circle at top right, rgba(217,169,40,.13), transparent 35%),
                linear-gradient(160deg, #1C3459 0%, #172B4D 55%, #10213D 100%);
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
            transition: width .25s ease;
            box-shadow: 5px 0 25px rgba(23,43,77,.08);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 35px;
            color: white;
            flex-shrink: 0;
        }

        .brand img {
            width: 43px;
            height: 43px;
            object-fit: contain;
            background: white;
            border-radius: 12px;
            padding: 4px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,.12);
        }

        .brand-name {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: -.5px;
            white-space: nowrap;
        }

        .brand-name span {
            color: var(--gold);
        }

        .nav-label {
            color: #91A0B7;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-links a {
            text-decoration: none;
            color: #D6DDE8;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: rgba(255,255,255,.12);
            color: white;
            border-color: rgba(255,255,255,.08);
        }

        .nav-links a.active {
            border-left: 3px solid var(--gold);
            background: linear-gradient(90deg, rgba(217,169,40,.19), rgba(255,255,255,.08));
        }

        .nav-icon {
            width: 22px;
            min-width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 18px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            margin-bottom: 10px;
            min-width: 0;
            background: rgba(255,255,255,.06);
            border-radius: 12px;
        }

        .avatar {
            width: 37px;
            height: 37px;
            border-radius: 12px;
            background: var(--gold);
            color: var(--navy);
            display: grid;
            place-items: center;
            font-weight: 900;
            flex-shrink: 0;
        }

        .user-name {
            color: white;
            font-size: 12px;
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-role {
            color: #AAB6C8;
            font-size: 10px;
            margin-top: 3px;
        }

        .logout {
            width: 100%;
            border: 1px solid rgba(255,255,255,.08);
            background: rgba(255,255,255,.08);
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            font-size: 12px;
            transition: .2s;
        }

        .logout:hover {
            background: rgba(217,169,40,.18);
            border-color: rgba(217,169,40,.35);
            color: #FFE6A0;
        }

        /* MAIN */

        .main {
            margin-left: 245px;
            padding: 32px 38px;
            width: calc(100% - 245px);
            max-width: 1600px;
            transition: margin .25s ease, width .25s ease;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
            gap: 15px;
        }

        .page-title {
            color: var(--navy);
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -.7px;
            overflow-wrap: anywhere;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 12px;
            margin-top: 6px;
            line-height: 1.6;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .store-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 13px;
            box-shadow: var(--shadow);
            font-size: 12px;
            font-weight: 700;
            color: var(--navy);
        }

        .store-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: #F7F1DF;
            display: grid;
            place-items: center;
            color: var(--gold);
            font-size: 16px;
        }

        .profile-btn {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 15px;
            background: var(--navy);
            color: white;
            border: 1px solid var(--navy);
            border-radius: 13px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
            box-shadow: var(--shadow);
        }

        .profile-btn:hover {
            background: var(--navy-light);
            transform: translateY(-2px);
        }

        .profile-icon {
            width: 28px;
            height: 28px;
            border-radius: 9px;
            background: rgba(255,255,255,.13);
            display: grid;
            place-items: center;
            font-size: 16px;
        }

        /* WELCOME */

        .welcome {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            gap: 15px;
        }

        .welcome-label {
            color: var(--gold);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.6px;
            margin-bottom: 7px;
        }

        .date {
            color: var(--navy);
            font-size: 19px;
            font-weight: 800;
        }

        .calendar {
            background: var(--navy);
            width: 48px;
            height: 48px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            color: var(--gold);
            font-size: 21px;
            flex-shrink: 0;
        }

        /* SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .metric-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 22px;
            min-height: 155px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            transition: .25s ease;
        }

        .metric-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(23,43,77,.09);
        }

        .metric-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .metric-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .green-bg {
            background: #EAF6EF;
            color: var(--green);
        }

        .red-bg {
            background: #FDEDEC;
            color: var(--red);
        }

        .metric-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .metric-value {
            font-size: clamp(20px, 2.5vw, 27px);
            font-weight: 900;
            color: var(--green);
            letter-spacing: -.8px;
            overflow-wrap: anywhere;
        }

        .metric-value.red {
            color: var(--red);
        }

        .metric-card::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--green);
        }

        .metric-card.danger::after {
            background: var(--red);
        }

        /* ALERTS */

        .alerts {
            display: grid;
            gap: 12px;
            margin-bottom: 30px;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            background: #FFF8F6;
            border: 1px solid #F1D9D4;
            border-radius: 14px;
            text-decoration: none;
            transition: .2s;
            min-width: 0;
        }

        .alert:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .alert-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #FDEDEC;
            color: var(--red);
            font-size: 20px;
            flex-shrink: 0;
        }

        .alert-content {
            flex: 1;
            min-width: 0;
        }

        .alert-title {
            color: var(--red);
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 4px;
        }

        .alert-text {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            line-height: 1.5;
        }

        .alert-arrow {
            color: var(--red);
            font-size: 20px;
            flex-shrink: 0;
        }

        /* SECTIONS */

        .section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 16px;
            margin-top: 25px;
        }

        .section-accent {
            width: 4px;
            height: 31px;
            background: var(--gold);
            border-radius: 5px;
            flex-shrink: 0;
        }

        .section-title {
            color: var(--navy);
            font-size: 17px;
            font-weight: 900;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            margin-top: 3px;
        }

        /* QUICK ACTIONS - ENHANCED DESIGN */

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .action-card {
            --action-color: #172B4D;
            --action-bg: #EEF2F8;

            background: linear-gradient(145deg, #FFFFFF 0%, #FAFBFD 100%);
            border: 1px solid var(--border);
            border-radius: 19px;
            padding: 20px;
            min-height: 165px;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 5px 18px rgba(23,43,77,.05);
            transition: transform .3s ease, box-shadow .3s ease,
                        border-color .3s ease;
            position: relative;
            overflow: hidden;
            isolation: isolate;
            min-width: 0;
        }

        .action-card::before {
            content: "";
            position: absolute;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: var(--action-bg);
            top: -65px;
            right: -55px;
            opacity: .65;
            z-index: -1;
            transition: transform .35s ease;
        }

        .action-card::after {
            content: "";
            position: absolute;
            width: 4px;
            height: 0;
            left: 0;
            top: 20px;
            border-radius: 0 5px 5px 0;
            background: var(--action-color);
            transition: height .3s ease;
        }

        .action-card:hover {
            transform: translateY(-6px);
            border-color: var(--action-color);
            box-shadow: 0 15px 30px rgba(23,43,77,.12);
        }

        .action-card:hover::before {
            transform: scale(1.5);
        }

        .action-card:hover::after {
            height: 45px;
        }

        .action-card.sale {
            --action-color: #218653;
            --action-bg: #E5F5EC;
        }

        .action-card.payment {
            --action-color: #D9A928;
            --action-bg: #FBF3DC;
        }

        .action-card.product {
            --action-color: #3978C5;
            --action-bg: #E8F1FC;
        }

        .action-card.debtor {
            --action-color: #8962C7;
            --action-bg: #F0EAFB;
        }

        .action-icon {
            width: 55px;
            height: 55px;
            border-radius: 17px;
            background: var(--action-bg);
            display: grid;
            place-items: center;
            color: var(--action-color);
            font-size: 24px;
            transition: transform .3s ease, background .3s ease;
            position: relative;
            z-index: 1;
        }

        .action-card:hover .action-icon {
            transform: rotate(-7deg) scale(1.1);
            background: var(--action-color);
            color: white;
        }

        .action-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }

        .action-title {
            color: var(--text);
            font-size: 13px;
            font-weight: 800;
            line-height: 1.4;
        }

        .action-description {
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
            line-height: 1.5;
            margin-top: 5px;
        }

        .action-arrow {
            width: 31px;
            height: 31px;
            border-radius: 10px;
            background: var(--action-bg);
            color: var(--action-color);
            display: grid;
            place-items: center;
            font-size: 15px;
            flex-shrink: 0;
            transition: .3s ease;
        }

        .action-card:hover .action-arrow {
            background: var(--action-color);
            color: white;
            transform: translateX(4px);
        }

        /* GLANCE */

        .glance-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .glance-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 12px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: .2s;
            min-width: 0;
        }

        .glance-card:hover {
            transform: translateY(-3px);
        }

        .glance-icon {
            width: 42px;
            height: 42px;
            margin: 0 auto 11px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: #EAF6EF;
            color: var(--green);
            font-size: 20px;
        }

        .glance-icon.red {
            background: #FDEDEC;
            color: var(--red);
        }

        .glance-icon.gold {
            background: #F7F3E8;
            color: var(--navy);
        }

        .glance-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .glance-value {
            color: var(--navy);
            font-size: 17px;
            font-weight: 900;
            margin-top: 6px;
            overflow-wrap: anywhere;
        }

        .glance-value.red {
            color: var(--red);
        }

        /* FOOTER */

        .footer {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 35px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.2px;
            justify-content: center;
        }

        .footer-line {
            height: 1px;
            flex: 1;
            background: var(--border);
        }

        .footer-mark {
            width: 27px;
            height: 27px;
            background: var(--navy);
            color: var(--gold);
            border-radius: 9px;
            display: grid;
            place-items: center;
            font-size: 14px;
        }

        /* TABLET LANDSCAPE */

        @media (min-width: 1101px) and (max-width: 1366px) {
            .main {
                padding: 28px;
            }

            .sidebar {
                width: 215px;
            }

            .main {
                margin-left: 215px;
                width: calc(100% - 215px);
            }

            .actions-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        /* TABLET PORTRAIT AND SMALLER LAPTOP */

        @media (min-width: 761px) and (max-width: 1100px) {
            .sidebar {
                width: 82px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 26px;
            }

            .brand-name,
            .nav-label,
            .user-info {
                display: none;
            }

            .nav-links {
                gap: 9px;
            }

            .nav-links a {
                flex-direction: column;
                justify-content: center;
                gap: 6px;
                min-height: 63px;
                padding: 8px 2px;
                font-size: 10px;
                border-left: 0;
            }

            .nav-links a.active {
                border-left: 0;
                border-bottom: 2px solid var(--gold);
            }

            .nav-icon {
                font-size: 21px;
            }

            .sidebar-bottom {
                padding-top: 12px;
            }

            .logout {
                min-height: 47px;
                padding: 7px 2px;
                font-size: 10px;
            }

            .main {
                margin-left: 82px;
                width: calc(100% - 82px);
                padding: 25px 23px;
            }

            .topbar {
                align-items: flex-start;
            }

            .page-title {
                font-size: 23px;
            }

            .store-pill {
                padding: 8px 10px;
                font-size: 10px;
            }

            .profile-btn {
                padding: 8px 10px;
            }

            .actions-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .action-card {
                min-height: 145px;
            }

            .metric-card {
                min-height: 145px;
            }

            .metric-value {
                font-size: 23px;
            }
        }

        /* PHONE */

        @media (max-width: 760px) {
            body {
                padding-bottom: 15px;
            }

            .sidebar {
                position: sticky;
                top: 0;
                width: 100%;
                height: auto;
                max-height: none;
                padding: 12px 14px 10px;
                overflow: visible;
                box-shadow: 0 5px 18px rgba(23,43,77,.13);
            }

            .brand {
                padding: 0 3px 12px;
                gap: 9px;
            }

            .brand img {
                width: 36px;
                height: 36px;
                border-radius: 10px;
            }

            .brand-name {
                display: block;
                font-size: 16px;
            }

            .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .nav-links {
                flex-direction: row;
                align-items: stretch;
                gap: 7px;
                overflow-x: auto;
                overflow-y: hidden;
                padding: 0 0 5px;
                scrollbar-width: none;
            }

            .nav-links::-webkit-scrollbar {
                display: none;
            }

            .nav-links a {
                flex: 0 0 auto;
                flex-direction: column;
                justify-content: center;
                gap: 5px;
                min-width: 67px;
                min-height: 57px;
                padding: 7px 9px;
                font-size: 10px;
                border-left: 0;
                border-radius: 10px;
            }

            .nav-links a.active {
                border-left: 0;
                border-bottom: 2px solid var(--gold);
            }

            .nav-icon {
                font-size: 19px;
            }

            .main {
                width: 100%;
                margin-left: 0;
                padding: 22px 17px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                margin-bottom: 24px;
            }

            .page-title {
                font-size: 23px;
            }

            .page-subtitle {
                font-size: 11px;
                line-height: 1.7;
            }

            .topbar-actions {
                width: 100%;
                gap: 9px;
            }

            .store-pill {
                flex: 1;
                min-width: 0;
                padding: 8px 10px;
                font-size: 11px;
                overflow-wrap: anywhere;
            }

            .store-icon {
                width: 29px;
                height: 29px;
                flex-shrink: 0;
            }

            .profile-btn {
                padding: 8px 11px;
                font-size: 11px;
                flex-shrink: 0;
            }

            .profile-icon {
                width: 25px;
                height: 25px;
            }

            .welcome {
                margin-bottom: 16px;
            }

            .welcome-label {
                font-size: 9px;
            }

            .date {
                font-size: 17px;
            }

            .calendar {
                width: 42px;
                height: 42px;
                border-radius: 13px;
                font-size: 18px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
                margin-bottom: 23px;
            }

            .metric-card {
                padding: 14px;
                min-height: 137px;
                border-radius: 14px;
            }

            .metric-top {
                margin-bottom: 13px;
            }

            .metric-icon {
                width: 36px;
                height: 36px;
                font-size: 17px;
                border-radius: 11px;
            }

            .metric-label {
                font-size: 10px;
                line-height: 1.5;
            }

            .metric-value {
                font-size: clamp(16px, 4vw, 21px);
            }

            .alerts {
                margin-bottom: 22px;
            }

            .alert {
                padding: 12px;
                gap: 10px;
            }

            .alert-icon {
                width: 37px;
                height: 37px;
                font-size: 17px;
            }

            .alert-title {
                font-size: 11px;
            }

            .alert-text {
                font-size: 10px;
            }

            .section-heading {
                margin-top: 23px;
                margin-bottom: 13px;
            }

            .section-title {
                font-size: 15px;
            }

            .section-subtitle {
                font-size: 10px;
            }

            .actions-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .action-card {
                min-height: 140px;
                padding: 15px;
                border-radius: 15px;
            }

            .action-icon {
                width: 45px;
                height: 45px;
                font-size: 20px;
                border-radius: 13px;
            }

            .action-title {
                font-size: 11px;
            }

            .action-description {
                font-size: 9px;
            }

            .action-arrow {
                width: 27px;
                height: 27px;
                font-size: 12px;
            }

            .action-bottom {
                margin-top: 13px;
            }

            .glance-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 8px;
            }

            .glance-card {
                padding: 13px 6px;
                border-radius: 13px;
            }

            .glance-icon {
                width: 35px;
                height: 35px;
                font-size: 17px;
                margin-bottom: 9px;
            }

            .glance-label {
                font-size: 9px;
                line-height: 1.4;
            }

            .glance-value {
                font-size: 12px;
            }

            .footer {
                margin-top: 27px;
                font-size: 9px;
                gap: 8px;
            }
        }

        /* SMALL PHONE */

        @media (max-width: 420px) {
            .main {
                padding: 19px 13px;
            }

            .topbar-actions {
                gap: 7px;
            }

            .store-pill {
                font-size: 10px;
            }

            .profile-btn {
                font-size: 10px;
                gap: 6px;
            }

            .summary-grid {
                gap: 8px;
            }

            .metric-card {
                padding: 12px;
                min-height: 128px;
            }

            .metric-value {
                font-size: 17px;
            }

            .actions-grid {
                gap: 8px;
            }

            .action-card {
                padding: 11px;
                min-height: 125px;
            }

            .action-title {
                font-size: 10px;
            }

            .glance-grid {
                gap: 6px;
            }

            .glance-card {
                padding: 12px 4px;
            }

            .glance-value {
                font-size: 11px;
            }
        }

        /* VERY SMALL PHONE */

        @media (max-width: 340px) {
            .brand-name {
                font-size: 14px;
            }

            .nav-links a {
                min-width: 59px;
                font-size: 9px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .metric-card {
                min-height: 115px;
            }

            .glance-grid {
                grid-template-columns: 1fr;
            }

            .glance-card {
                display: flex;
                align-items: center;
                text-align: left;
                gap: 12px;
                padding: 12px;
            }

            .glance-icon {
                margin: 0;
                flex-shrink: 0;
            }

            .glance-value {
                margin-top: 3px;
            }

            .footer {
                letter-spacing: .6px;
            }
        }

        /* LANDSCAPE PHONE */

        @media (max-height: 500px) and (orientation: landscape) and (max-width: 950px) {
            .sidebar {
                padding-top: 8px;
                padding-bottom: 7px;
            }

            .brand {
                padding-bottom: 7px;
            }

            .brand img {
                width: 30px;
                height: 30px;
            }

            .nav-links a {
                min-height: 45px;
            }

            .main {
                padding-top: 18px;
            }

            .topbar {
                margin-bottom: 17px;
            }
        }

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
    @include('partials.sidebar-styles')
</head>

<body>

    @php
        $displayName = $ownerName ?? 'Store Owner';
        $displayStore = $storeName ?? 'My Store';
        $stats = $stats ?? [];
    @endphp

    @include('partials.sidebar')

    <main class="main">

        <header class="topbar">

            <div>
                <h1 class="page-title">{{ $displayName }}</h1>

                <p class="page-subtitle">
                    Welcome back, {{ $displayName }}!
                    Here's what's happening in your store.
                </p>
            </div>

            <div class="topbar-actions">

                <div class="store-pill">
                    <div class="store-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    {{ $displayStore }}
                </div>

                <a href="{{ url('/profile') }}" class="profile-btn">
                    <span class="profile-icon">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    Profile
                </a>

            </div>

        </header>

        <section class="welcome">

            <div>
                <div class="welcome-label">TODAY'S OVERVIEW</div>
                <div class="date">{{ $todayLabel ?? now()->format('F d, Y') }}</div>
            </div>

            <div class="calendar">
                <i class="fa-regular fa-calendar-days"></i>
            </div>

        </section>

        <section class="summary-grid">

            <div class="metric-card">

                <div class="metric-top">
                    <div class="metric-icon green-bg">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>
                    <span style="color:#AAB1BC;">•••</span>
                </div>

                <div class="metric-label">Today's Sales</div>

                <div class="metric-value">
                    ₱{{ number_format($stats['todaySales'] ?? 0, 2) }}
                </div>

            </div>

            <div class="metric-card danger">

                <div class="metric-top">
                    <div class="metric-icon red-bg">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <span style="color:#AAB1BC;">•••</span>
                </div>

                <div class="metric-label">Outstanding Utang</div>

                <div class="metric-value red">
                    ₱{{ number_format($stats['outstanding'] ?? 0, 2) }}
                </div>

            </div>

        </section>

        <section class="alerts">

            @if(($stats['lowStockCount'] ?? 0) > 0)

                <a href="{{ url('/inventory?filter=low') }}" class="alert">

                    <div class="alert-icon">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <div class="alert-content">

                        <div class="alert-title">Low Stock Alert</div>

                        <div class="alert-text">
                            {{ $stats['lowStockCount'] }}
                            product{{ ($stats['lowStockCount'] ?? 0) == 1 ? '' : 's' }}
                            low on stock
                        </div>

                    </div>

                    <div class="alert-arrow">
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>

                </a>

            @endif

            @if(($stats['outOfStockCount'] ?? 0) > 0)

                <a href="{{ url('/inventory?filter=out') }}" class="alert">

                    <div class="alert-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>

                    <div class="alert-content">

                        <div class="alert-title">Out of Stock Alert</div>

                        <div class="alert-text">
                            {{ $stats['outOfStockCount'] }}
                            product{{ ($stats['outOfStockCount'] ?? 0) == 1 ? '' : 's' }}
                            need restocking
                        </div>

                    </div>

                    <div class="alert-arrow">
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>

                </a>

            @endif

        </section>

        <!-- QUICK ACTIONS -->

        <section>

            <div class="section-heading">

                <div class="section-accent"></div>

                <div>
                    <div class="section-title">Quick Actions</div>
                    <div class="section-subtitle">Manage your store with one click</div>
                </div>

            </div>

            <div class="actions-grid">

                <!-- NEW SALE -->
                <a href="{{ url('/sell') }}" class="action-card sale">

                    <div class="action-icon">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>

                    <div class="action-bottom">
                        <div>
                            <div class="action-title">New Sale</div>
                            <div class="action-description">
                                Record a new store sale
                            </div>
                        </div>

                        <span class="action-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>

                </a>

                <!-- RECORD PAYMENT -->
                <a href="{{ url('/debtors') }}" class="action-card payment">

                    <div class="action-icon">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>

                    <div class="action-bottom">
                        <div>
                            <div class="action-title">Record Payment</div>
                            <div class="action-description">
                                Update customer payments
                            </div>
                        </div>

                        <span class="action-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>

                </a>

                <!-- ADD PRODUCT -->
                <a href="{{ url('/inventory/new') }}" class="action-card product">

                    <div class="action-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>

                    <div class="action-bottom">
                        <div>
                            <div class="action-title">Add Product</div>
                            <div class="action-description">
                                Add products to inventory
                            </div>
                        </div>

                        <span class="action-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>

                </a>

                <!-- ADD DEBTOR -->
                <a href="{{ url('/debtors/create') }}" class="action-card debtor">

                    <div class="action-icon">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>

                    <div class="action-bottom">
                        <div>
                            <div class="action-title">Add Debtor</div>
                            <div class="action-description">
                                Register a new customer
                            </div>
                        </div>

                        <span class="action-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>

                </a>

            </div>

        </section>

        <!-- TODAY AT A GLANCE -->

        <section>

            <div class="section-heading">

                <div class="section-accent"></div>

                <div>
                    <div class="section-title">Today at a Glance</div>
                    <div class="section-subtitle">Your daily activity</div>
                </div>

            </div>

            <div class="glance-grid">

                <div class="glance-card">

                    <div class="glance-icon">
                        <i class="fa-solid fa-money-bill"></i>
                    </div>

                    <div>
                        <div class="glance-label">Cash Sales</div>

                        <div class="glance-value">
                            ₱{{ number_format($stats['cashSales'] ?? 0, 2) }}
                        </div>
                    </div>

                </div>

                <div class="glance-card">

                    <div class="glance-icon red">
                        <i class="fa-solid fa-receipt"></i>
                    </div>

                    <div>
                        <div class="glance-label">Utang Sales</div>

                        <div class="glance-value red">
                            ₱{{ number_format($stats['utangSales'] ?? 0, 2) }}
                        </div>
                    </div>

                </div>

                <div class="glance-card">

                    <div class="glance-icon gold">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>

                    <div>
                        <div class="glance-label">Items Sold</div>

                        <div class="glance-value">
                            {{ number_format($stats['itemsSold'] ?? 0) }}
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <footer class="footer">

            <div class="footer-line"></div>

            <div class="footer-mark">
                <i class="fa-solid fa-chart-simple"></i>
            </div>

            <span>TRACK & TALLY</span>

            <div class="footer-line"></div>

        </footer>

    </main>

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

<script>
/* low-stock-link */
document.addEventListener('click', e => {
    let el = e.target;
    while (el && el !== document.body && !/(low|out of) stock alert/i.test(el.textContent)) el = el.parentElement;
    if (!el || el === document.body || el.textContent.length > 200) return;
    e.preventDefault();
    e.stopPropagation();
    const key = /low/i.test(el.textContent) ? 'low' : 'out';
    location.href = "{{ url('/inventory') }}?stock=" + key;
}, true);
</script>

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
        if (['SCRIPT', 'STYLE', 'I', 'svg'].includes(e.tagName) || e.closest('#sidebar, .sb-mobile-toggle')) return;
        const hasText = [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim());
        if (hasText && parseFloat(getComputedStyle(e).fontSize) < 14) e.style.setProperty('font-size', '14px', 'important');
    });
    grow();
    setTimeout(grow, 800);
});
</script>
</body>
</html>
