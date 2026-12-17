
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Debtor | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #172D48;
            --navy-light: #294663;
            --gold: #D5AD52;
            --gold-light: #F6E9C6;
            --cream: #F6F5F0;
            --white: #FFFFFF;
            --text: #29384B;
            --muted: #8792A0;
            --border: #E9E7DF;
            --green: #25835D;
            --red: #B94C48;
            --shadow: 0 8px 24px rgba(23,45,72,.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 5% 5%, rgba(213,173,82,.10), transparent 23%),
                radial-gradient(circle at 95% 40%, rgba(41,70,99,.05), transparent 25%),
                var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        button, input, textarea {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        /* HEADER */

        .topbar {
            height: 68px;
            padding: 0 5%;
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(15px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
            border-radius: 10px;
        }

        .brand span {
            color: var(--gold);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .secure {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 30px;
            background: #EDF6F0;
            border: 1px solid #DCEDE2;
            color: var(--green);
            font-size: 9px;
            font-weight: 800;
        }

        .secure-dot,
        .ready-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #42A777;
        }

        /* MAIN PAGE */

        .page {
            width: min(1180px, 94%);
            margin: 24px auto 35px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            color: #A0A7AF;
            font-size: 11px;
        }

        .breadcrumb a {
            color: var(--navy);
            font-weight: 800;
        }

        .breadcrumb a:hover {
            color: #B58A2D;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 18px;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #B28C3A;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 6px;
        }

        .eyebrow::before {
            content: "";
            width: 20px;
            height: 2px;
            background: var(--gold);
        }

        h1 {
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: clamp(25px, 3vw, 32px);
            font-weight: 800;
            letter-spacing: -1px;
        }

        .heading-description {
            margin-top: 5px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
            transition: .2s;
        }

        .back-button:hover {
            border-color: var(--gold);
            transform: translateY(-1px);
        }

        /* WELCOME BANNER */

        .hero {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 25px;
            margin-bottom: 19px;
            border-radius: 16px;
            color: white;
            background: linear-gradient(115deg, #172D48, #294966);
            box-shadow: 0 10px 25px rgba(23,45,72,.11);
        }

        .hero::before,
        .hero::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(245,232,195,.14);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero::before {
            width: 250px;
            height: 250px;
            right: -65px;
            top: -180px;
        }

        .hero::after {
            width: 110px;
            height: 110px;
            right: 230px;
            bottom: -85px;
        }

        .hero-left {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .hero-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: #F3D98F;
            background: rgba(213,173,82,.17);
            border: 1px solid rgba(245,232,195,.25);
            font-size: 22px;
        }

        .hero h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .hero p {
            max-width: 650px;
            color: rgba(255,255,255,.75);
            font-size: 11px;
            line-height: 1.5;
        }

        .hero-label {
            position: relative;
            z-index: 1;
            padding: 8px 11px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 8px;
            background: rgba(255,255,255,.08);
            color: #F3D98F;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* ALERTS */

        .alert {
            padding: 11px 15px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.6;
        }

        .alert-success {
            color: #24734E;
            background: #EDF7F0;
            border: 1px solid #D5EBDC;
        }

        .alert-error {
            color: #A63D38;
            background: #FFF1F0;
            border: 1px solid #F1D6D3;
        }

        .alert ul {
            padding-left: 18px;
            margin-top: 5px;
        }

        /* NEW FORM ARRANGEMENT */

        .form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 15px;
            align-items: start;
        }

        .main-column {
            display: grid;
            gap: 15px;
            min-width: 0;
        }

        .side-column {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            min-width: 0;
            align-items: stretch;
        }

        /* CARDS */

        .card {
            padding: 21px;
            background: rgba(255,255,255,.97);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
            min-width: 0;
        }

        .card:hover {
            border-color: #E5D7B3;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-bottom: 13px;
            margin-bottom: 16px;
            border-bottom: 1px solid #F0EFEA;
        }

        .section-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 11px;
            color: #A37E2D;
            background: linear-gradient(145deg, #FBF5E5, #F4EACD);
            border: 1px solid #F0E5C9;
            font-size: 17px;
        }

        .section-heading h3 {
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 13px;
            font-weight: 800;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .sub-heading {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 2px;
            color: #B28C3A;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.4px;
        }

        .sub-heading::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #F0EFEA;
        }

        /* FORM INPUTS */

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label,
        .credit-box label {
            color: var(--navy);
            font-size: 10px;
            font-weight: 800;
        }

        .required {
            color: var(--red);
        }

        .input-wrap {
            position: relative;
        }

        .field-symbol {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #A48B54;
            font-size: 14px;
            pointer-events: none;
        }

        input,
        textarea {
            width: 100%;
            outline: none;
            border: 1px solid #E8E7E1;
            border-radius: 9px;
            background: #FCFBF8;
            padding: 11px 12px;
            color: var(--text);
            font-size: 11px;
            transition: .2s;
        }

        .input-wrap input {
            padding-left: 36px;
        }

        input:focus,
        textarea:focus {
            border-color: #D6B45F;
            background: white;
            box-shadow: 0 0 0 3px rgba(213,173,82,.10);
        }

        input::placeholder,
        textarea::placeholder {
            color: #A9AFB7;
        }

        textarea {
            min-height: 85px;
            resize: vertical;
            line-height: 1.6;
        }

        .field-hint {
            color: #9AA2AC;
            font-size: 9px;
            line-height: 1.5;
        }

        .field-hint.error {
            color: var(--red);
            font-weight: 700;
        }

        .field-hint.ok {
            color: var(--green);
            font-weight: 700;
        }

        /* PASSWORD */

        .password-wrap input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 7px;
            transform: translateY(-50%);
            padding: 6px 9px;
            border: 0;
            border-radius: 7px;
            background: #F3EFE2;
            color: var(--navy);
            font-size: 9px;
            font-weight: 800;
            cursor: pointer;
        }

        .toggle-password:hover {
            background: var(--gold-light);
        }

        .strength {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .strength-track {
            flex: 1;
            height: 4px;
            overflow: hidden;
            border-radius: 20px;
            background: #EEECE5;
        }

        .strength-fill {
            width: 0%;
            height: 100%;
            border-radius: inherit;
            background: #D9534F;
            transition: width .25s, background .25s;
        }

        .strength-text {
            min-width: 43px;
            text-align: right;
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
        }

        /* PHOTO CARDS */

        .photo-card {
            text-align: center;
        }

        .photo-card .section-heading {
            text-align: left;
        }

        .photo-preview {
            width: 115px;
            height: 115px;
            padding: 4px;
            margin: 5px auto 12px;
            border-radius: 50%;
            background: linear-gradient(145deg, #E9D18C, #C69A3B);
        }

        .photo-preview.square {
            border-radius: 20px;
        }

        .photo-preview-inner {
            width: 100%;
            height: 100%;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 50%;
            background: #F8F6EF;
        }

        .photo-preview.square .photo-preview-inner {
            border-radius: 16px;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .photo-preview.square img {
            object-fit: contain;
            background: #F8F6EF;
        }

        .photo-placeholder {
            color: #B99B59;
            font-size: 35px;
        }

        .photo-label {
            display: block;
            margin-bottom: 4px;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
        }

        .photo-description {
            margin-bottom: 11px;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.5;
        }

        /* UPLOAD BUTTONS */

        .upload-button {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            width: 100%;
            padding: 10px;
            border-radius: 9px;
            color: white;
            background: var(--navy);
            cursor: pointer;
            font-size: 10px;
            font-weight: 800;
            transition: .2s;
        }

        .upload-button:hover {
            background: var(--navy-light);
            transform: translateY(-1px);
        }

        .upload-button input {
            display: none;
        }

        .remove-photo {
            display: none;
            border: 0;
            background: none;
            color: var(--red);
            cursor: pointer;
            font-size: 9px;
            font-weight: 800;
            margin-top: 8px;
        }

        .remove-photo:hover {
            text-decoration: underline;
        }

        /* CREDIT SETTINGS */

        .credit-box {
            padding: 15px;
            border: 1px solid #EFE3C4;
            border-radius: 12px;
            background: linear-gradient(145deg, #FCF8ED, #F8F2E1);
        }

        .credit-box label {
            display: block;
            margin-bottom: 8px;
        }

        .currency-wrap {
            position: relative;
        }

        .currency-symbol {
            position: absolute;
            top: 50%;
            left: 13px;
            transform: translateY(-50%);
            color: #A47D2B;
            font-size: 13px;
            font-weight: 800;
        }

        .currency-wrap input {
            padding-left: 34px;
            background: white;
            color: var(--navy);
            font-size: 15px;
            font-weight: 800;
        }

        .credit-caption {
            margin-top: 8px;
            color: #93845F;
            font-size: 9px;
            line-height: 1.5;
        }

        /* SAVE PANEL */

        .save-card {
            position: static;
            border-color: #E9D9AE;
            background: linear-gradient(155deg, #FFFFFF 65%, #FCF8ED);
        }

        .ready {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 30px;
            color: var(--green);
            background: #EDF7F0;
            border: 1px solid #DDEDE2;
            font-size: 8px;
            font-weight: 800;
        }

        .save-title {
            margin: 12px 0 5px;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
        }

        .save-description {
            margin-bottom: 13px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 9px 0;
            border-bottom: 1px solid #F0EDE4;
            color: #8A929B;
            font-size: 9px;
        }

        .summary-item strong {
            color: var(--navy);
            font-size: 10px;
        }

        .completion {
            margin: 14px 0;
        }

        .completion-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 7px;
            color: #7F8995;
            font-size: 9px;
            font-weight: 700;
        }

        .completion-top strong {
            color: var(--navy);
        }

        .progress-track {
            height: 5px;
            overflow: hidden;
            border-radius: 20px;
            background: #EEECE5;
        }

        .progress-fill {
            width: 0%;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #D5AD52, #E8C96E);
            transition: width .3s;
        }

        .save-button {
            width: 100%;
            min-height: 45px;
            border: 0;
            border-radius: 9px;
            color: var(--navy);
            background: linear-gradient(135deg, #F0D78F, #D5AD52);
            font-size: 11px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 6px 14px rgba(213,173,82,.20);
            transition: .2s;
        }

        .save-button:hover {
            transform: translateY(-1px);
        }

        .save-button:disabled {
            opacity: .65;
            cursor: wait;
        }

        .cancel-button {
            display: block;
            padding: 11px 8px 3px;
            text-align: center;
            color: #8993A0;
            font-size: 10px;
            font-weight: 700;
        }

        .cancel-button:hover {
            color: var(--navy);
        }

        .security-note {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 13px;
            padding-top: 11px;
            border-top: 1px solid #EEEAE0;
            color: #929BA5;
            font-size: 8px;
            line-height: 1.6;
        }

        .security-note span {
            color: var(--green);
            font-size: 12px;
        }

        /* FOOTER */

        .footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #E8E5DB;
            text-align: center;
            color: #A1A7AE;
            font-size: 9px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .form-layout {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .side-column {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .card {
                padding: 17px;
            }
        }

        @media (max-width: 600px) {
            .topbar {
                height: 62px;
                padding: 0 4%;
            }

            .brand {
                font-size: 16px;
            }

            .brand img {
                width: 34px;
                height: 34px;
            }

            .header-right > span:first-child {
                display: none;
            }

            .secure {
                padding: 7px 9px;
                font-size: 8px;
            }

            .page {
                width: 92%;
                margin-top: 18px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .back-button {
                padding: 9px 12px;
            }

            .hero {
                padding: 17px;
            }

            .hero-left {
                align-items: flex-start;
            }

            .hero-icon {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }

            .hero-label {
                display: none;
            }

            .card {
                padding: 16px;
                border-radius: 13px;
            }

            .field-grid,
            .side-column {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
        <x-responsive-assets />

<style id="tt-create-debtor-final-ui">

/* =========================================
   BACK TO DEBTORS - WHITE PREMIUM BUTTON
========================================= */

.page-heading .back-button {
    width: 270px !important;
    min-width: 270px !important;
    min-height: 76px !important;

    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 14px !important;

    padding: 20px 30px !important;

    background: #ffffff !important;
    background-color: #ffffff !important;

    color: #172D48 !important;

    border: 2px solid #D5AD52 !important;
    border-radius: 16px !important;

    font-size: 17px !important;
    font-weight: 800 !important;

    text-decoration: none !important;

    box-shadow: 0 7px 20px rgba(23,45,72,.10) !important;

    cursor: pointer !important;

    transition:
        box-shadow .2s ease,
        transform .2s ease,
        border-color .2s ease !important;
}

/* Hover: remain white */

.page-heading .back-button:hover {
    background: #ffffff !important;
    background-color: #ffffff !important;
    color: #172D48 !important;

    border-color: #B99036 !important;

    box-shadow: 0 10px 24px rgba(23,45,72,.14) !important;

    transform: translateY(-2px) !important;
}

/* Click: remain white */

.page-heading .back-button:active {
    background: #ffffff !important;
    background-color: #ffffff !important;
    color: #172D48 !important;

    transform: scale(.98) !important;
}

/* Keyboard focus */

.page-heading .back-button:focus,
.page-heading .back-button:focus-visible {
    background: #ffffff !important;
    color: #172D48 !important;

    outline: 3px solid rgba(213,173,82,.30) !important;
    outline-offset: 3px !important;
}

/* =========================================
   INPUT LABEL ARRANGEMENT
========================================= */

.field-grid {
    column-gap: 20px !important;
    row-gap: 20px !important;
}

.field {
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    gap: 9px !important;
    min-width: 0 !important;
}

.field > label,
.credit-box > label {
    display: block !important;
    margin: 0 !important;

    color: #172D48 !important;

    font-size: 13px !important;
    font-weight: 800 !important;
    line-height: 1.5 !important;
}

.field input:not([type="checkbox"]),
.field textarea,
.field select {
    width: 100% !important;
    min-height: 50px !important;

    padding: 13px 14px !important;

    border: 1px solid #E5E3DC !important;
    border-radius: 11px !important;

    background: #FCFBF8 !important;

    color: #29384B !important;

    font-size: 13px !important;
    line-height: 1.5 !important;
}

.field .input-wrap input {
    padding-left: 39px !important;
    padding-right: 14px !important;
}

.field .password-wrap input {
    padding-right: 82px !important;
}

.field input:focus,
.field textarea:focus,
.field select:focus {
    border-color: #D5AD52 !important;
    background: #ffffff !important;

    box-shadow: 0 0 0 3px rgba(213,173,82,.14) !important;

    outline: none !important;
}

.field input::placeholder,
.field textarea::placeholder {
    color: #A1A8B0 !important;
    font-size: 12px !important;
}

.field-symbol {
    left: 14px !important;
    font-size: 15px !important;
}

/* =========================================
   PASSWORD SHOW / HIDE BUTTON
========================================= */

.password-wrap {
    position: relative !important;
}

.password-wrap .toggle-password {
    position: absolute !important;

    top: 50% !important;
    right: 9px !important;

    transform: translateY(-50%) !important;

    min-width: 54px !important;
    min-height: 34px !important;

    padding: 7px 11px !important;

    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;

    background: #F6EED9 !important;
    color: #172D48 !important;

    border: 1px solid #E8D7AC !important;
    border-radius: 8px !important;

    font-size: 11px !important;
    font-weight: 800 !important;

    cursor: pointer !important;

    transition: background .2s ease, border-color .2s ease !important;
}

.password-wrap .toggle-password:hover,
.password-wrap .toggle-password:focus,
.password-wrap .toggle-password:active {
    background: #F6EED9 !important;
    color: #172D48 !important;
    border-color: #D5AD52 !important;
    outline: none !important;
}

/* Password hints */

.field-hint {
    font-size: 10px !important;
    line-height: 1.5 !important;
}

/* =========================================
   PREMIUM SAVE DEBTOR
========================================= */

#saveButton,
.save-button {
    width: 100% !important;
    min-height: 64px !important;

    padding: 17px 25px !important;

    background: linear-gradient(
        135deg,
        #172D48,
        #294966
    ) !important;

    color: #ffffff !important;

    border: 2px solid #D5AD52 !important;
    border-radius: 13px !important;

    font-size: 16px !important;
    font-weight: 850 !important;

    box-shadow: 0 7px 18px rgba(23,45,72,.18) !important;

    cursor: pointer !important;

    transition: all .2s ease !important;
}

#saveButton:hover,
.save-button:hover {
    background: linear-gradient(
        135deg,
        #294966,
        #172D48
    ) !important;

    border-color: #E8C66D !important;

    transform: translateY(-2px) !important;
}

#saveButton:disabled,
.save-button:disabled {
    opacity: .65 !important;
    cursor: wait !important;
    transform: none !important;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 600px) {

    .page-heading .back-button {
        width: 100% !important;
        min-width: 0 !important;
        min-height: 62px !important;
        font-size: 15px !important;
    }

    .field-grid {
        grid-template-columns: 1fr !important;
    }

    .field.full {
        grid-column: auto !important;
    }

    #saveButton,
    .save-button {
        min-height: 60px !important;
    }

}

</style>

</head>

<body>
    <x-responsive-nav audience="store" />

    <!-- HEADER -->
    <header class="topbar">
        <a href="{{ url('/dashboard') }}" class="brand">
            <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo">
            Track<span>&</span>Tally
        </a>

        <div class="header-right">
            <span>Customer Management</span>
            <span class="secure">
                <span class="secure-dot"></span>
                SECURE FORM
            </span>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="page">

        <nav class="breadcrumb">
            <a href="{{ route('debtors.index') }}">Debtors</a>
            <span>›</span>
            <span>New Debtor</span>
        </nav>

        <!-- PAGE TITLE -->
        <div class="page-heading">
            <div>
                <div class="eyebrow">CUSTOMER MANAGEMENT</div>
                <h1>Create debtor profile</h1>
                <p class="heading-description">
                    Register a new customer and organize their information in one place.
                </p>
            </div>

            <a href="{{ route('debtors.index') }}" class="back-button">
                ← Back to Debtors
            </a>
        </div>

        <!-- WELCOME BANNER -->
        <section class="hero">
            <div class="hero-left">
                <div class="hero-icon">✦</div>
                <div>
                    <h2>Welcome a new customer</h2>
                    <p>
                        Create a complete customer record. Add contact information,
                        identification, and a credit limit to manage customer transactions.
                    </p>
                </div>
            </div>

            <div class="hero-label">TRACK & TALLY</div>
        </section>

        <!-- ALERT MESSAGES -->
        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Please check the following information:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- DEBTOR FORM -->
        <form
            action="{{ route('debtors.store') }}"
            method="POST"
            enctype="multipart/form-data"
            id="debtorForm"
            autocomplete="off"
        >
            @csrf

            <div class="form-layout">

                <!-- BASIC INFORMATION - FULL WIDTH -->
                <div class="main-column">

                    <section class="card">

                        <div class="section-heading">
                            <div class="section-icon">♙</div>
                            <div>
                                <h3>Basic Information</h3>
                                <p>Customer identity, contact and account details</p>
                            </div>
                        </div>

                        <div class="field-grid">

                            <!-- FULL NAME -->
                            <div class="field full">
                                <label>
                                    Full name <span class="required">*</span>
                                </label>

                                <div class="input-wrap">
                                    <span class="field-symbol">♙</span>
                                    <input
                                        type="text"
                                        name="full_name"
                                        value="{{ old('full_name') }}"
                                        placeholder="Enter customer's complete name"
                                        maxlength="255"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- CONTACT NUMBER -->
                            <div class="field">
                                <label>Contact number</label>

                                <div class="input-wrap">
                                    <span class="field-symbol">☎</span>
                                    <input
                                        type="tel"
                                        name="contact_number"
                                        value="{{ old('contact_number') }}"
                                        placeholder="09XX XXX XXXX"
                                    >
                                </div>
                            </div>

                            <!-- ID NUMBER -->
                            <div class="field">
                                <label>ID number</label>

                                <div class="input-wrap">
                                    <span class="field-symbol">▤</span>
                                    <input
                                        type="text"
                                        name="id_number"
                                        value="{{ old('id_number') }}"
                                        placeholder="Identification number"
                                    >
                                </div>
                            </div>

                            <!-- ADDRESS -->
                            <div class="field full">
                                <label>Complete address</label>

                                <div class="input-wrap">
                                    <span class="field-symbol">⌖</span>
                                    <input
                                        type="text"
                                        name="address"
                                        value="{{ old('address') }}"
                                        placeholder="House number, street, barangay, city"
                                    >
                                </div>
                            </div>

                            <!-- ACCOUNT SECURITY -->
                            <div class="sub-heading">ACCOUNT SECURITY</div>

                            <!-- PASSWORD -->
                            <div class="field">
                                <label for="password">Password</label>

                                <div class="input-wrap password-wrap">
                                    <span class="field-symbol">🔒</span>
                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        placeholder="Create a password"
                                        minlength="6"
                                        maxlength="100"
                                        autocomplete="new-password"
                                    >

                                    <button
                                        type="button"
                                        class="toggle-password"
                                        data-target="password"
                                    >
                                        Show
                                    </button>
                                </div>

                                <div class="strength">
                                    <div class="strength-track">
                                        <div class="strength-fill" id="strengthFill"></div>
                                    </div>
                                    <span class="strength-text" id="strengthText"></span>
                                </div>
                            </div>

                            <!-- CONFIRM PASSWORD -->
                            <div class="field">
                                <label for="password_confirmation">Confirm password</label>

                                <div class="input-wrap password-wrap">
                                    <span class="field-symbol">🔒</span>
                                    <input
                                        type="password"
                                        name="password_confirmation"
                                        id="password_confirmation"
                                        placeholder="Re-enter the password"
                                        maxlength="100"
                                        autocomplete="new-password"
                                    >

                                    <button
                                        type="button"
                                        class="toggle-password"
                                        data-target="password_confirmation"
                                    >
                                        Show
                                    </button>
                                </div>

                                <span class="field-hint" id="matchHint">
                                    Optional. Use at least 6 characters.
                                </span>
                            </div>

                            <!-- ADDITIONAL NOTES -->
                            <div class="field full">
                                <label>Additional notes</label>

                                <textarea
                                    name="notes"
                                    placeholder="Write additional information about this customer..."
                                >{{ old('notes') }}</textarea>

                                <span class="field-hint">
                                    Optional information that may help you manage this customer.
                                </span>
                            </div>

                        </div>
                    </section>

                </div>

                <!-- SECOND ROW: PROFILE PHOTO, ID, CREDIT AND SAVE -->
                <aside class="side-column">

                    <!-- PROFILE PHOTO -->
                    <section class="card photo-card">

                        <div class="section-heading">
                            <div class="section-icon">♙</div>
                            <div>
                                <h3>Profile Photo</h3>
                                <p>Customer identification</p>
                            </div>
                        </div>

                        <div class="photo-preview">
                            <div class="photo-preview-inner">
                                <div class="photo-placeholder" id="profilePlaceholder">♙</div>
                                <img id="profilePreview" alt="Profile photo preview">
                            </div>
                        </div>

                        <span class="photo-label">Customer photo</span>

                        <p class="photo-description">
                            Upload a clear photo to easily recognize this customer.
                        </p>

                        <label class="upload-button">
                            <span>＋</span>
                            Choose Profile Photo
                            <input
                                type="file"
                                name="profile_photo"
                                id="profilePhoto"
                                accept="image/jpeg,image/png,image/webp"
                                capture="user"
                            >
                        </label>

                        <button
                            type="button"
                            class="remove-photo"
                            id="removeProfile"
                        >
                            Remove profile photo
                        </button>

                    </section>

                    <!-- ID VERIFICATION -->
                    <section class="card photo-card">

                        <div class="section-heading">
                            <div class="section-icon">▣</div>
                            <div>
                                <h3>ID Verification</h3>
                                <p>Customer identification document</p>
                            </div>
                        </div>

                        <div class="photo-preview square">
                            <div class="photo-preview-inner">
                                <div class="photo-placeholder" id="idPlaceholder">▤</div>
                                <img id="idPreview" alt="ID photo preview">
                            </div>
                        </div>

                        <span class="photo-label">Identification document</span>

                        <p class="photo-description">
                            Upload a clear photo of a valid ID. JPG, PNG or WEBP, up to 4 MB.
                        </p>

                        <label class="upload-button">
                            <span>＋</span>
                            Choose ID Photo
                            <input
                                type="file"
                                name="id_photo"
                                id="idPhoto"
                                accept="image/jpeg,image/png,image/webp"
                                capture="environment"
                            >
                        </label>

                        <button
                            type="button"
                            class="remove-photo"
                            id="removeId"
                        >
                            Remove ID photo
                        </button>

                    </section>

                    <!-- CREDIT SETTINGS -->
                    <section class="card">

                        <div class="section-heading">
                            <div class="section-icon">₱</div>
                            <div>
                                <h3>Credit Settings</h3>
                                <p>Customer borrowing allowance</p>
                            </div>
                        </div>

                        <div class="credit-box">
                            <label for="credit_limit">Credit limit (PHP)</label>

                            <div class="currency-wrap">
                                <span class="currency-symbol">₱</span>
                                <input
                                    type="number"
                                    id="credit_limit"
                                    name="credit_limit"
                                    value="{{ old('credit_limit', '0') }}"
                                    min="0"
                                    step="0.01"
                                    placeholder="0.00"
                                >
                            </div>

                            <p class="credit-caption">
                                Set the maximum amount this customer is allowed
                                to borrow. Enter 0 if no limit is specified.
                            </p>
                        </div>

                    </section>

                    <!-- SAVE PANEL -->
                    <section class="card save-card">

                        <span class="ready">
                            <span class="ready-dot"></span>
                            READY TO SAVE
                        </span>

                        <h3 class="save-title">Create customer profile</h3>

                        <p class="save-description">
                            Review the information before adding this customer
                            to your Track&Tally records.
                        </p>

                        <div class="summary-item">
                            <span>Required fields</span>
                            <strong>1 field</strong>
                        </div>

                        <div class="summary-item">
                            <span>Password</span>
                            <strong id="passwordStatus">Not set</strong>
                        </div>

                        <div class="summary-item">
                            <span>Profile photo</span>
                            <strong id="profileStatus">Not added</strong>
                        </div>

                        <div class="summary-item">
                            <span>ID document</span>
                            <strong id="idStatus">Not added</strong>
                        </div>

                        <div class="completion">
                            <div class="completion-top">
                                <span>Required information</span>
                                <strong id="completionText">0%</strong>
                            </div>

                            <div class="progress-track">
                                <div class="progress-fill" id="progressFill"></div>
                            </div>
                        </div>

                        <button type="submit" class="save-button" id="saveButton">
                            ✓ &nbsp; Save Debtor
                        </button>

                        <a href="{{ route('debtors.index') }}" class="cancel-button">
                            Cancel and go back
                        </a>

                        <div class="security-note">
                            <span>✓</span>
                            <p>
                                Your customer information and uploaded images
                                will be saved with your Track&Tally records.
                                Passwords are securely hashed.
                            </p>
                        </div>

                    </section>

                </aside>

            </div>
        </form>

        <!-- FOOTER -->
        <footer class="footer">
            © {{ date('Y') }} Track&Tally. Customer Management System.
        </footer>

    </main>

    <script>
        /* IMAGE PREVIEW AND FILE VALIDATION */

        function setupImagePreview(inputId, previewId, placeholderId, removeId, statusId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            const placeholder = document.getElementById(placeholderId);
            const removeButton = document.getElementById(removeId);
            const status = document.getElementById(statusId);

            let currentUrl = null;

            function resetPreview() {
                if (currentUrl) {
                    URL.revokeObjectURL(currentUrl);
                    currentUrl = null;
                }

                preview.src = '';
                preview.style.display = 'none';
                placeholder.style.display = 'block';
                removeButton.style.display = 'none';

                if (status) {
                    status.textContent = 'Not added';
                    status.style.color = '';
                }
            }

            input.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) return;

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    alert('Please select a JPG, PNG, or WEBP image.');
                    this.value = '';
                    resetPreview();
                    return;
                }

                if (file.size > 4 * 1024 * 1024) {
                    alert('Image must not exceed 4 MB.');
                    this.value = '';
                    resetPreview();
                    return;
                }

                if (currentUrl) {
                    URL.revokeObjectURL(currentUrl);
                }

                currentUrl = URL.createObjectURL(file);

                preview.src = currentUrl;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
                removeButton.style.display = 'inline-block';

                if (status) {
                    status.textContent = 'Added';
                    status.style.color = '#25835D';
                }
            });

            removeButton.addEventListener('click', function () {
                input.value = '';
                resetPreview();
            });
        }

        setupImagePreview(
            'profilePhoto',
            'profilePreview',
            'profilePlaceholder',
            'removeProfile',
            'profileStatus'
        );

        setupImagePreview(
            'idPhoto',
            'idPreview',
            'idPlaceholder',
            'removeId',
            'idStatus'
        );


        /* REQUIRED FIELD COMPLETION */

        const fullNameInput = document.querySelector('[name="full_name"]');
        const progressFill = document.getElementById('progressFill');
        const completionText = document.getElementById('completionText');

        function updateCompletion() {
            const percentage = fullNameInput.value.trim() !== '' ? 100 : 0;

            progressFill.style.width = percentage + '%';
            completionText.textContent = percentage + '%';
        }

        fullNameInput.addEventListener('input', updateCompletion);
        updateCompletion();


                /* PASSWORD SHOW / HIDE */

        document.querySelectorAll('.toggle-password').forEach(function (button) {

            // Prevent accidental form submission
            button.type = 'button';

            // Set initial accessible state
            button.setAttribute('aria-pressed', 'false');

            button.addEventListener('click', function () {

                const targetId = button.dataset.target;
                const target = document.getElementById(targetId);

                if (!target) {
                    console.error('Password input not found:', targetId);
                    return;
                }

                const isVisible = target.type === 'text';

                if (isVisible) {
                    target.type = 'password';
                    button.textContent = 'Show';
                    button.setAttribute('aria-pressed', 'false');
                    button.setAttribute('aria-label', 'Show password');
                } else {
                    target.type = 'text';
                    button.textContent = 'Hide';
                    button.setAttribute('aria-pressed', 'true');
                    button.setAttribute('aria-label', 'Hide password');
                }

                target.focus();

            });

        });


        /* PASSWORD STRENGTH AND MATCH */

        function updatePassword() {
            const value = passwordInput.value;
            const confirmValue = confirmInput.value;

            let score = 0;

            if (value.length >= 6) score++;
            if (value.length >= 10) score++;
            if (/[A-Z]/.test(value) && /[a-z]/.test(value)) score++;
            if (/\d/.test(value) && /[^A-Za-z0-9]/.test(value)) score++;

            const levels = [
                { width: 0, color: '#D9534F', label: '' },
                { width: 25, color: '#D9534F', label: 'Weak' },
                { width: 50, color: '#E8A33D', label: 'Fair' },
                { width: 75, color: '#9BBE45', label: 'Good' },
                { width: 100, color: '#25835D', label: 'Strong' }
            ];

            const level = value ? levels[Math.max(score, 1)] : levels[0];

            strengthFill.style.width = level.width + '%';
            strengthFill.style.background = level.color;
            strengthText.textContent = level.label;

            matchHint.className = 'field-hint';

            if (!value && !confirmValue) {
                matchHint.textContent = 'Optional. Use at least 6 characters.';
                passwordStatus.textContent = 'Not set';
                passwordStatus.style.color = '';
            } else if (value.length < 6) {
                matchHint.textContent = 'Password must be at least 6 characters.';
                matchHint.classList.add('error');
                passwordStatus.textContent = 'Too short';
                passwordStatus.style.color = '#B94C48';
            } else if (confirmValue && value !== confirmValue) {
                matchHint.textContent = 'Passwords do not match.';
                matchHint.classList.add('error');
                passwordStatus.textContent = 'Not matching';
                passwordStatus.style.color = '#B94C48';
            } else if (confirmValue && value === confirmValue) {
                matchHint.textContent = 'Passwords match.';
                matchHint.classList.add('ok');
                passwordStatus.textContent = 'Set';
                passwordStatus.style.color = '#25835D';
            } else {
                matchHint.textContent = 'Re-enter the password to confirm.';
                passwordStatus.textContent = 'Confirm it';
                passwordStatus.style.color = '#B28C3A';
            }
        }

        passwordInput.addEventListener('input', updatePassword);
        confirmInput.addEventListener('input', updatePassword);

        updatePassword();


        /* FORM SUBMISSION */

        document.getElementById('debtorForm').addEventListener('submit', function (event) {
            if (!fullNameInput.value.trim()) {
                event.preventDefault();
                fullNameInput.focus();
                alert("Please enter the debtor's full name.");
                return;
            }

            if (passwordInput.value || confirmInput.value) {
                if (passwordInput.value.length < 6) {
                    event.preventDefault();
                    passwordInput.focus();
                    alert('Password must be at least 6 characters.');
                    return;
                }

                if (passwordInput.value !== confirmInput.value) {
                    event.preventDefault();
                    confirmInput.focus();
                    alert('Passwords do not match.');
                    return;
                }
            }

            const button = document.getElementById('saveButton');

            button.disabled = true;
            button.textContent = 'Saving customer...';
        });
    </script>


<!-- TRACK&TALLY CREATE DEBTOR BUTTON ENHANCEMENTS -->

<style>

/* ==================================================
   BACK TO DEBTORS
   Keep original white design.
   Increase button size only.
================================================== */

.back-button {
    min-width: 205px !important;
    min-height: 56px !important;

    padding: 16px 25px !important;

    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;

    font-size: 15px !important;
    font-weight: 800 !important;

    border-radius: 12px !important;

    /* Preserve original background, border and color */
    transition: transform .2s ease, box-shadow .2s ease !important;
}

.back-button:hover {
    transform: translateY(-2px) !important;
}

/* ==================================================
   SAVE DEBTOR
   Premium Navy and Gold Design
================================================== */

.tt-save-premium,
#saveButton.tt-save-premium {

    width: 100% !important;
    min-width: 225px !important;
    min-height: 66px !important;

    padding: 18px 30px !important;

    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;

    background: linear-gradient(
        135deg,
        #192e50,
        #28466f
    ) !important;

    color: #ffffff !important;

    border: 2px solid #e5ad20 !important;
    border-radius: 15px !important;

    font-size: 17px !important;
    font-weight: 850 !important;
    letter-spacing: .3px !important;

    box-shadow: 0 7px 18px rgba(25,46,80,.20) !important;

    cursor: pointer !important;

    transition: all .25s ease !important;
}

.tt-save-premium:hover {
    background: linear-gradient(
        135deg,
        #28466f,
        #192e50
    ) !important;

    border-color: #f4c84b !important;

    box-shadow: 0 10px 24px rgba(25,46,80,.28) !important;

    transform: translateY(-2px) !important;
}

.tt-save-premium:active {
    transform: scale(.98) !important;
}

.tt-save-premium:disabled {
    opacity: .65 !important;
    cursor: wait !important;
    transform: none !important;
}

/* MOBILE */

@media(max-width: 600px) {

    .back-button {
        min-width: 185px !important;
        min-height: 52px !important;
        padding: 14px 20px !important;
        font-size: 14px !important;
    }

    .tt-save-premium {
        width: 100% !important;
        min-height: 60px !important;
        font-size: 16px !important;
    }

}

</style>

<script>

/* ==================================================
   APPLY PREMIUM SAVE BUTTON DESIGN
   Keep original Laravel form submission.
================================================== */

(function () {

    function applyDebtorButtonDesign() {

        document.querySelectorAll(
            'form button[type="submit"], form input[type="submit"]'
        ).forEach(function (button) {

            var label = (
                button.innerText ||
                button.value ||
                button.textContent ||
                ''
            ).trim().toLowerCase();

            if (
                button.id === 'saveButton' ||
                label.includes('save debtor') ||
                button.classList.contains('save-button')
            ) {
                button.classList.add('tt-save-premium');
            }

        });

    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            applyDebtorButtonDesign
        );

    } else {

        applyDebtorButtonDesign();

    }

})();

</script>

<!-- END TRACK&TALLY CREATE DEBTOR BUTTON ENHANCEMENTS -->

</body>
</html>
