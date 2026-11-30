
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Debtor Login | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            min-height: 100svh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 18px;
            overflow-x: hidden;
            position: relative;
            background: linear-gradient(135deg, #eef1f6, #dce5ef, #f7f3e9);
            background-size: 200% 200%;
            animation: backgroundMove 12s ease infinite;
        }

        @keyframes backgroundMove {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        /* BACKGROUND DECORATIONS */
        .circle {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(2px);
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

        /* LOGIN CONTAINER */
        .container {
            width: 100%;
            max-width: 465px;
            padding: 42px;
            position: relative;
            z-index: 1;
            border-radius: 28px;
            background: rgba(255,255,255,.88);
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

        /* BRAND */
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
        }

        .brand h2 {
            color: #172943;
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .brand span {
            color: #d5aa48;
        }

        .divider {
            width: 55px;
            height: 4px;
            border-radius: 10px;
            background: linear-gradient(90deg, #d5aa48, #f0d48b);
            margin: 0 auto 25px;
        }

        /* USER ICON */
        .icon {
            width: 82px;
            height: 82px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            border-radius: 26px;
            background: linear-gradient(135deg, #eaf0f7, #f7f1df);
            border: 1px solid #e5eaf0;
            box-shadow: 0 8px 20px rgba(23,41,67,.07);
            font-size: 37px;
        }

        /* HEADINGS */
        h1 {
            text-align: center;
            color: #172943;
            font-size: 29px;
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #8490a0;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 32px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            color: #35445a;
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
            width: 100%;
            padding: 16px 45px;
            border: 1px solid #e0e5eb;
            border-radius: 13px;
            outline: none;
            font-size: 13px;
            color: #172943;
            background: #f9fafc;
            transition: .3s;
        }

        input:focus {
            border-color: #d5aa48;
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
        }

        /* LOGIN BUTTON */
        .login-btn {
            width: 100%;
            padding: 17px;
            margin-top: 12px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(135deg, #355779, #172943);
            color: white;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 10px 22px rgba(23,41,67,.2);
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 27px rgba(23,41,67,.27);
        }

        .login-btn:active {
            transform: scale(.98);
        }

        /* BACK LINK */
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
            color: #172943;
        }

        /* ALERTS */
        .alert {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 11px;
            background: #fff0ef;
            border: 1px solid #ffd5d2;
            color: #a52d2d;
            font-size: 12px;
            line-height: 1.6;
        }

        .success-alert {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 11px;
            background: #eaf8ef;
            border: 1px solid #c5e9d0;
            color: #24733d;
            font-size: 12px;
        }

        .error {
            color: #c62828;
            font-size: 11px;
            margin-top: 7px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 18px;
            border-top: 1px solid #edf0f3;
            color: #a1aab5;
            font-size: 10px;
        }

        /* TABLET */
        @media screen and (max-width: 768px) {
            body {
                padding: 20px;
            }

            .container {
                max-width: 430px;
                padding: 35px 28px;
            }
        }

        /* MOBILE PHONE */
        @media screen and (max-width: 480px) {
            body {
                min-height: 100svh;
                padding: 15px;
                align-items: center;
            }

            .container {
                width: 100%;
                max-width: 390px;
                padding: 28px 22px;
                border-radius: 22px;
            }

            .brand {
                margin-bottom: 22px;
                gap: 8px;
            }

            .brand img {
                width: 43px;
                height: 43px;
            }

            .brand h2 {
                font-size: 22px;
            }

            .divider {
                margin-bottom: 20px;
            }

            .icon {
                width: 68px;
                height: 68px;
                font-size: 30px;
                border-radius: 20px;
                margin-bottom: 17px;
            }

            h1 {
                font-size: 24px;
            }

            .subtitle {
                font-size: 12px;
                margin-bottom: 25px;
            }

            .form-group {
                margin-bottom: 17px;
            }

            label {
                font-size: 11px;
            }

            input {
                width: 100%;
                padding: 14px 42px;
                font-size: 13px;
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
                padding: 15px;
                font-size: 13px;
            }

            .back {
                margin-top: 22px;
                font-size: 12px;
            }

            .footer {
                margin-top: 20px;
                font-size: 9px;
            }

            .circle-one {
                width: 200px;
                height: 200px;
            }

            .circle-two {
                width: 230px;
                height: 230px;
            }
        }

        /* SMALL MOBILE PHONE */
        @media screen and (max-width: 360px) {
            .container {
                padding: 24px 17px;
            }

            .brand h2 {
                font-size: 20px;
            }

            h1 {
                font-size: 22px;
            }

            .subtitle {
                font-size: 11px;
            }

            input {
                padding: 13px 38px;
                font-size: 12px;
            }

            .login-btn {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="circle circle-one"></div>
    <div class="circle circle-two"></div>

    <main class="container">

        <!-- BRAND -->
        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo">
            <h2>Track<span>&</span>Tally</h2>
        </div>

        <div class="divider"></div>

        <!-- USER ICON -->
        <div class="icon">👤</div>

        <!-- TITLE -->
        <h1>Welcome Back!</h1>

        <p class="subtitle">
            Sign in to your debtor account and easily
            monitor your outstanding balance and payment records.
        </p>

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="success-alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if ($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- LOGIN FORM -->
        <form method="POST" action="{{ route('debtor.login.submit') }}">
            @csrf

            <!-- PHONE NUMBER -->
            <div class="form-group">

                <label for="phone_number">PHONE NUMBER</label>

                <div class="input-wrapper">

                    <span class="input-icon">☎</span>

                    <input
                        type="tel"
                        id="phone_number"
                        name="phone_number"
                        placeholder="Enter your phone number"
                        value="{{ old('phone_number') }}"
                        autocomplete="tel"
                        inputmode="tel"
                        required
                    >

                </div>

                @error('phone_number')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- PASSWORD -->
            <div class="form-group">

                <label for="password">PASSWORD / PIN</label>

                <div class="input-wrapper">

                    <span class="input-icon">🔒</span>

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
                    >
                        SHOW
                    </button>

                </div>

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- LOGIN BUTTON -->
            <button type="submit" class="login-btn">
                Sign In <span>→</span>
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
            } else {
                password.type = 'password';
                toggleText.textContent = 'SHOW';
            }
        }
    </script>

</body>
</html>
