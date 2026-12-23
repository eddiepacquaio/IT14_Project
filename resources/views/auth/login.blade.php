
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Track&Tally</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        :root {
            --navy: #172943;
            --navy-light: #294363;
            --gold: #d5aa48;
            --gold-light: #f1d58d;
            --cream: #f7f5ef;
            --text: #26364d;
            --muted: #7c8795;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 20px;
            overflow-x: hidden;
            background:
                radial-gradient(circle at 15% 20%, #e7dfca 0, transparent 35%),
                radial-gradient(circle at 85% 80%, #dce3e9 0, transparent 35%),
                linear-gradient(135deg, #f5f3ed, #e9edf0, #f4f0e6);
        }

        /* BACKGROUND DECORATIONS */

        .ambient {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(3px);
            z-index: 0;
        }

        .ambient.one {
            width: 280px;
            height: 280px;
            background: rgba(213, 170, 72, .15);
            top: -90px;
            left: -70px;
        }

        .ambient.two {
            width: 360px;
            height: 360px;
            background: rgba(63, 93, 125, .12);
            bottom: -150px;
            right: -100px;
        }

        .ambient.three {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, .65);
            top: 65%;
            left: 10%;
            filter: blur(15px);
        }

        /* MAIN CONTAINER */

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1120px;
            min-height: 660px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border-radius: 30px;
            background: rgba(255, 255, 255, .56);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, .85);
            box-shadow:
                0 25px 75px rgba(35, 49, 67, .13),
                inset 0 1px 0 rgba(255, 255, 255, .9);
            animation: appear .8s ease both;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(25px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* LEFT PANEL */

        .left {
            position: relative;
            overflow: hidden;
            padding: 60px 52px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            background:
                linear-gradient(
                    145deg,
                    rgba(19, 37, 62, .96),
                    rgba(49, 96, 150, 0.91)
                );
            border-right: 1px solid rgba(255, 255, 255, .2);
        }

        .left::before {
            content: "";
            position: absolute;
            width: 430px;
            height: 430px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.13);
            top: -200px;
            right: -180px;
            box-shadow:
                0 0 0 35px rgba(255,255,255,.035),
                0 0 0 75px rgba(255,255,255,.025),
                0 0 0 115px rgba(255,255,255,.015);
        }

        .left::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            bottom: -170px;
            left: -110px;
            background: radial-gradient(
                circle,
                rgba(213,170,72,.19),
                transparent 70%
            );
        }

        .left-content {
            position: relative;
            z-index: 2;
        }

        /* BRAND */

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 65px;
        }

        .brand img {
            width: 62px;
            height: 62px;
            object-fit: contain;
            padding: 6px;
            border-radius: 17px;
            background: rgba(255,255,255,.95);
            box-shadow: 0 8px 25px rgba(0,0,0,.18);
        }

        .brand h2 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .brand h2 span {
            color: var(--gold-light);
        }

        /* LEFT TEXT */

        .left h1 {
            font-size: 43px;
            line-height: 1.22;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .left h1 span {
            color: var(--gold-light);
        }

        .left-description {
            color: #d7dfeb;
            font-size: 14px;
            line-height: 1.9;
            max-width: 430px;
        }

        /* FEATURES */

        .features {
            display: grid;
            gap: 18px;
            margin-top: 35px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 14px;
            color: #f1f3f7;
        }

        .check {
            width: 27px;
            height: 27px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: var(--gold-light);
            background: rgba(213,170,72,.16);
            border: 1px solid rgba(213,170,72,.4);
        }

        .left-footer {
            position: relative;
            z-index: 2;
            margin-top: 55px;
            color: #b5c0cf;
            font-size: 12px;
        }

        /* RIGHT PANEL */

        .right {
            position: relative;
            padding: 65px 58px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(255, 255, 255, .63);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
        }

        .right::before {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            top: -95px;
            right: -75px;
            border-radius: 50%;
            background: rgba(213,170,72,.09);
            filter: blur(5px);
            pointer-events: none;
        }

        .right-content {
            position: relative;
            z-index: 1;
        }

        /* BACK TO HOME BUTTON */

        .back-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: fit-content;
            padding: 11px 16px;
            margin-bottom: 30px;
            border: 1px solid rgba(23, 41, 67, .12);
            border-radius: 11px;
            background: rgba(255,255,255,.75);
            color: var(--navy);
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            transition: .25s ease;
            box-shadow: 0 4px 13px rgba(23,41,67,.05);
        }

        .back-home:hover {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
            transform: translateY(-2px);
            box-shadow: 0 7px 17px rgba(23,41,67,.15);
        }

        .back-home .arrow {
            font-size: 17px;
            line-height: 1;
            transition: transform .25s ease;
        }

        .back-home:hover .arrow {
            transform: translateX(-4px);
        }

        .welcome-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            margin-bottom: 23px;
            font-size: 26px;
            color: #a47b25;
            background: linear-gradient(145deg, #fff9e9, #f5ebd0);
            border: 1px solid rgba(213,170,72,.22);
            box-shadow: 0 7px 20px rgba(150,120,55,.09);
        }

        .right h1 {
            color: var(--navy);
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 34px;
            line-height: 1.6;
        }

        /* ALERTS */

        .alert {
            padding: 13px 15px;
            margin-bottom: 19px;
            border-radius: 11px;
            font-size: 13px;
            color: #a52d2d;
            background: #fff0ef;
            border: 1px solid #f4d2cf;
        }

        .alert.success {
            color: #28643a;
            background: #edf7ef;
            border-color: #cce7d1;
        }

        /* FORM */

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #35445a;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            padding: 16px 75px 16px 17px;
            border: 1px solid #dce1e7;
            border-radius: 12px;
            background: rgba(250,251,252,.85);
            color: var(--navy);
            font-size: 14px;
            outline: none;
            transition: border .25s, box-shadow .25s, background .25s;
        }

        .input-wrapper input::placeholder {
            color: #a0a8b2;
        }

        .input-wrapper input:hover {
            border-color: #c9b77e;
            background: #fff;
        }

        .input-wrapper input:focus {
            border-color: var(--gold);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(213,170,72,.13);
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #8b929e;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            cursor: pointer;
            padding: 6px;
        }

        .toggle-password:hover {
            color: #a47b25;
        }

        .error {
            color: #c62828;
            font-size: 12px;
            margin-top: 7px;
        }

        /* LOGIN BUTTON */

        .login-btn {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 16px;
            margin-top: 10px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #e9c56f, #d4a642);
            color: #1d2d43;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 7px 20px rgba(177,135,45,.19);
            transition: transform .25s, box-shadow .25s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 24px rgba(177,135,45,.26);
        }

        .login-btn:active {
            transform: scale(.99);
        }

        /* SIGNUP AND SECURITY */

        .signup {
            text-align: center;
            margin-top: 27px;
            color: #818b98;
            font-size: 13px;
        }

        .signup a {
            color: #a47b25;
            font-weight: 800;
            text-decoration: none;
        }

        .signup a:hover {
            text-decoration: underline;
        }

        .security {
            text-align: center;
            margin-top: 32px;
            color: #929ba6;
            font-size: 11px;
        }

        /* TABLET */

        @media (min-width: 768px) and (max-width: 1024px) {
            body {
                padding: 25px;
                min-height: 100vh;
            }

            .container {
                width: 95%;
                max-width: 950px;
                min-height: 600px;
                grid-template-columns: 1fr 1fr;
                border-radius: 24px;
            }

            .left {
                padding: 40px 30px;
            }

            .right {
                padding: 40px 30px;
            }

            .brand {
                gap: 12px;
                margin-bottom: 45px;
            }

            .brand img {
                width: 54px;
                height: 54px;
            }

            .brand h2 {
                font-size: 22px;
            }

            .left h1 {
                font-size: 34px;
            }

            .left-description {
                font-size: 13px;
                line-height: 1.8;
            }

            .features {
                gap: 15px;
                margin-top: 28px;
            }

            .feature {
                font-size: 13px;
            }

            .left-footer {
                margin-top: 35px;
            }

            .right h1 {
                font-size: 30px;
            }

            .subtitle {
                font-size: 13px;
                margin-bottom: 28px;
            }

            .welcome-icon {
                width: 52px;
                height: 52px;
                margin-bottom: 19px;
            }

            .form-group {
                margin-bottom: 19px;
            }

            .input-wrapper input {
                padding: 14px 70px 14px 15px;
                font-size: 13px;
            }

            .login-btn {
                padding: 14px;
                font-size: 14px;
            }

            .signup {
                margin-top: 22px;
            }

            .security {
                margin-top: 25px;
            }
        }

        /* SMALL TABLET AND MOBILE */

        @media (max-width: 767px) {
            body {
                padding: 18px;
            }

            .container {
                width: 100%;
                max-width: 600px;
                min-height: auto;
                grid-template-columns: 1fr;
                border-radius: 22px;
            }

            .left {
                padding: 35px 30px;
            }

            .brand {
                margin-bottom: 30px;
            }

            .brand img {
                width: 50px;
                height: 50px;
            }

            .brand h2 {
                font-size: 22px;
            }

            .left h1 {
                font-size: 30px;
            }

            .left-description {
                font-size: 13px;
            }

            .features {
                grid-template-columns: 1fr 1fr;
                gap: 13px;
            }

            .feature {
                font-size: 12px;
            }

            .left-footer {
                margin-top: 30px;
            }

            .right {
                padding: 38px 30px;
            }

            .right h1 {
                font-size: 29px;
            }

            .subtitle {
                margin-bottom: 27px;
            }

            .back-home {
                margin-bottom: 25px;
            }
        }

        /* SMALL MOBILE */

        @media (max-width: 500px) {
            body {
                padding: 14px;
            }

            .container {
                border-radius: 20px;
            }

            .left {
                padding: 28px 23px;
            }

            .brand {
                margin-bottom: 28px;
            }

            .brand img {
                width: 48px;
                height: 48px;
            }

            .brand h2 {
                font-size: 21px;
            }

            .left h1 {
                font-size: 27px;
            }

            .left-description {
                font-size: 13px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .right {
                padding: 32px 23px;
            }

            .right h1 {
                font-size: 26px;
            }

            .input-wrapper input {
                padding: 14px 70px 14px 14px;
            }

            .login-btn {
                padding: 14px;
            }

            .signup {
                font-size: 12px;
            }
        }

        /* SHORT TABLET SCREENS */

        @media (min-width: 768px) and (max-width: 1024px)
            and (max-height: 700px) {
            body {
                align-items: flex-start;
            }

            .container {
                min-height: 560px;
            }

            .brand {
                margin-bottom: 28px;
            }

            .left-footer {
                margin-top: 25px;
            }

            .right {
                padding-top: 30px;
                padding-bottom: 30px;
            }

            .security {
                margin-top: 18px;
            }
        }

        /* ACCESSIBILITY */

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="ambient one"></div>
    <div class="ambient two"></div>
    <div class="ambient three"></div>

    <main class="container">

        <!-- LEFT PANEL -->
        <section class="left">

            <div class="left-content">

                <div class="brand">
                    <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo">
                    <h2>Track<span>&</span>Tally</h2>
                </div>

                <h1>
                    Manage your store.<br>
                    <span>Track your success.</span>
                </h1>

                <p class="left-description">
                    Keep your store organized with Track&Tally.
                    Manage your products, monitor sales, and keep
                    track of customer debts in one convenient place.
                </p>

                <div class="features">

                    <div class="feature">
                        <div class="check">✓</div>
                        Manage your inventory
                    </div>

                    <div class="feature">
                        <div class="check">✓</div>
                        Track daily sales
                    </div>

                    <div class="feature">
                        <div class="check">✓</div>
                        Monitor customer debts
                    </div>

                    <div class="feature">
                        <div class="check">✓</div>
                        View business reports
                    </div>

                </div>

            </div>

            <div class="left-footer">
                © {{ date('Y') }} Track&Tally. All rights reserved.
            </div>

        </section>

        <!-- RIGHT PANEL -->
        <section class="right">

            <div class="right-content">

                <!-- BACK TO HOME -->
                <a href="{{ url('/') }}" class="back-home">
                    <span class="arrow">←</span>
                    Back to Home
                </a>

                <div class="welcome-icon">✦</div>

                <h1>Welcome Back!</h1>

                <p class="subtitle">
                    Sign in to access your store account.
                </p>

                <!-- LOGIN ERROR -->
                @if ($errors->has('login'))
                    <div class="alert">
                        {{ $errors->first('login') }}
                    </div>
                @endif

                <!-- SUCCESS MESSAGE -->
                @if (session('success'))
                    <div class="alert success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- LOGIN FORM -->
                <form method="POST" action="{{ url('/login') }}">
                    @csrf

                    <!-- PHONE NUMBER -->
                    <div class="form-group">

                        <label for="phone_number">Phone Number</label>

                        <div class="input-wrapper">
                            <input
                                type="tel"
                                id="phone_number"
                                name="phone_number"
                                placeholder="Enter your phone number"
                                value="{{ old('phone_number', session('last_phone')) }}"
                                autocomplete="tel"
                                required
                            >
                        </div>

                        @error('phone_number')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group">

                        <label for="password">Password</label>

                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Show password"
                            >
                                SHOW
                            </button>
                        </div>

                        @error('password')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>

                    <!-- SIGN IN BUTTON -->
                    <button type="submit" class="login-btn">
                        Sign In →
                    </button>

                </form>

                <!-- SIGNUP LINK -->
                <div class="signup">
                    Don't have an account?
                    <a href="{{ url('/signup') }}">Create Account</a>
                </div>

                <!-- SECURITY MESSAGE -->
                <div class="security">
                    🔒 Your store account is protected.
                </div>

            </div>

        </section>

    </main>

    <!-- JAVASCRIPT -->
    <script>
        // SHOW / HIDE PASSWORD

        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            this.textContent = isHidden ? 'HIDE' : 'SHOW';

            this.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );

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
</body>
</html>
