
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#172943">

    <title>Debtor Login | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* =========================================
           GLOBAL RESET
        ========================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        :root {
            --navy: #172943;
            --navy-light: #355779;
            --gold: #d5aa48;
            --gold-light: #f0d48b;
            --text: #35445a;
            --muted: #8490a0;
            --border: #e0e5eb;
        }

        html {
            width: 100%;
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            width: 100%;
            min-height: 100vh;
            min-height: 100svh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 40px 25px;

            overflow-x: hidden;
            position: relative;

            background: linear-gradient(
                135deg,
                #eef1f6,
                #dce5ef,
                #f7f3e9
            );

            background-size: 200% 200%;
            animation: backgroundMove 12s ease infinite;
        }

        button,
        input {
            font: inherit;
        }

        button {
            -webkit-tap-highlight-color: transparent;
        }

        /* =========================================
           BACKGROUND ANIMATION
        ========================================= */

        @keyframes backgroundMove {
            0%, 100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .circle {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(2px);
            z-index: 0;
        }

        .circle-one {
            width: 330px;
            height: 330px;
            background: rgba(213,170,72,.15);
            top: -100px;
            left: -100px;
        }

        .circle-two {
            width: 400px;
            height: 400px;
            background: rgba(53,87,121,.12);
            bottom: -150px;
            right: -120px;
        }

        /* =========================================
           LOGIN CONTAINER - DEFAULT DESKTOP
        ========================================= */

        .container {
            width: 100%;
            max-width: 520px;

            padding: 48px;

            margin: auto;

            position: relative;
            z-index: 1;

            border-radius: 30px;

            background: rgba(255,255,255,.93);

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);

            border: 1px solid rgba(255,255,255,.9);

            box-shadow: 0 25px 70px rgba(23,41,67,.13);

            animation: appear .7s ease;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================================
           BRAND
        ========================================= */

        .brand {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 11px;
            margin-bottom: 30px;
        }

        .brand img {
            width: 52px;
            height: 52px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand h2 {
            color: var(--navy);
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .brand span {
            color: var(--gold);
        }

        .divider {
            width: 55px;
            height: 4px;
            border-radius: 10px;

            background: linear-gradient(
                90deg,
                var(--gold),
                var(--gold-light)
            );

            margin: 0 auto 25px;
        }

        /* =========================================
           USER ICON
        ========================================= */

        .icon {
            width: 82px;
            height: 82px;

            display: flex;
            justify-content: center;
            align-items: center;

            margin: 0 auto 20px;

            border-radius: 26px;

            background: linear-gradient(
                135deg,
                #eaf0f7,
                #f7f1df
            );

            border: 1px solid #e5eaf0;

            box-shadow: 0 8px 20px rgba(23,41,67,.07);

            font-size: 37px;
        }

        /* =========================================
           HEADINGS
        ========================================= */

        h1 {
            text-align: center;
            color: var(--navy);

            font-size: 29px;
            font-weight: 900;
            letter-spacing: -1px;

            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: var(--muted);

            font-size: 13px;
            line-height: 1.8;

            margin-bottom: 32px;
        }

        /* =========================================
           ALERT MESSAGES
        ========================================= */

        .alert,
        .success-alert {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 11px;

            font-size: 12px;
            line-height: 1.6;

            overflow-wrap: anywhere;
        }

        .alert {
            background: #fff0ef;
            border: 1px solid #ffd5d2;
            color: #a52d2d;
        }

        .success-alert {
            background: #eaf8ef;
            border: 1px solid #c5e9d0;
            color: #24733d;
        }

        .error {
            color: #c62828;
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.5;
        }

        /* =========================================
           FORM
        ========================================= */

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            color: var(--text);

            font-size: 12px;
            font-weight: 800;

            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
            width: 100%;
        }

        .input-icon {
            position: absolute;

            left: 16px;
            top: 50%;

            transform: translateY(-50%);

            color: #9aa6b5;
            font-size: 17px;

            pointer-events: none;
        }

        input {
            display: block;

            width: 100%;
            min-width: 0;
            min-height: 52px;

            padding: 16px 45px;

            border: 1px solid var(--border);
            border-radius: 13px;

            outline: none;

            font-size: 13px;
            color: var(--navy);

            background: #f9fafc;

            transition: .3s;
        }

        input:focus {
            border-color: var(--gold);
            background: white;

            box-shadow: 0 0 0 4px rgba(213,170,72,.13);
        }

        input::placeholder {
            color: #aab3bf;
        }

        .toggle-password {
            position: absolute;

            right: 14px;
            top: 50%;

            transform: translateY(-50%);

            border: none;
            background: transparent;

            cursor: pointer;

            color: #8995a4;
            font-size: 12px;
            font-weight: 700;

            padding: 8px 3px;

            transition: color .2s;
        }

        .toggle-password:hover {
            color: var(--gold);
        }

        /* =========================================
           LOGIN BUTTON
        ========================================= */

        .login-btn {
            width: 100%;
            min-height: 52px;

            padding: 16px;
            margin-top: 12px;

            border: none;
            border-radius: 13px;

            background: linear-gradient(
                135deg,
                var(--navy-light),
                var(--navy)
            );

            color: white;

            font-size: 14px;
            font-weight: 800;

            cursor: pointer;

            transition: .3s;

            box-shadow: 0 10px 22px rgba(23,41,67,.2);
        }

        .login-btn span {
            margin-left: 5px;
            font-size: 17px;
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 27px rgba(23,41,67,.27);
        }

        .login-btn:active {
            transform: scale(.98);
        }

        /* =========================================
           BACK LINK
        ========================================= */

        .back {
            display: block;

            text-align: center;
            margin-top: 27px;

            color: #a47b25;

            font-size: 12px;
            font-weight: 800;

            text-decoration: none;

            transition: .2s;
        }

        .back:hover {
            color: var(--navy);
        }

        /* =========================================
           FOOTER
        ========================================= */

        .footer {
            text-align: center;

            margin-top: 25px;
            padding-top: 18px;

            border-top: 1px solid #edf0f3;

            color: #a1aab5;
            font-size: 10px;
            line-height: 1.6;
        }

        /* =========================================
           LARGE DESKTOP
           1367px AND ABOVE
        ========================================= */

        @media screen and (min-width: 1367px) {

            .container {
                max-width: 540px;
                padding: 50px;
                border-radius: 32px;
            }

            .brand img {
                width: 56px;
                height: 56px;
            }

            .brand h2 {
                font-size: 27px;
            }

            h1 {
                font-size: 31px;
            }

            .subtitle {
                font-size: 14px;
            }

            input {
                min-height: 55px;
                font-size: 14px;
            }

            .login-btn {
                min-height: 55px;
                font-size: 15px;
            }
        }

        /* =========================================
           LAPTOP
           1025px - 1366px
        ========================================= */

        @media screen and (min-width: 1025px) and (max-width: 1366px) {

            body {
                padding: 35px 30px;
            }

            .container {
                max-width: 480px;
                padding: 42px;
                border-radius: 27px;
            }

        }

        /* =========================================
           SMALL LAPTOP
           769px - 1024px
        ========================================= */

        @media screen and (min-width: 769px) and (max-width: 1024px) {

            body {
                padding: 30px 25px;
            }

            .container {
                max-width: 450px;
                padding: 38px;
                border-radius: 25px;
            }

            .brand {
                margin-bottom: 25px;
            }

            .brand img {
                width: 47px;
                height: 47px;
            }

            .brand h2 {
                font-size: 23px;
            }

            .icon {
                width: 75px;
                height: 75px;
                font-size: 33px;
            }

            h1 {
                font-size: 26px;
            }

            .subtitle {
                font-size: 12px;
                margin-bottom: 27px;
            }

        }

        /* =========================================
           TABLET
           600px - 768px
        ========================================= */

        @media screen and (min-width: 600px) and (max-width: 768px) {

            body {
                padding: 30px 24px;
            }

            .container {
                width: 100%;
                max-width: 430px;
                padding: 34px;
                border-radius: 24px;
            }

            .brand {
                gap: 9px;
                margin-bottom: 23px;
            }

            .brand img {
                width: 44px;
                height: 44px;
            }

            .brand h2 {
                font-size: 23px;
            }

            .divider {
                margin-bottom: 21px;
            }

            .icon {
                width: 70px;
                height: 70px;
                font-size: 31px;
                border-radius: 21px;
                margin-bottom: 16px;
            }

            h1 {
                font-size: 25px;
            }

            .subtitle {
                font-size: 12px;
                margin-bottom: 25px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            label {
                font-size: 11px;
            }

            input {
                min-height: 49px;
                padding: 14px 43px;
                font-size: 13px;
            }

            .login-btn {
                min-height: 49px;
                padding: 14px;
            }

            .circle-one {
                width: 230px;
                height: 230px;
            }

            .circle-two {
                width: 270px;
                height: 270px;
            }

        }

        /* =========================================
           MOBILE
           400px - 599px
        ========================================= */

        @media screen and (min-width: 400px) and (max-width: 599px) {

            body {
                padding: 22px 18px;
                align-items: center;
            }

            .container {
                width: 100%;
                max-width: 420px;
                padding: 29px 25px;
                border-radius: 22px;
            }

            .brand {
                gap: 8px;
                margin-bottom: 21px;
            }

            .brand img {
                width: 42px;
                height: 42px;
            }

            .brand h2 {
                font-size: 22px;
            }

            .divider {
                margin-bottom: 20px;
            }

            .icon {
                width: 65px;
                height: 65px;
                font-size: 29px;
                border-radius: 19px;
                margin-bottom: 16px;
            }

            h1 {
                font-size: 24px;
            }

            .subtitle {
                font-size: 12px;
                line-height: 1.7;
                margin-bottom: 24px;
            }

            .form-group {
                margin-bottom: 17px;
            }

            label {
                font-size: 11px;
                margin-bottom: 8px;
            }

            input {
                min-height: 49px;
                padding: 14px 42px;
                font-size: 13px;
                border-radius: 12px;
            }

            .input-icon {
                left: 13px;
                font-size: 15px;
            }

            .toggle-password {
                right: 11px;
                font-size: 11px;
            }

            .login-btn {
                min-height: 49px;
                padding: 14px;
                font-size: 13px;
                border-radius: 12px;
            }

            .back {
                margin-top: 22px;
            }

            .footer {
                margin-top: 20px;
                padding-top: 15px;
            }

            .circle-one {
                width: 190px;
                height: 190px;
            }

            .circle-two {
                width: 220px;
                height: 220px;
            }

        }

        /* =========================================
           SMALL MOBILE
           320px - 399px
        ========================================= */

        @media screen and (max-width: 399px) {

            body {
                padding: 16px 12px;
                align-items: center;
            }

            .container {
                width: 100%;
                max-width: 360px;
                padding: 24px 19px;
                border-radius: 19px;
            }

            .brand {
                gap: 7px;
                margin-bottom: 19px;
            }

            .brand img {
                width: 39px;
                height: 39px;
            }

            .brand h2 {
                font-size: 20px;
            }

            .divider {
                margin-bottom: 18px;
            }

            .icon {
                width: 60px;
                height: 60px;
                font-size: 27px;
                border-radius: 18px;
                margin-bottom: 15px;
            }

            h1 {
                font-size: 22px;
                margin-bottom: 8px;
            }

            .subtitle {
                font-size: 11px;
                line-height: 1.7;
                margin-bottom: 22px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            label {
                font-size: 10px;
                margin-bottom: 8px;
            }

            input {
                width: 100%;
                min-height: 46px;
                padding: 13px 38px;
                font-size: 12px;
                border-radius: 11px;
            }

            .input-icon {
                left: 11px;
                font-size: 14px;
            }

            .toggle-password {
                right: 9px;
                font-size: 10px;
            }

            .login-btn {
                min-height: 46px;
                padding: 13px;
                font-size: 12px;
                border-radius: 11px;
            }

            .back {
                margin-top: 20px;
                font-size: 11px;
            }

            .footer {
                margin-top: 18px;
                padding-top: 14px;
                font-size: 9px;
            }

            .alert,
            .success-alert {
                padding: 11px;
                font-size: 11px;
            }

            .circle-one {
                width: 160px;
                height: 160px;
            }

            .circle-two {
                width: 190px;
                height: 190px;
            }

        }

        /* =========================================
           LANDSCAPE MOBILE / SHORT SCREENS
        ========================================= */

        @media screen and (max-height: 600px) and (max-width: 900px) {

            body {
                align-items: flex-start;
                padding-top: 15px;
                padding-bottom: 15px;
            }

            .container {
                margin: auto;
            }

        }

        /* =========================================
           ACCESSIBILITY
        ========================================= */

        input:focus-visible,
        button:focus-visible,
        a:focus-visible {
            outline: 3px solid rgba(213,170,72,.55);
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }

        }

    </style>
</head>

<body>

    <!-- BACKGROUND DECORATIONS -->

    <div class="circle circle-one"></div>
    <div class="circle circle-two"></div>

    <!-- LOGIN CONTAINER -->

    <main class="container">

        <!-- BRAND -->

        <div class="brand">

            <img
                src="{{ asset('icon.png') }}"
                alt="Track&Tally Logo"
            >

            <h2>Track<span>&</span>Tally</h2>

        </div>

        <div class="divider"></div>

        <!-- USER ICON -->

        <div class="icon" aria-hidden="true">
            👤
        </div>

        <!-- TITLE -->

        <h1>Welcome Back!</h1>

        <p class="subtitle">
            Sign in to your debtor account and easily
            monitor your outstanding balance and payment records.
        </p>

        <!-- SUCCESS MESSAGE -->

        @if (session('success'))

            <div class="success-alert" role="status">
                {{ session('success') }}
            </div>

        @endif

        <!-- ERROR MESSAGE -->

        @if ($errors->any())

            <div class="alert" role="alert">
                {{ $errors->first() }}
            </div>

        @endif

        <!-- LOGIN FORM -->

        <form
            method="POST"
            action="{{ route('debtor.login.submit') }}"
        >

            @csrf

            <!-- PHONE NUMBER -->

            <div class="form-group">

                <label for="phone_number">
                    PHONE NUMBER
                </label>

                <div class="input-wrapper">

                    <span class="input-icon" aria-hidden="true">
                        ☎
                    </span>

                    <input
                        type="tel"
                        id="phone_number"
                        name="phone_number"
                        placeholder="Enter your phone number"
                        value="{{ old('phone_number') }}"
                        autocomplete="tel"
                        inputmode="tel"
                        maxlength="20"
                        required
                    >

                </div>

                @error('phone_number')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>

            <!-- PASSWORD -->

            <div class="form-group">

                <label for="password">
                    PASSWORD / PIN
                </label>

                <div class="input-wrapper">

                    <span class="input-icon" aria-hidden="true">
                        🔒
                    </span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password or PIN"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        id="toggleText"
                        aria-label="Show password"
                        aria-controls="password"
                    >
                        SHOW
                    </button>

                </div>

                @error('password')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>

            <!-- LOGIN BUTTON -->

            <button type="submit" class="login-btn">
                Sign In <span aria-hidden="true">→</span>
            </button>

        </form>

        <!-- BACK TO HOME -->

        <a href="{{ route('home') }}" class="back">
            ← Back to Home
        </a>

        <!-- FOOTER -->

        <div class="footer">
            © {{ date('Y') }} Track&Tally. All rights reserved.
        </div>

    </main>

    <!-- SHOW / HIDE PASSWORD -->

    <script>

        function togglePassword() {

            const password = document.getElementById('password');
            const toggleText = document.getElementById('toggleText');

            if (password.type === 'password') {

                password.type = 'text';

                toggleText.textContent = 'HIDE';
                toggleText.setAttribute('aria-label', 'Hide password');

            } else {

                password.type = 'password';

                toggleText.textContent = 'SHOW';
                toggleText.setAttribute('aria-label', 'Show password');

            }

        }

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
</body>
</html>
