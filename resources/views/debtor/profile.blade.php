<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Track & Tally debtor profile">
<title>My Profile | Track&Tally</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    /* ===== 1. BASE ===== */
    :root { --navy:#172943; --gold:#d5aa48; --bg:#f4f6fa; --muted:#7b8797; --border:#e8ecf2; --green:#219653; }
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter',sans-serif; }
    body { background:#dfe4ec; color:var(--navy); }
    body.menu-open { overflow:hidden; }
    button, a { -webkit-tap-highlight-color:transparent; }
    button:focus-visible, a:focus-visible { outline:3px solid var(--gold); outline-offset:2px; }

    /* ===== 2. PHONE FRAME (tanang screen) ===== */
    .phone { max-width:430px; min-height:100vh; margin:0 auto; background:var(--bg); box-shadow:0 0 30px rgba(23,41,67,.15); }

    /* ===== 3. HEADER ===== */
    .app-header { display:flex; justify-content:space-between; align-items:center; padding:14px 16px 10px; }
    .brand { display:flex; align-items:center; gap:10px; }
    .brand-logo { width:38px; height:38px; object-fit:contain; border-radius:10px; }
    .brand-name { font-size:18px; font-weight:900; }
    .brand-name span, .welcome h1 span, .footer span { color:var(--gold); }
    .header-actions { display:flex; gap:8px; }
    .avatar, .icon-button { width:40px; height:40px; display:grid; place-items:center; border-radius:12px; }
    .avatar { background:linear-gradient(135deg,#fff5dc,#e6c46e); }
    .icon-button { border:1px solid var(--border); background:#fff; color:var(--navy); cursor:pointer; }

    /* ===== 4. CONTENT ===== */
    .main { padding:4px 16px 100px; }
    .date-label { color:var(--muted); font-size:12px; font-weight:700; margin-bottom:14px; }
    .welcome { display:flex; justify-content:space-between; align-items:flex-end; gap:12px; padding:22px 18px; margin-bottom:22px; border-radius:18px; color:#fff; background:linear-gradient(135deg,#355779,#172943 80%); }
    .welcome-tag { font-size:11px; font-weight:800; color:#f1d48d; margin-bottom:10px; }
    .welcome h1 { font-size:23px; line-height:1.3; }
    .welcome p { color:#c7d3df; font-size:13px; line-height:1.6; margin-top:8px; }
    .welcome-icon { flex-shrink:0; width:48px; height:48px; display:grid; place-items:center; border-radius:14px; background:rgba(255,255,255,.12); color:#f1d48d; font-size:20px; }
    .section-heading, .panel-heading { display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:12px; }
    h2 { font-size:16px; }
    h3 { font-size:14px; }
    .section-heading p, .panel-heading p { color:var(--muted); font-size:12px; margin-top:4px; }
    .account-tag { flex-shrink:0; padding:7px 9px; border-radius:9px; background:#fff8e8; color:#8f6a1c; font-size:11px; font-weight:800; }

    /* ===== 5. CARDS ===== */
    .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:20px; }
    .info-card, .panel { background:#fff; border:1px solid var(--border); border-radius:15px; padding:14px; min-width:0; }
    .info-card.full { grid-column:span 2; }
    .info-icon { width:36px; height:36px; display:grid; place-items:center; border-radius:11px; margin-bottom:10px; }
    .blue { background:#eaf1f9; color:#355779; }
    .gold { background:#fff5dc; color:#c39432; }
    .green { background:#e8f7ef; color:var(--green); }
    .info-label, .info-description { color:var(--muted); font-size:11px; }
    .info-label { font-weight:800; }
    .info-value { font-size:18px; font-weight:900; margin:5px 0 3px; overflow-wrap:anywhere; }
    .panel { margin-bottom:12px; }
    .panel-heading > i { color:var(--gold); }
    .notice { padding:12px; margin-bottom:12px; border-radius:10px; background:#fff4df; color:#8a5b00; font-size:12px; line-height:1.6; }

    /* ===== 6. PAYMENT LIST ===== */
    .payment { display:flex; justify-content:space-between; gap:12px; padding:13px 0; border-top:1px solid var(--border); font-size:12px; color:var(--muted); line-height:1.8; }
    .payment > div { min-width:0; overflow-wrap:anywhere; }
    .payment strong { display:block; color:var(--navy); font-size:13px; }
    .payment-right { text-align:right; flex-shrink:0; }
    .payment .amount-text { color:var(--green); font-size:14px; }
    .status { display:inline-block; padding:2px 10px; border-radius:20px; background:#eaf8ef; color:var(--green); font-weight:800; }
    .empty-state { text-align:center; padding:28px 10px; color:var(--muted); font-size:12px; line-height:1.8; }
    .view-debts { display:block; text-align:center; padding:13px; border-radius:10px; background:var(--navy); color:#fff; text-decoration:none; font-size:13px; font-weight:800; }
    .footer { text-align:center; padding-top:10px; color:var(--muted); font-size:11px; line-height:1.8; }

    /* ===== 7. SIDEBAR ===== */
    .overlay { position:fixed; inset:0; z-index:1000; background:rgba(10,20,35,.55); opacity:0; visibility:hidden; transition:.25s; }
    .overlay.show { opacity:1; visibility:visible; }
    .sidebar { position:fixed; z-index:1001; top:0; bottom:0; right:max(0px, calc(50% - 215px)); width:280px; max-width:85%; display:flex; flex-direction:column; overflow-y:auto; padding:20px 16px; color:#fff; background:#152640; visibility:hidden; opacity:0; transform:translateX(30px); transition:.25s; }
    .sidebar.show { visibility:visible; opacity:1; transform:none; }
    .sidebar-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
    .sidebar .brand-logo { background:#fff; padding:3px; }
    .close-menu { width:36px; height:36px; border:0; border-radius:10px; background:rgba(255,255,255,.1); color:#fff; cursor:pointer; }
    .menu-label { color:#8292a7; font-size:11px; font-weight:800; margin-bottom:10px; }
    .menu-links a { display:flex; align-items:center; gap:12px; padding:13px; border-radius:11px; color:#bdc9d7; text-decoration:none; font-size:14px; font-weight:600; }
    .menu-links a.active { background:var(--gold); color:var(--navy); }
    .menu-links i { width:20px; text-align:center; }
    .menu-bottom { margin-top:auto; }
    .help-card { margin:16px 0; padding:14px; border-radius:12px; background:rgba(255,255,255,.07); font-size:12px; line-height:1.7; }
    .logout-btn { width:100%; padding:13px; border:0; border-radius:11px; background:rgba(214,69,69,.18); color:#ffaaaa; font-weight:800; cursor:pointer; }

    /* ===== 8. BOTTOM NAV ===== */
    .bottom-nav { position:fixed; z-index:900; bottom:0; left:0; right:0; max-width:430px; margin:0 auto; display:grid; grid-template-columns:repeat(4,1fr); padding:8px 6px calc(8px + env(safe-area-inset-bottom)); background:#fff; border-top:1px solid var(--border); }
    .bottom-nav a, .bottom-nav button { display:flex; flex-direction:column; align-items:center; gap:4px; border:0; background:none; color:#7b8797; text-decoration:none; font-size:11px; font-weight:700; cursor:pointer; }
    .bottom-nav i { font-size:17px; }
    .bottom-nav .active { color:#a47b25; }

    /* ===== 9. PROFILE ===== */
    .alert { padding:12px; margin-bottom:12px; border-radius:11px; font-size:13px; line-height:1.6; overflow-wrap:anywhere; }
    .alert ul { padding-left:20px; }
    .alert-success { background:#e8f8f1; color:#16835d; }
    .alert-error { background:#fff0ef; color:#bd3d3d; }
    .profile-card { text-align:center; margin-bottom:12px; padding:22px 14px; }
    .large-avatar { width:96px; height:96px; margin:0 auto 12px; display:grid; place-items:center; overflow:hidden; border-radius:24px; background:linear-gradient(135deg,#fff5dc,#e6c46e); font-size:34px; font-weight:900; }
    .large-avatar img, .avatar img { width:100%; height:100%; object-fit:cover; }
    .avatar { overflow:hidden; }
    .active-badge { display:inline-block; margin-top:10px; padding:6px 12px; border-radius:20px; background:#eaf8ef; color:var(--green); font-size:11px; font-weight:800; }
    .account-row { display:flex; align-items:center; gap:12px; padding:12px 0; border-top:1px solid var(--border); }
    .row-icon { flex-shrink:0; width:38px; height:38px; display:grid; place-items:center; border-radius:11px; background:#f1f5f9; }
    .row-info { min-width:0; overflow-wrap:anywhere; }
    .row-info h4 { color:var(--muted); font-size:11px; }
    .row-info p { margin-top:3px; font-size:14px; font-weight:700; }
    .account-note { margin-top:12px; padding:12px; border-radius:10px; background:#fff8e8; color:#77694a; font-size:12px; line-height:1.7; }
    .password-field { margin-bottom:12px; }
    .password-field label { display:block; margin-bottom:6px; color:var(--muted); font-size:11px; font-weight:800; }
    .password-input { position:relative; }
    .password-input input { width:100%; padding:13px 48px 13px 12px; border:1px solid var(--border); border-radius:10px; background:#f8f9fb; color:var(--navy); font-size:16px; }
    .password-input input:focus { outline:2px solid var(--gold); background:#fff; }
    .toggle-password { position:absolute; top:0; bottom:0; right:0; width:46px; border:0; background:none; color:var(--muted); cursor:pointer; }
    .field-error { display:block; margin-top:5px; color:#d64545; font-size:12px; }
    .save-password { width:100%; padding:14px; border:0; border-radius:10px; background:var(--gold); color:var(--navy); font-size:13px; font-weight:900; cursor:pointer; }

    /* ===== 10. SIZE: parehas sa Transactions page ===== */
    body { background:var(--bg); }
    .phone { max-width:none; box-shadow:none; }
    .app-header, .main { width:100%; max-width:650px; margin:0 auto; }
    .app-header { padding:13px 15px 10px; }
    .main { padding:5px 15px 100px; }
    .brand-logo, .avatar, .icon-button { width:35px; height:35px; }
    .brand-name { font-size:16px; }
    .date-label, .welcome p, .section-heading p, .panel-heading p, .account-tag, .info-label, .info-description, .account-note, .footer, .alert, .notice,
    .row-info h4, .active-badge, .password-field label, .field-error, .save-password, .view-debts, .payment, .payment strong, .empty-state, .bottom-nav a, .bottom-nav button { font-size:14px; }
    .welcome { position:relative; overflow:hidden; padding:20px 17px; border-radius:17px; box-shadow:0 12px 28px rgba(23,41,67,.15); }
    .welcome::before { content:""; position:absolute; width:190px; height:190px; border-radius:50%; background:rgba(213,170,72,.12); right:-65px; top:-95px; }
    .welcome > * { position:relative; }
    .welcome-tag { display:inline-block; padding:7px 11px; border:1px solid rgba(213,170,72,.3); border-radius:30px; background:rgba(213,170,72,.17); font-size:14px; letter-spacing:1px; margin-bottom:14px; }
    .welcome h1 { font-size:21px; line-height:1.35; }
    .welcome p { line-height:1.8; }
    .info-value { font-size:15px; }
    .sidebar { right:0; }
    .bottom-nav { max-width:none; }
    @media (min-width:769px) {
        .app-header, .main { max-width:1000px; }
        .app-header { padding:22px 30px 15px; }
        .main { padding:10px 30px 60px; }
        .welcome { padding:30px 28px; }
        .welcome h1 { font-size:30px; }
        .bottom-nav { display:none; }
    }

    /* ===== 11. MODALS ===== */
    .modal-backdrop { position:fixed; inset:0; z-index:2000; display:flex; align-items:center; justify-content:center; padding:20px; background:rgba(10,20,35,.6); opacity:0; visibility:hidden; transition:.2s; }
    .modal-backdrop.show { opacity:1; visibility:visible; }
    .modal-box { width:100%; max-width:380px; padding:26px 22px 20px; border-radius:18px; background:#fff; text-align:center; box-shadow:0 20px 50px rgba(10,20,35,.35); transform:translateY(14px) scale(.97); transition:.2s; }
    .modal-backdrop.show .modal-box { transform:none; }
    .modal-icon { width:60px; height:60px; margin:0 auto 14px; display:grid; place-items:center; border-radius:50%; font-size:24px; }
    .modal-icon.confirm { background:#fff5dc; color:#c39432; }
    .modal-icon.warning { background:#fff0ef; color:#d64545; }
    .modal-box h3 { font-size:18px; margin-bottom:8px; }
    .modal-box p { color:var(--muted); font-size:14px; line-height:1.7; margin-bottom:20px; }
    .modal-actions { display:flex; gap:10px; }
    .modal-actions button { flex:1; padding:13px; border:0; border-radius:10px; font-size:14px; font-weight:800; cursor:pointer; }
    .btn-cancel { background:#eef1f5; color:var(--navy); }
    .btn-confirm { background:var(--gold); color:var(--navy); }
    .btn-ok { background:var(--navy); color:#fff; }
</style>
</head>
<body>

@php
    // Debtor information
    $debtorName = $debtor->full_name ?? session('debtor_name', 'Customer');
    $debtorContact = $debtor->contact_number ?? session('debtor_contact', 'Not provided');
    $profilePicture = $debtor->profile_picture ?? null;
    $email = $debtor->email ?? null;
    $address = $debtor->address ?? null;
    $initial = strtoupper(substr(trim($debtorName), 0, 1));
    $createdAt = !empty($debtor->created_at) ? \Carbon\Carbon::parse($debtor->created_at) : null;

    // Warning modal data sent from the controller
    $passwordModal = session('password_modal');
@endphp

<div class="phone">
    <div class="overlay" id="overlay" onclick="closeMenu()"></div>

@php
    $links = [
        ['debtor.dashboard', 'fa-house', 'Dashboard'],
        ['debtor.debts', 'fa-wallet', 'My Debts'],
        ['debtor.transactions', 'fa-receipt', 'Transactions'],
        ['debtor.payment-history', 'fa-clock-rotate-left', 'Payment History'],
        ['debtor.notifications', 'fa-bell', 'Notifications'],
        ['debtor.profile', 'fa-user', 'My Profile'],
    ];
@endphp

<aside class="sidebar" id="sidebar" aria-label="Debtor menu">

    <div class="sidebar-top">
        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo" class="brand-logo">
            <div class="brand-name">Track<span>&</span>Tally</div>
        </div>

        <button class="close-menu" type="button" onclick="closeMenu()" aria-label="Close menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="menu-label">DEBTOR MENU</div>

    <nav class="menu-links">
        @foreach($links as [$name, $icon, $label])
            <a href="{{ route($name) }}" @class(['active' => request()->routeIs($name)])>
                <i class="fa-solid {{ $icon }}"></i>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    <div class="menu-bottom">
        @include('partials.debtor-user-card')
        <div class="help-card">
            <i class="fa-solid fa-circle-question"></i>
            <h4>Need help?</h4>
            <p>Contact your store owner about your account or payments.</p>
        </div>

        <form action="{{ route('debtor.logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                Log Out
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
                @if($profilePicture)
                    <img src="{{ asset('storage/' . $profilePicture) }}" alt="Profile Picture">
                @else
                    <i class="fa-solid fa-user"></i>
                @endif
            </div>
            <button class="icon-button" type="button" onclick="toggleMenu()" aria-label="Open menu" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <main class="main">
        <div class="date-label">
            <i class="fa-regular fa-calendar"></i>
            {{ now()->format('l, F d, Y') }}
        </div>

        <section class="welcome">
            <div>
                <div class="welcome-tag">MY ACCOUNT PROFILE</div>
                <h1>Hello,<br><span>{{ $debtorName }}!</span></h1>
                <p>View your registered information. You can only change your password.</p>
            </div>
        </section>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="panel profile-card">
            <div class="large-avatar">
                @if($profilePicture)
                    <img src="{{ asset('storage/' . $profilePicture) }}" alt="Profile Picture">
                @else
                    {{ $initial }}
                @endif
            </div>
            <h2>{{ $debtorName }}</h2>
            <div class="active-badge">ACTIVE ACCOUNT</div>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h3>Personal Information</h3>
                    <p>These details cannot be edited here.</p>
                </div>
                <span class="account-tag"><i class="fa-solid fa-lock"></i> READ ONLY</span>
            </div>

            <div class="account-row">
                <div class="row-icon"><i class="fa-solid fa-user"></i></div>
                <div class="row-info">
                    <h4>Full Name</h4>
                    <p>{{ $debtorName }}</p>
                </div>
            </div>
            <div class="account-row">
                <div class="row-icon"><i class="fa-solid fa-phone"></i></div>
                <div class="row-info">
                    <h4>Contact Number</h4>
                    <p>{{ $debtorContact ?: 'Not provided' }}</p>
                </div>
            </div>
            <div class="account-row">
                <div class="row-icon"><i class="fa-solid fa-envelope"></i></div>
                <div class="row-info">
                    <h4>Email Address</h4>
                    <p>{{ $email ?: 'Not provided' }}</p>
                </div>
            </div>
            <div class="account-row">
                <div class="row-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div class="row-info">
                    <h4>Address</h4>
                    <p>{{ $address ?: 'Not provided' }}</p>
                </div>
            </div>
            <div class="account-row">
                <div class="row-icon"><i class="fa-solid fa-calendar"></i></div>
                <div class="row-info">
                    <h4>Registration Date</h4>
                    <p>{{ $createdAt ? $createdAt->format('M d, Y') : 'Not available' }}</p>
                </div>
            </div>

            <div class="account-note">Contact your store owner if you need to correct your information.</div>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h3>Change Password</h3>
                    <p>Only your account password can be changed here.</p>
                </div>
                <i class="fa-solid fa-key"></i>
            </div>

            <form action="{{ route('debtor.profile.password') }}" method="POST" id="passwordForm">
                @csrf
                @method('PUT')

                <div class="password-field">
                    <label for="current_password">CURRENT PASSWORD</label>
                    <div class="password-input">
                        <input type="password" name="current_password" id="current_password" placeholder="Enter current password" required autocomplete="current-password">
                        <button type="button" class="toggle-password" data-target="current_password" aria-label="Show password" aria-pressed="false">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('current_password') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="password-field">
                    <label for="password">NEW PASSWORD</label>
                    <div class="password-input">
                        <input type="password" name="password" id="password" placeholder="Enter new password" required autocomplete="new-password">
                        <button type="button" class="toggle-password" data-target="password" aria-label="Show password" aria-pressed="false">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="password-field">
                    <label for="password_confirmation">CONFIRM NEW PASSWORD</label>
                    <div class="password-input">
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm new password" required autocomplete="new-password">
                        <button type="button" class="toggle-password" data-target="password_confirmation" aria-label="Show password" aria-pressed="false">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="save-password">
                    <i class="fa-solid fa-lock"></i> UPDATE PASSWORD
                </button>
            </form>

            <div class="account-note">Enter your current password first. Keep your password private.</div>
        </section>

        <footer class="footer">
            © {{ date('Y') }} <span>Track&Tally</span>. All rights reserved.<br>Debtor Portal
        </footer>
    </main>
</div>

<nav class="bottom-nav" aria-label="Mobile navigation">
    <a href="{{ route('debtor.dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a>
    <a href="{{ route('debtor.debts') }}"><i class="fa-solid fa-wallet"></i><span>Debts</span></a>
    <a href="{{ route('debtor.transactions') }}"><i class="fa-solid fa-receipt"></i><span>Transactions</span></a>
    <button type="button" class="active" onclick="toggleMenu()"><i class="fa-solid fa-bars"></i><span>More</span></button>
</nav>

<!-- ===== CONFIRM MODAL ===== -->
<div class="modal-backdrop" id="confirmModal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
    <div class="modal-box">
        <div class="modal-icon confirm"><i class="fa-solid fa-key"></i></div>
        <h3 id="confirmTitle">Update Password?</h3>
        <p>Are you sure you want to change your password? You will use the new password the next time you log in.</p>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeModal('confirmModal')">Cancel</button>
            <button type="button" class="btn-confirm" id="confirmUpdate">Yes, Update</button>
        </div>
    </div>
</div>

<!-- ===== WARNING MODAL ===== -->
<div class="modal-backdrop {{ $passwordModal ? 'show' : '' }}" id="warningModal" role="alertdialog" aria-modal="true" aria-labelledby="warningTitle" aria-describedby="warningMessage">
    <div class="modal-box">
        <div class="modal-icon warning"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <h3 id="warningTitle">{{ $passwordModal['title'] ?? 'Warning' }}</h3>
        <p id="warningMessage">{{ $passwordModal['message'] ?? '' }}</p>
        <div class="modal-actions">
            <button type="button" class="btn-ok" onclick="closeModal('warningModal')">OK, Got It</button>
        </div>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function setMenu(isOpen) {
        sidebar.classList.toggle('show', isOpen);
        overlay.classList.toggle('show', isOpen);
        document.body.classList.toggle('menu-open', isOpen);
        document.querySelector('.icon-button').setAttribute('aria-expanded', isOpen);
    }

    function toggleMenu() { setMenu(!sidebar.classList.contains('show')); }
    function closeMenu() { setMenu(false); }

    // ===== Modals =====
    function openModal(id) { document.getElementById(id).classList.add('show'); }
    function closeModal(id) { document.getElementById(id).classList.remove('show'); }

    function showWarning(title, message) {
        document.getElementById('warningTitle').textContent = title;
        document.getElementById('warningMessage').textContent = message;
        openModal('warningModal');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMenu();
            closeModal('confirmModal');
            closeModal('warningModal');
        }
    });

    // Close a modal when clicking the dark background
    document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function (event) {
            if (event.target === backdrop) backdrop.classList.remove('show');
        });
    });

    // ===== Password form =====
    const passwordForm = document.getElementById('passwordForm');

    passwordForm.addEventListener('submit', function (event) {
        event.preventDefault(); // wait for confirmation first

        const current = document.getElementById('current_password').value;
        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('password_confirmation').value;

        if (password !== confirmation) {
            showWarning('Passwords Do Not Match', 'Your new password and the confirmation password are not the same. Please check them again.');
            return;
        }

        if (password === current) {
            showWarning('Same Password', 'Your new password is the same as your current password. Please use a different password.');
            return;
        }

        openModal('confirmModal');
    });

    document.getElementById('confirmUpdate').addEventListener('click', function () {
        this.disabled = true;
        this.textContent = 'Updating...';
        passwordForm.submit(); // form.submit() skips the submit event, so no loop
    });

    // Show / hide password
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            this.querySelector('i').className = show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
            this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            this.setAttribute('aria-pressed', show);
        });
    });
</script>
</body>
</html>