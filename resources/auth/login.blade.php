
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
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f5f2e8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0,0,0,.12);
        }

        .left {
            background: #101d35;
            color: white;
            padding: 65px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 65px;
        }

        .brand img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            background: white;
            border-radius: 12px;
            padding: 5px;
        }

        .brand h2 {
            font-size: 25px;
        }

        .left h1 {
            font-size: 43px;
            line-height: 1.2;
            margin-bottom: 22px;
        }

        .left h1 span {
            color: #e0b43c;
        }

        .left p {
            color: #d1d7e2;
            line-height: 1.8;
            font-size: 16px;
            max-width: 420px;
        }

        .features {
            margin-top: 40px;
            line-height: 2.5;
            color: #f5f2e8;
        }

        .right {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h1 {
            color: #101d35;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #27344a;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 15px;
            border: 1px solid #d8dce3;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #d9a928;
            box-shadow: 0 0 0 3px rgba(217,169,40,.12);
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 9px;
            background: #d9a928;
            color: #101d35;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .login-btn:hover {
            background: #c39519;
        }

        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 7px;
        }

        .alert {
            padding: 12px;
            background: #ffeded;
            color: #b42318;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .signup {
            text-align: center;
            margin-top: 28px;
            color: #777;
        }

        .signup a {
            color: #b18718;
            font-weight: bold;
            text-decoration: none;
        }

        @media(max-width: 800px) {
            .container {
                grid-template-columns: 1fr;
            }

            .left {
                padding: 35px;
            }

            .brand {
                margin-bottom: 35px;
            }

            .left h1 {
                font-size: 32px;
            }

            .right {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="left">
        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo">
            <h2>Track&Tally</h2>
        </div>

        <h1>Manage your store.<br><span>Track your success.</span></h1>

        <p>
            Keep your store organized with Track&Tally.
            Manage your products, monitor sales, and keep
            track of customer debts in one place.
        </p>

        <div class="features">
            <div>✓ Manage your inventory</div>
            <div>✓ Track daily sales</div>
            <div>✓ Monitor customer debts</div>
            <div>✓ View business reports</div>
        </div>
    </div>

    <div class="right">

        <h1>Welcome Back!</h1>
        <p class="subtitle">Sign in to access your store account.</p>

        @if ($errors->has('login'))
            <div class="alert">
                {{ $errors->first('login') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert" style="background:#e8f5e9;color:#256029;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="form-group">
                <label for="phone_number">Phone Number</label>

                <input
                    type="tel"
                    id="phone_number"
                    name="phone_number"
                    placeholder="Enter your phone number"
                    value="{{ old('phone_number', session('last_phone')) }}"
                    required
                >

                @error('phone_number')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="pin_code">4-Digit PIN</label>

                <input
                    type="password"
                    id="pin_code"
                    name="pin_code"
                    placeholder="Enter your 4-digit PIN"
                    maxlength="4"
                    inputmode="numeric"
                    pattern="[0-9]{4}"
                    required
                >

                @error('pin_code')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="login-btn">
                Sign In
            </button>
        </form>

        <div class="signup">
            Don't have an account?
            <a href="{{ url('/signup') }}">Create Account</a>
        </div>

    </div>

</div>

</body>
</html>
