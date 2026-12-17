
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

        button, input, textarea, select {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        /* TOP HEADER */

        .topbar {
            min-height: 70px;
            padding: 0 7%;
            background: #FFFFFF;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            font-weight: 800;
            white-space: nowrap;
            letter-spacing: -.5px;
        }

        .brand img {
            width: 46px;
            height: 46px;
            object-fit: contain;
            border-radius: 10px;
        }

        .brand span {
            color: var(--gold);
            margin: 0 2px;
        }

        /* PAGE */

        .page {
            width: min(1108px, 94%);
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
            gap: 20px;
            margin-bottom: 20px;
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

        /* BACK BUTTON */

        .back-button,
        .back-button:link,
        .back-button:visited,
        .back-button:hover,
        .back-button:focus,
        .back-button:active {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-width: 175px;
            min-height: 48px;
            padding: 12px 19px;
            background: #FFFFFF !important;
            color: var(--navy) !important;
            border: 1px solid var(--gold);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            box-shadow: 0 3px 10px rgba(23,45,72,.06);
            transition: .2s ease;
        }

        .back-button:hover {
            background: #FFFFFF !important;
            color: var(--navy) !important;
            border-color: #B58A2D;
            box-shadow: 0 5px 14px rgba(23,45,72,.10);
            transform: translateY(-1px);
        }

        .back-button:focus,
        .back-button:active {
            background: #FFFFFF !important;
            color: var(--navy) !important;
            outline: none;
        }

        /* HERO */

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

        .hero::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            right: -65px;
            top: -180px;
            border: 1px solid rgba(245,232,195,.14);
            border-radius: 50%;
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
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 12px;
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

        /* FORM */

        .main-column {
            display: grid;
            gap: 16px;
            min-width: 0;
        }

        .card {
            padding: 21px;
            background: rgba(255,255,255,.97);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
            min-width: 0;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-bottom: 13px;
            margin-bottom: 18px;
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
            font-size: 14px;
            font-weight: 800;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 20px;
            row-gap: 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 9px;
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label,
        .credit-box label {
            display: block;
            color: var(--navy);
            font-size: 13px;
            font-weight: 800;
            line-height: 1.45;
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
            left: 13px;
            transform: translateY(-50%);
            color: #A48B54;
            font-size: 14px;
            pointer-events: none;
        }

        input,
        textarea,
        select {
            width: 100%;
            outline: none;
            border: 1px solid #E8E7E1;
            border-radius: 10px;
            background: #FCFBF8;
            padding: 13px 12px;
            color: var(--text);
            font-size: 13px;
            transition: .2s;
        }

        .input-wrap input {
            padding-left: 38px;
            min-height: 50px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #D6B45F;
            background: white;
            box-shadow: 0 0 0 3px rgba(213,173,82,.10);
        }

        input::placeholder,
        textarea::placeholder {
            color: #A9AFB7;
        }

        textarea {
            min-height: 105px;
            resize: vertical;
            line-height: 1.6;
        }

        .field-hint {
            color: #9AA2AC;
            font-size: 10px;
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

        .sub-heading {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 5px;
            color: #B28C3A;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
        }

        .sub-heading::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #F0EFEA;
        }

        /* PASSWORD */

        .password-wrap input {
            padding-right: 85px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            z-index: 2;
            min-width: 54px;
            min-height: 34px;
            padding: 7px 11px;
            border: 1px solid #E8D7AC;
            border-radius: 8px;
            background: #F6EED9;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .toggle-password:hover {
            background: #F6EED9;
            border-color: var(--gold);
        }

        .strength {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .strength-track {
            flex: 1;
            height: 5px;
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

        /* CREDIT LIMIT */

        .credit-box {
            padding: 20px;
            border: 1px solid #D5AD52;
            border-radius: 14px;
            background: linear-gradient(145deg, #FCF8ED, #F8F2E1);
        }

        .credit-box label {
            margin-bottom: 10px;
        }

        .currency-wrap {
            position: relative;
        }

        .currency-symbol {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #A47D2B;
            font-size: 15px;
            font-weight: 800;
        }

        .currency-wrap input {
            min-height: 52px;
            padding-left: 38px;
            background: white;
            color: var(--navy);
            font-size: 17px;
            font-weight: 800;
        }

        .credit-presets {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-top: 14px;
        }

        .credit-preset {
            min-height: 42px;
            padding: 8px;
            background: var(--navy);
            color: white;
            border: 1px solid var(--gold);
            border-radius: 9px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .credit-preset:hover,
        .credit-preset.active {
            background: #D5AD52;
            color: var(--navy);
        }

        .credit-caption {
            margin-top: 10px;
            color: #93845F;
            font-size: 11px;
            line-height: 1.5;
        }

        /* PHOTOS */

        .photos-section {
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .photos-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .photos-heading .section-icon {
            width: 42px;
            height: 42px;
            font-size: 19px;
        }

        .photos-heading h3 {
            color: var(--navy);
            font-size: 15px;
            font-weight: 800;
        }

        .photos-heading p {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .photo-card {
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: #FCFBF6;
            min-width: 0;
        }

        .photo-label {
            display: block;
            margin-bottom: 12px;
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
        }

        .photo-preview {
            width: 100%;
            height: 198px;
            display: grid;
            place-items: center;
            overflow: hidden;
            margin-bottom: 12px;
            border: 1px dashed #D9D5C9;
            border-radius: 12px;
            background: white;
            position: relative;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: none;
        }

        .photo-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: #B8AD83;
            text-align: center;
        }

        .photo-placeholder strong {
            font-size: 30px;
        }

        .photo-placeholder span {
            color: #9AA2AC;
            font-size: 11px;
        }

        .upload-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .upload-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 11px 15px;
            border-radius: 9px;
            color: #8D702D;
            background: #F8EFCF;
            border: 1px solid #F0E2B7;
            cursor: pointer;
            font-size: 11px;
            font-weight: 800;
            transition: .2s;
        }

        .upload-button:hover {
            background: #F1E2B6;
        }

        .upload-button input {
            display: none;
        }

        .file-name {
            color: var(--muted);
            font-size: 10px;
            overflow-wrap: anywhere;
            margin-top: 8px;
        }

        .remove-photo {
            display: none;
            border: 0;
            background: none;
            color: var(--red);
            cursor: pointer;
            font-size: 10px;
            font-weight: 800;
        }

        .remove-photo:hover {
            text-decoration: underline;
        }

        /* FORM ACTIONS */

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .action-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .cancel-button,
        .reset-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 43px;
            padding: 11px 17px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .cancel-button {
            background: white;
            color: var(--navy);
            border: 1px solid var(--border);
        }

        .cancel-button:hover {
            border-color: var(--gold);
        }

        .reset-button {
            background: #F8EFCF;
            color: #94752E;
            border: 1px solid #F0E2B7;
        }

        .reset-button:hover {
            background: #F1E2B6;
        }

        .save-button {
            min-width: 145px;
            min-height: 45px;
            padding: 12px 20px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            background: linear-gradient(135deg, #172D48, #294966);
            color: white;
            border: 2px solid var(--gold);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 6px 14px rgba(23,45,72,.18);
            transition: .2s;
        }

        .save-button:hover {
            background: linear-gradient(135deg, #294966, #172D48);
            border-color: #E8C66D;
            transform: translateY(-2px);
        }

        .save-button:disabled {
            opacity: .65;
            cursor: wait;
            transform: none;
        }

        .footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #E8E5DB;
            text-align: center;
            color: #A1A7AE;
            font-size: 9px;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .field-grid,
            .photo-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .credit-presets {
                grid-template-columns: repeat(2, 1fr);
            }

            .photo-preview {
                height: 180px;
            }
        }

        @media (max-width: 480px) {
            .topbar {
                min-height: 62px;
                padding: 0 4%;
            }

            .brand {
                font-size: 19px;
                gap: 8px;
            }

            .brand img {
                width: 38px;
                height: 38px;
            }

            .page {
                width: 92%;
                margin-top: 18px;
            }

            .hero {
                padding: 17px;
            }

            .hero-label {
                display: none;
            }

            .card {
                padding: 16px;
            }

            .form-actions,
            .action-right {
                width: 100%;
            }

            .action-right {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .save-button {
                grid-column: 1 / -1;
                width: 100%;
            }

            .cancel-button {
                width: 100%;
            }

            .back-button {
                min-width: 160px;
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
</head>

<body>

<header class="topbar">

    <a href="{{ url('/dashboard') }}" class="brand">
        <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo">
        Track <span>&</span> Tally
    </a>

</header>

<main class="page">

    <nav class="breadcrumb">
        <a href="{{ route('debtors.index') }}">Debtors</a>
        <span>›</span>
        <span>New Debtor</span>
    </nav>

    <div class="page-heading">

        <div>
            <div class="eyebrow">CUSTOMER MANAGEMENT</div>

            <h1>Create debtor profile</h1>

            <p class="heading-description">
                Register a new customer and organize their information in one place.
            </p>
        </div>

        <a href="{{ route('debtors.index') }}" class="back-button">
            <span>←</span>
            Back to Debtors
        </a>

    </div>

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

    <form
        action="{{ route('debtors.store') }}"
        method="POST"
        enctype="multipart/form-data"
        id="debtorForm"
        autocomplete="off"
    >

        @csrf

        <div class="main-column">

            <!-- BASIC INFORMATION -->

            <section class="card">

                <div class="section-heading">

                    <div class="section-icon">♙</div>

                    <div>
                        <h3>Basic Information</h3>
                        <p>Customer identity, contact and account details</p>
                    </div>

                </div>

                <div class="field-grid">

                    <div class="field full">

                        <label for="full_name">
                            Full name <span class="required">*</span>
                        </label>

                        <div class="input-wrap">

                            <span class="field-symbol">♙</span>

                            <input
                                type="text"
                                name="full_name"
                                id="full_name"
                                value="{{ old('full_name') }}"
                                placeholder="Enter customer's complete name"
                                maxlength="255"
                                required
                            >

                        </div>

                    </div>

                    <div class="field">

                        <label for="contact_number">Contact number</label>

                        <div class="input-wrap">

                            <span class="field-symbol">☎</span>

                            <input
                                type="tel"
                                name="contact_number"
                                id="contact_number"
                                value="{{ old('contact_number') }}"
                                placeholder="09XX XXX XXXX"
                            >

                        </div>

                    </div>

                    <div class="field">

                        <label for="id_number">ID number</label>

                        <div class="input-wrap">

                            <span class="field-symbol">▤</span>

                            <input
                                type="text"
                                name="id_number"
                                id="id_number"
                                value="{{ old('id_number') }}"
                                placeholder="Identification number"
                            >

                        </div>

                    </div>

                    <div class="field full">

                        <label for="address">Complete address</label>

                        <div class="input-wrap">

                            <span class="field-symbol">⌖</span>

                            <input
                                type="text"
                                name="address"
                                id="address"
                                value="{{ old('address') }}"
                                placeholder="House number, street, barangay, city"
                            >

                        </div>

                    </div>

                    <!-- ACCOUNT SECURITY -->

                    <div class="sub-heading">ACCOUNT SECURITY</div>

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
                                aria-label="Show password"
                                aria-pressed="false"
                            >Show</button>

                        </div>

                        <div class="strength">

                            <div class="strength-track">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>

                            <span class="strength-text" id="strengthText"></span>

                        </div>

                    </div>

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
                                aria-label="Show password"
                                aria-pressed="false"
                            >Show</button>

                        </div>

                        <span class="field-hint" id="matchHint">
                            Optional. Use at least 6 characters.
                        </span>

                    </div>

                    <!-- NOTES -->

                    <div class="field full">

                        <label for="notes">Additional notes</label>

                        <textarea
                            name="notes"
                            id="notes"
                            placeholder="Write additional information about this customer..."
                        >{{ old('notes') }}</textarea>

                        <span class="field-hint">
                            Optional information that may help you manage this customer.
                        </span>

                    </div>

                </div>

            </section>

            <!-- CREDIT LIMIT -->

            <section class="credit-box">

                <label for="credit_limit">Customer Credit Limit</label>

                <div class="currency-wrap">

                    <span class="currency-symbol">₱</span>

                    <input
                        type="number"
                        name="credit_limit"
                        id="credit_limit"
                        value="{{ old('credit_limit', 1000) }}"
                        min="0"
                        step="0.01"
                        placeholder="Enter credit limit"
                    >

                </div>

                <div class="credit-presets">

                    <button type="button" class="credit-preset" data-amount="500">
                        ₱500
                    </button>

                    <button type="button" class="credit-preset" data-amount="1000">
                        ₱1,000
                    </button>

                    <button type="button" class="credit-preset" data-amount="2000">
                        ₱2,000
                    </button>

                    <button type="button" class="credit-preset" data-amount="5000">
                        ₱5,000
                    </button>

                </div>

                <p class="credit-caption">
                    Pinakadako nga utang nga itugot niini nga customer.
                </p>

            </section>

            <!-- PHOTOS -->

            <section class="photos-section">

                <div class="photos-heading">

                    <div class="section-icon">📷</div>

                    <div>
                        <h3>Photos</h3>
                        <p>
                            JPG, PNG or WEBP, up to 4 MB each.
                            Files are renamed after the debtor.
                        </p>
                    </div>

                </div>

                <div class="photo-grid">

                    <!-- PROFILE PHOTO -->

                    <div class="photo-card">

                        <label class="photo-label" for="profilePhoto">
                            Profile picture
                        </label>

                        <div class="photo-preview">

                            <div class="photo-placeholder" id="profilePlaceholder">
                                <strong>♟</strong>
                                <span>A clear photo of the customer</span>
                            </div>

                            <img
                                id="profilePreview"
                                src=""
                                alt="Profile photo preview"
                            >

                        </div>

                        <div class="upload-row">

                            <label class="upload-button">
                                ↑ Choose photo

                                <input
                                    type="file"
                                    name="profile_photo"
                                    id="profilePhoto"
                                    accept="image/jpeg,image/png,image/webp"
                                >
                            </label>

                            <button
                                type="button"
                                class="remove-photo"
                                id="removeProfile"
                            >
                                Remove
                            </button>

                        </div>

                        <p class="file-name" id="profileFileName">
                            No file chosen
                        </p>

                    </div>

                    <!-- ID PHOTO -->

                    <div class="photo-card">

                        <label class="photo-label" for="idPhoto">
                            ID picture
                        </label>

                        <div class="photo-preview">

                            <div class="photo-placeholder" id="idPlaceholder">
                                <strong>▤</strong>
                                <span>Front of a valid ID</span>
                            </div>

                            <img
                                id="idPreview"
                                src=""
                                alt="ID photo preview"
                            >

                        </div>

                        <div class="upload-row">

                            <label class="upload-button">
                                ↑ Choose photo

                                <input
                                    type="file"
                                    name="id_photo"
                                    id="idPhoto"
                                    accept="image/jpeg,image/png,image/webp"
                                >
                            </label>

                            <button
                                type="button"
                                class="remove-photo"
                                id="removeId"
                            >
                                Remove
                            </button>

                        </div>

                        <p class="file-name" id="idFileName">
                            No file chosen
                        </p>

                    </div>

                </div>

            </section>

            <!-- FORM BUTTONS -->

            <div class="form-actions">

                <a href="{{ route('debtors.index') }}" class="cancel-button">
                    ← Cancel
                </a>

                <div class="action-right">

                    <button
                        type="reset"
                        class="reset-button"
                        id="resetButton"
                    >
                        ↶ Reset
                    </button>

                    <button
                        type="submit"
                        class="save-button"
                        id="saveButton"
                    >
                        ▣ Save debtor
                    </button>

                </div>

            </div>

        </div>

    </form>

    <footer class="footer">
        © {{ date('Y') }} Track&Tally. Customer Management System.
    </footer>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* SHOW / HIDE PASSWORD */

    document.querySelectorAll('.toggle-password').forEach(function (button) {

        button.addEventListener('click', function () {

            const targetId = this.dataset.target;
            const passwordField = document.getElementById(targetId);

            if (!passwordField) {
                return;
            }

            const showPassword = passwordField.type === 'password';

            passwordField.type = showPassword ? 'text' : 'password';

            this.textContent = showPassword ? 'Hide' : 'Show';

            this.setAttribute(
                'aria-label',
                showPassword ? 'Hide password' : 'Show password'
            );

            this.setAttribute(
                'aria-pressed',
                showPassword ? 'true' : 'false'
            );

        });

    });


    /* PASSWORD STRENGTH AND MATCH */

    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');

    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');
    const matchHint = document.getElementById('matchHint');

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

        } else if (value.length < 6) {

            matchHint.textContent = 'Password must be at least 6 characters.';
            matchHint.classList.add('error');

        } else if (confirmValue && value !== confirmValue) {

            matchHint.textContent = 'Passwords do not match.';
            matchHint.classList.add('error');

        } else if (confirmValue && value === confirmValue) {

            matchHint.textContent = 'Passwords match.';
            matchHint.classList.add('ok');

        } else {

            matchHint.textContent = 'Re-enter the password to confirm.';

        }

    }

    passwordInput.addEventListener('input', updatePassword);
    confirmInput.addEventListener('input', updatePassword);


    /* CREDIT LIMIT PRESET BUTTONS */

    const creditInput = document.getElementById('credit_limit');
    const presetButtons = document.querySelectorAll('.credit-preset');

    function updateCreditPresets() {

        presetButtons.forEach(function (button) {

            button.classList.toggle(
                'active',
                Number(button.dataset.amount) === Number(creditInput.value)
                && creditInput.value !== ''
            );

        });

    }

    presetButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            creditInput.value = this.dataset.amount;

            updateCreditPresets();

        });

    });

    creditInput.addEventListener('input', updateCreditPresets);

    updateCreditPresets();


    /* IMAGE PREVIEW AND VALIDATION */

    function setupImagePreview(
        inputId,
        previewId,
        placeholderId,
        removeId,
        fileNameId
    ) {

        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        const placeholder = document.getElementById(placeholderId);
        const removeButton = document.getElementById(removeId);
        const fileName = document.getElementById(fileNameId);

        let currentUrl = null;

        function resetPreview() {

            if (currentUrl) {
                URL.revokeObjectURL(currentUrl);
                currentUrl = null;
            }

            preview.src = '';
            preview.style.display = 'none';

            placeholder.style.display = 'flex';
            removeButton.style.display = 'none';

            fileName.textContent = 'No file chosen';

        }

        input.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                resetPreview();
                return;
            }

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

            fileName.textContent = file.name;

        });

        removeButton.addEventListener('click', function () {

            input.value = '';

            resetPreview();

        });

        return resetPreview;

    }

    const resetProfile = setupImagePreview(
        'profilePhoto',
        'profilePreview',
        'profilePlaceholder',
        'removeProfile',
        'profileFileName'
    );

    const resetId = setupImagePreview(
        'idPhoto',
        'idPreview',
        'idPlaceholder',
        'removeId',
        'idFileName'
    );


    /* FORM RESET */

    const form = document.getElementById('debtorForm');

    form.addEventListener('reset', function () {

        setTimeout(function () {

            resetProfile();
            resetId();

            document.querySelectorAll('.toggle-password').forEach(function (button) {

                const target = document.getElementById(button.dataset.target);

                if (target) {
                    target.type = 'password';
                }

                button.textContent = 'Show';

                button.setAttribute('aria-label', 'Show password');
                button.setAttribute('aria-pressed', 'false');

            });

            updateCreditPresets();
            updatePassword();

        }, 0);

    });


    /* FORM SUBMISSION VALIDATION */

    form.addEventListener('submit', function (event) {

        const fullNameInput = document.getElementById('full_name');

        if (!fullNameInput.value.trim()) {

            event.preventDefault();

            alert("Please enter the debtor's full name.");

            fullNameInput.focus();

            return;

        }

        if (passwordInput.value || confirmInput.value) {

            if (passwordInput.value.length < 6) {

                event.preventDefault();

                alert('Password must be at least 6 characters.');

                passwordInput.focus();

                return;

            }

            if (passwordInput.value !== confirmInput.value) {

                event.preventDefault();

                alert('Passwords do not match.');

                confirmInput.focus();

                return;

            }

        }

        const saveButton = document.getElementById('saveButton');

        saveButton.disabled = true;
        saveButton.textContent = 'Saving debtor...';

    });

    updatePassword();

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
        if (['SCRIPT', 'STYLE', 'I', 'svg'].includes(e.tagName) || e.closest('#sidebar, .sb-mobile-toggle')) return;
        const hasText = [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim());
        if (hasText && parseFloat(getComputedStyle(e).fontSize) < 14) e.style.setProperty('font-size', '14px', 'important');
    });
    grow();
    setTimeout(grow, 800);
});
</script>

{{-- DUPLICATE PASSWORD MODAL --}}
@php
    $dupPasswordError = collect($errors->get('password'))
        ->contains(fn ($message) => str_contains($message, 'already used'));
@endphp

<style>
.dup-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(23, 45, 72, .55);
    backdrop-filter: blur(3px);
}

.dup-modal-overlay.open {
    display: flex;
}

.dup-modal {
    width: min(420px, 100%);
    padding: 28px 26px 24px;
    text-align: center;
    background: #FFFFFF;
    border: 1px solid #E9E7DF;
    border-top: 4px solid #D5AD52;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(23, 45, 72, .30);
    animation: dupModalIn .22s ease;
}

.dup-modal-icon {
    width: 56px;
    height: 56px;
    margin: 0 auto 14px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #FFF1F0;
    border: 1px solid #F1D6D3;
    color: #B94C48;
    font-size: 28px;
    font-weight: 800;
}

.dup-modal h3 {
    margin-bottom: 8px;
    color: #172D48;
    font-size: 18px;
    font-weight: 800;
}

.dup-modal p {
    margin-bottom: 20px;
    color: #5D6B7C;
    font-size: 14px;
    line-height: 1.6;
}

.dup-modal button {
    width: 100%;
    min-height: 46px;
    padding: 12px 18px;
    border: 2px solid #D5AD52;
    border-radius: 10px;
    background: linear-gradient(135deg, #172D48, #294966);
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
}

.dup-modal button:hover {
    border-color: #E8C66D;
}

@keyframes dupModalIn {
    from { opacity: 0; transform: translateY(12px) scale(.97); }
    to   { opacity: 1; transform: none; }
}
</style>

<div
    class="dup-modal-overlay {{ $dupPasswordError ? 'open' : '' }}"
    id="dupPasswordModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="dupModalTitle"
>
    <div class="dup-modal">
        <div class="dup-modal-icon">!</div>
        <h3 id="dupModalTitle">Password already in use</h3>
        <p>
            Another customer is already using this password.
            Please choose a different password.
        </p>
        <button type="button" id="dupModalClose">Use another password</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('dupPasswordModal');
    var closeButton = document.getElementById('dupModalClose');

    if (!modal || !closeButton) {
        return;
    }

    function closeModal() {
        modal.classList.remove('open');

        var passwordField = document.getElementById('password');

        if (passwordField) {
            passwordField.focus();
        }
    }

    closeButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('open')) {
            closeModal();
        }
    });

    if (modal.classList.contains('open')) {
        closeButton.focus();
    }
});
</script>
</body>
</html>
