
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy: #1c3049;
            --navy-dark: #14263c;
            --navy-light: #304e6b;
            --gold: #c49a45;
            --gold-light: #f8f0df;
            --cream: #f5f4ef;
            --white: #fff;
            --text: #263548;
            --muted: #84909e;
            --border: #e8ebef;
            --green: #24845c;
            --red: #c64d4d;
            --shadow: 0 12px 35px rgba(28,48,73,.07);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html { scroll-behavior: smooth; }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 8% 5%, rgba(196,154,69,.09), transparent 25%),
                var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        button, input, textarea { font: inherit; }

        .topbar {
            height: 70px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy);
            font: 800 21px 'Manrope', sans-serif;
        }

        .brand span { color: var(--gold); }

        .brand-mark {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: #f4d58f;
            background: linear-gradient(145deg,var(--navy-light),var(--navy-dark));
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-note {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .secure-label {
            padding: 9px 13px;
            color: var(--green);
            background: #f1f7f3;
            border: 1px solid #dceee3;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
        }

        .page {
            width: min(100% - 36px, 1000px);
            margin: 32px auto 45px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            color: #788595;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
        }

        .back-link:hover { color: var(--navy); }

        .heading-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 23px;
        }

        .eyebrow {
            color: #ae8438;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        h1 {
            color: var(--navy);
            font: 800 clamp(27px,4vw,37px) 'Manrope',sans-serif;
            letter-spacing: -1px;
        }

        .subtitle {
            margin-top: 7px;
            color: var(--muted);
            font-size: 12px;
        }

        .record-label {
            padding: 11px 14px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: #758293;
            font-size: 11px;
        }

        .record-label strong { color: var(--navy); }

        .profile-banner {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px 22px;
            margin-bottom: 20px;
            border: 1px solid #e9e4d9;
            border-radius: 16px;
            background: linear-gradient(110deg,#fff,#fcfaf5);
            box-shadow: 0 5px 18px rgba(28,48,73,.03);
        }

        .avatar {
            width: 60px;
            height: 60px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            overflow: hidden;
            border: 3px solid white;
            border-radius: 17px;
            color: #f3d796;
            background: linear-gradient(145deg,#304e6b,#172d46);
            font: 800 22px 'Manrope',sans-serif;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-info { min-width: 0; }

        .profile-info h2 {
            color: var(--navy);
            font: 800 16px 'Manrope',sans-serif;
            overflow-wrap: anywhere;
        }

        .profile-info p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .profile-status {
            margin-left: auto;
            padding: 8px 12px;
            color: var(--green);
            background: #eff8f2;
            border: 1px solid #dceee3;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .form-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-top {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 23px 27px;
            color: white;
            background: linear-gradient(115deg,#203852,#304d68);
        }

        .card-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 13px;
            background: rgba(255,255,255,.13);
            color: #f1d18a;
        }

        .card-top h2 {
            font: 800 15px 'Manrope',sans-serif;
        }

        .card-top p {
            margin-top: 4px;
            color: rgba(255,255,255,.7);
            font-size: 10px;
        }

        .form-body { padding: 27px; }

        .alert {
            display: flex;
            gap: 11px;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 17px;
            font-size: 11px;
            line-height: 1.7;
        }

        .alert-error {
            color: #9d3333;
            background: #fff3f2;
            border: 1px solid #f3d6d3;
        }

        .alert-success {
            color: #1e704d;
            background: #eff9f3;
            border: 1px solid #d1ebda;
        }

        .alert ul {
            padding-left: 18px;
            margin-top: 5px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 17px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--navy);
            font: 800 14px 'Manrope',sans-serif;
        }

        .section-number {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: var(--gold-light);
            color: #a87d2c;
            font-size: 10px;
        }

        .section-description {
            color: #a0a8b2;
            font-size: 10px;
        }

        .fields {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 17px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .field.full { grid-column: 1 / -1; }

        label {
            color: #3d4b5c;
            font-size: 11px;
            font-weight: 800;
        }

        .required { color: var(--red); }

        .input-wrap { position: relative; }

        .input-wrap > i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #a1aab5;
            font-size: 12px;
            pointer-events: none;
        }

        .input-wrap input { padding-left: 39px; }

        input,textarea {
            width: 100%;
            border: 1px solid #e3e7eb;
            border-radius: 10px;
            background: #fbfcfd;
            padding: 12px 13px;
            color: var(--text);
            font: 500 12px 'DM Sans',sans-serif;
            outline: none;
            transition: .2s;
        }

        input { min-height: 45px; }

        textarea {
            min-height: 95px;
            resize: vertical;
            line-height: 1.6;
        }

        input:focus,textarea:focus {
            border-color: var(--gold);
            background: white;
            box-shadow: 0 0 0 3px rgba(196,154,69,.10);
        }

        input::placeholder,textarea::placeholder { color: #aab2bd; }

        .hint {
            color: #929ba7;
            font-size: 10px;
            line-height: 1.5;
        }

        .separator {
            height: 1px;
            background: var(--border);
            margin: 28px 0;
        }

        /* PASSWORD */

        .password-wrap input { padding-right: 45px; }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 9px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #929ba7;
            padding: 8px;
            cursor: pointer;
        }

        .password-toggle:hover { color: var(--gold); }

        .password-match { color: var(--green); }
        .password-mismatch { color: var(--red); }

        /* PHOTOS */

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 17px;
        }

        .photo-card {
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: #fcfcfd;
        }

        .photo-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 12px;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
        }

        .photo-heading i {
            width: 29px;
            height: 29px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: var(--gold-light);
            color: var(--gold);
        }

        .photo-preview {
            width: 100%;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 13px;
            border: 1px dashed #d5dbe2;
            border-radius: 11px;
            background: #f5f6f8;
            color: #9aa4af;
            font-size: 10px;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .empty-photo {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 9px;
        }

        .empty-photo i {
            color: #c2cad3;
            font-size: 27px;
        }

        input[type=file] {
            min-height: auto;
            padding: 8px;
            background: white;
            font-size: 10px;
        }

        input[type=file]::file-selector-button {
            border: 0;
            border-radius: 7px;
            background: #eaf0f5;
            color: var(--navy);
            padding: 8px 10px;
            margin-right: 7px;
            cursor: pointer;
            font-weight: 800;
        }

        .remove-photo {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            color: var(--red);
            font-size: 10px;
            font-weight: 700;
        }

        .remove-photo input {
            width: 15px;
            min-height: 15px;
            accent-color: var(--red);
        }

        .photo-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 16px;
            padding: 12px 14px;
            border: 1px solid #eee7d8;
            border-radius: 10px;
            color: #718093;
            background: #fcfaf5;
            font-size: 10px;
            line-height: 1.6;
        }

        .photo-note i {
            color: var(--gold);
            margin-top: 2px;
        }

        /* ACTIONS */

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 28px;
            padding: 19px;
            border: 1px solid #e8e6df;
            border-radius: 13px;
            background: #fafaf8;
        }

        .action-left,.button-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .save-reminder {
            color: #8993a0;
            font-size: 10px;
        }

        .btn {
            min-height: 44px;
            padding: 0 15px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid transparent;
            text-decoration: none;
            cursor: pointer;
            font: 800 10px 'DM Sans',sans-serif;
            transition: .2s;
        }

        .btn:hover { transform: translateY(-2px); }

        .btn-cancel {
            color: #667385;
            background: white;
            border-color: #e2e6eb;
        }

        .btn-reset {
            color: #92733c;
            background: #fffaf0;
            border-color: #eadfc7;
        }

        .btn-save {
            min-width: 180px;
            color: white;
            background: linear-gradient(135deg,#304e6b,#172d46);
            box-shadow: 0 5px 13px rgba(28,48,73,.15);
        }

        .btn-save:hover {
            background: linear-gradient(135deg,#3c5d7d,#1c3856);
        }

        .btn-save:disabled {
            opacity: .65;
            cursor: wait;
        }

        .bottom-information {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 11px;
            margin-top: 17px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: #fafafa;
            border: 1px solid #e9e9e4;
            border-radius: 10px;
        }

        .info-icon {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: var(--gold);
            background: var(--gold-light);
        }

        .info-item strong {
            display: block;
            color: var(--navy);
            font-size: 9px;
        }

        .info-item span {
            display: block;
            color: #929ba7;
            font-size: 8px;
            margin-top: 3px;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
            padding: 18px 20px;
            color: #8a95a2;
            background: rgba(255,255,255,.86);
            border: 1px solid #e9e9e4;
            border-radius: 13px;
            font-size: 9px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .footer-logo {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: #f4d58f;
            background: var(--navy);
        }

        .footer-brand strong {
            display: block;
            color: var(--navy);
            font: 800 11px 'Manrope',sans-serif;
        }

        .footer-brand small {
            display: block;
            margin-top: 3px;
            font-size: 8px;
        }

        .copyright {
            width: 100%;
            padding-top: 12px;
            border-top: 1px solid #eceeea;
            text-align: center;
        }

        .scroll-top {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            color: white;
            background: var(--navy);
            border: 0;
            border-radius: 11px;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: .2s;
        }

        .scroll-top.visible {
            opacity: 1;
            visibility: visible;
        }

        @media(max-width:700px) {
            .topbar { height: 62px; padding: 0 17px; }
            .brand { font-size: 18px; }
            .topbar-note { display: none; }
            .page { margin-top: 23px; }
            .heading-row { align-items: flex-start; flex-direction: column; }
            .record-label { display: none; }
            .form-body { padding: 19px; }
            .card-top { padding: 18px; }
            .fields,.photo-grid { grid-template-columns: 1fr; }
            .section-heading { align-items: flex-start; flex-direction: column; }
            .form-actions { align-items: stretch; flex-direction: column; }
            .action-left { flex-direction: column; align-items: stretch; }
            .button-group { display: grid; grid-template-columns: 1fr 1fr; }
            .button-group .btn { width: 100%; }
            .btn-save { grid-column: 1 / -1; }
            .bottom-information { grid-template-columns: 1fr; }
            .profile-status { font-size: 8px; padding: 7px; }
        }

        @media(max-width:390px) {
            .profile-status { display: none; }
            .button-group { grid-template-columns: 1fr; }
            .btn-save { grid-column: auto; }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="brand">
        <div class="brand-mark">
            <i class="fa-solid fa-chart-simple"></i>
        </div>
        <div>Track<span>&</span>Tally</div>
    </div>

    <div class="topbar-right">
        <span class="topbar-note">Customer Management</span>
        <div class="secure-label">
            <i class="fa-solid fa-shield-halved"></i>
            Secure Records
        </div>
    </div>
</header>

<main class="page">

    <a href="{{ route('debtors.show', $debtor->id) }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Back to customer details
    </a>

    <div class="heading-row">
        <div>
            <div class="eyebrow">
                <i class="fa-solid fa-user-pen"></i>
                Customer Management
            </div>
            <h1>Edit Customer</h1>
            <p class="subtitle">
                Update personal details, password, credit information, and photos.
            </p>
        </div>

        <div class="record-label">
            <i class="fa-regular fa-id-card"></i>
            Record ID: <strong>#{{ $debtor->id }}</strong>
        </div>
    </div>

    <div class="profile-banner">
        <div class="avatar" id="profileAvatar">
            @if(!empty($debtor->profile_photo_uri))
                <img src="{{ asset($debtor->profile_photo_uri) }}" alt="Customer profile">
            @else
                {{ strtoupper(substr($debtor->full_name ?? 'C', 0, 1)) }}
            @endif
        </div>

        <div class="profile-info">
            <h2>{{ $debtor->full_name ?? 'Customer' }}</h2>
            <p>
                <i class="fa-regular fa-user"></i>
                Customer record · #{{ $debtor->id }}
            </p>
        </div>

        <div class="profile-status">
            <i class="fa-solid fa-circle-check"></i>
            Existing Record
        </div>
    </div>

    <div class="form-card">

        <div class="card-top">
            <div class="card-icon">
                <i class="fa-solid fa-user-pen"></i>
            </div>
            <div>
                <h2>Customer Information</h2>
                <p>Update the customer's saved information.</p>
            </div>
        </div>

        <div class="form-body">

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        <strong>Please check the following:</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form id="editCustomerForm"
                  action="{{ route('debtors.update', $debtor->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- PERSONAL INFORMATION -->
                <div class="section-heading">
                    <div class="section-title">
                        <span class="section-number">01</span>
                        Personal Information
                    </div>
                    <span class="section-description">Basic customer details</span>
                </div>

                <div class="fields">

                    <div class="field full">
                        <label for="full_name">
                            Full Name <span class="required">*</span>
                        </label>
                        <div class="input-wrap">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" id="full_name" name="full_name"
                                value="{{ old('full_name', $debtor->full_name ?? '') }}"
                                placeholder="Enter customer's complete name"
                                maxlength="255" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="contact_number">Contact Number</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-phone"></i>
                            <input type="text" id="contact_number" name="contact_number"
                                value="{{ old('contact_number', $debtor->contact_number ?? '') }}"
                                placeholder="09XXXXXXXXX" maxlength="30">
                        </div>
                    </div>

                    <div class="field">
                        <label for="id_number">Valid ID Number</label>
                        <div class="input-wrap">
                            <i class="fa-regular fa-id-card"></i>
                            <input type="text" id="id_number" name="id_number"
                                value="{{ old('id_number', $debtor->id_number ?? '') }}"
                                placeholder="Enter ID number" maxlength="100">
                        </div>
                    </div>

                    <div class="field full">
                        <label for="address">Complete Address</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-location-dot"></i>
                            <input type="text" id="address" name="address"
                                value="{{ old('address', $debtor->address ?? '') }}"
                                placeholder="Enter complete address" maxlength="1000">
                        </div>
                    </div>

                    <div class="field">
                        <label for="credit_limit">Credit Limit (₱)</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-peso-sign"></i>
                            <input type="number" id="credit_limit" name="credit_limit"
                                value="{{ old('credit_limit', $debtor->credit_limit ?? 0) }}"
                                placeholder="0.00" min="0" step="0.01">
                        </div>
                        <span class="hint">Maximum amount this customer is allowed to borrow.</span>
                    </div>

                    <div class="field">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes"
                            placeholder="Additional information about this customer..."
                            maxlength="2000">{{ old('notes', $debtor->notes ?? '') }}</textarea>
                    </div>

                </div>

                <!-- PASSWORD -->
                <div class="separator"></div>

                <div class="section-heading">
                    <div class="section-title">
                        <span class="section-number">02</span>
                        Change Password
                    </div>
                    <span class="section-description">Optional security update</span>
                </div>

                <div class="fields">

                    <div class="field">
                        <label for="password">New Password</label>
                        <div class="input-wrap password-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="password" name="password"
                                placeholder="Enter new password"
                                minlength="8" autocomplete="new-password">
                            <button type="button" class="password-toggle"
                                onclick="togglePassword('password', this)"
                                aria-label="Show password">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <span class="hint">Leave blank to keep the current password. Minimum 8 characters.</span>
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Confirm New Password</label>
                        <div class="input-wrap password-wrap">
                            <i class="fa-solid fa-shield-halved"></i>
                            <input type="password" id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Confirm new password"
                                minlength="8" autocomplete="new-password">
                            <button type="button" class="password-toggle"
                                onclick="togglePassword('password_confirmation', this)"
                                aria-label="Show password">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <span class="hint" id="passwordMessage">
                            Enter the same password to confirm.
                        </span>
                    </div>

                </div>

                <div class="photo-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>
                        Passwords are securely hashed before saving.
                        Leave both fields blank if you do not want to change the password.
                    </span>
                </div>

                <!-- CUSTOMER PHOTOS -->
                <div class="separator"></div>

                <div class="section-heading">
                    <div class="section-title">
                        <span class="section-number">03</span>
                        Customer Photos
                    </div>
                    <span class="section-description">Upload or replace images</span>
                </div>

                <div class="photo-grid">

                    <div class="photo-card">
                        <div class="photo-heading">
                            <i class="fa-solid fa-camera"></i>
                            Profile Photo
                        </div>

                        <div class="photo-preview" id="profilePreview">
                            @if(!empty($debtor->profile_photo_uri))
                                <img src="{{ asset($debtor->profile_photo_uri) }}" alt="Current profile photo">
                            @else
                                <div class="empty-photo">
                                    <i class="fa-regular fa-image"></i>
                                    <span>No profile photo uploaded</span>
                                </div>
                            @endif
                        </div>

                        <div class="field">
                            <label for="profile_photo">Choose New Profile Photo</label>
                            <input type="file" id="profile_photo" name="profile_photo"
                                accept="image/jpeg,image/png,image/webp">
                            <span class="hint">JPG, PNG, or WEBP. Maximum 4 MB.</span>
                        </div>

                        @if(!empty($debtor->profile_photo_uri))
                            <label class="remove-photo">
                                <input type="checkbox" name="remove_profile_photo" value="1">
                                Remove current profile photo
                            </label>
                        @endif
                    </div>

                    <div class="photo-card">
                        <div class="photo-heading">
                            <i class="fa-solid fa-address-card"></i>
                            Valid ID Photo
                        </div>

                        <div class="photo-preview" id="idPreview">
                            @if(!empty($debtor->id_photo_uri))
                                <img src="{{ asset($debtor->id_photo_uri) }}" alt="Current ID photo">
                            @else
                                <div class="empty-photo">
                                    <i class="fa-regular fa-image"></i>
                                    <span>No ID photo uploaded</span>
                                </div>
                            @endif
                        </div>

                        <div class="field">
                            <label for="id_photo">Choose New ID Photo</label>
                            <input type="file" id="id_photo" name="id_photo"
                                accept="image/jpeg,image/png,image/webp">
                            <span class="hint">JPG, PNG, or WEBP. Maximum 4 MB.</span>
                        </div>

                        @if(!empty($debtor->id_photo_uri))
                            <label class="remove-photo">
                                <input type="checkbox" name="remove_id_photo" value="1">
                                Remove current ID photo
                            </label>
                        @endif
                    </div>

                </div>

                <div class="photo-note">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>
                        Selecting a new image will replace the existing image after saving.
                    </span>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="form-actions">

                    <div class="action-left">
                        <a href="{{ route('debtors.show', $debtor->id) }}"
                           class="btn btn-cancel">
                            <i class="fa-solid fa-arrow-left"></i>
                            Cancel
                        </a>

                        <span class="save-reminder">
                            <i class="fa-solid fa-circle-info"></i>
                            Your changes will be saved to this customer record.
                        </span>
                    </div>

                    <div class="button-group">
                        <button type="reset" class="btn btn-reset">
                            <i class="fa-solid fa-rotate-left"></i>
                            Reset Changes
                        </button>

                        <button type="submit" class="btn btn-save" id="saveButton">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Save Changes
                        </button>
                    </div>

                </div>

            </form>

            <div class="bottom-information">

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div>
                        <strong>Protected Records</strong>
                        <span>Customer information management</span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-image"></i></div>
                    <div>
                        <strong>Photo Preview</strong>
                        <span>Review images before saving</span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                    <div>
                        <strong>Easy Management</strong>
                        <span>Keep customer details organized</span>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <footer class="footer">

        <div class="footer-brand">
            <div class="footer-logo">
                <i class="fa-solid fa-chart-simple"></i>
            </div>
            <div>
                <strong>Track&Tally</strong>
                <small>Smart Customer and Store Management</small>
            </div>
        </div>

        <div>
            <i class="fa-solid fa-shield-halved"></i>
            Customer information management
        </div>

        <div class="copyright">
            © {{ date('Y') }} Track&Tally. All rights reserved.
        </div>

    </footer>

</main>

<button type="button" class="scroll-top" id="scrollTop" aria-label="Scroll to top">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<script>
    // SHOW / HIDE PASSWORD
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // PASSWORD VALIDATION
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('password_confirmation');
    const passwordMessage = document.getElementById('passwordMessage');

    function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirmation = confirmPasswordInput.value;

        if (!password && !confirmation) {
            passwordMessage.textContent = 'Leave blank to keep the current password.';
            passwordMessage.className = 'hint';
            return true;
        }

        if (!password || !confirmation) {
            passwordMessage.textContent = 'Please fill in both password fields.';
            passwordMessage.className = 'hint password-mismatch';
            return false;
        }

        if (password !== confirmation) {
            passwordMessage.textContent = 'Passwords do not match.';
            passwordMessage.className = 'hint password-mismatch';
            return false;
        }

        passwordMessage.textContent = 'Passwords match!';
        passwordMessage.className = 'hint password-match';
        return true;
    }

    passwordInput.addEventListener('input', checkPasswordMatch);
    confirmPasswordInput.addEventListener('input', checkPasswordMatch);

    // IMAGE PREVIEW
    function previewImage(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);

        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];

            if (!file) return;

            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, PNG, or WEBP image.');
                this.value = '';
                return;
            }

            if (file.size > 4 * 1024 * 1024) {
                alert('The image must not exceed 4 MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                preview.innerHTML = '';

                const image = document.createElement('img');
                image.src = event.target.result;
                image.alt = 'Selected photo preview';

                preview.appendChild(image);

                if (inputId === 'profile_photo') {
                    const avatar = document.getElementById('profileAvatar');
                    avatar.innerHTML = '';

                    const avatarImage = document.createElement('img');
                    avatarImage.src = event.target.result;
                    avatarImage.alt = 'New profile preview';

                    avatar.appendChild(avatarImage);
                }
            };

            reader.readAsDataURL(file);
        });
    }

    previewImage('profile_photo', 'profilePreview');
    previewImage('id_photo', 'idPreview');

    // FORM SUBMISSION
    document.getElementById('editCustomerForm').addEventListener('submit', function (event) {
        if (!checkPasswordMatch()) {
            event.preventDefault();
            confirmPasswordInput.focus();
            return;
        }

        if (!this.checkValidity()) return;

        const button = document.getElementById('saveButton');

        if (button.disabled) {
            event.preventDefault();
            return;
        }

        button.disabled = true;
        button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
    });

    // RESET PASSWORD MESSAGE
    document.getElementById('editCustomerForm').addEventListener('reset', function () {
        setTimeout(() => {
            checkPasswordMatch();
        }, 0);
    });

    // SCROLL TO TOP
    const scrollTopButton = document.getElementById('scrollTop');

    window.addEventListener('scroll', function () {
        scrollTopButton.classList.toggle('visible', window.scrollY > 300);
    });

    scrollTopButton.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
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
