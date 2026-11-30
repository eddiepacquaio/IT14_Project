
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track&Tally | Welcome</title>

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

        :root {
            --navy: #172943;
            --navy-light: #294363;
            --gold: #d5aa48;
            --gold-light: #f1d58d;
            --cream: #f8f6f0;
            --muted: #7c8795;
        }

        body {
            min-height: 100vh;
            padding: 35px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            position: relative;

            background:
                radial-gradient(circle at 10% 15%, rgba(213,170,72,.19), transparent 30%),
                radial-gradient(circle at 90% 85%, rgba(41,67,99,.16), transparent 35%),
                linear-gradient(135deg, #f8f6f0, #e9edf2, #f5f0e5);
        }

        /* BACKGROUND DECORATIONS */

        .circle {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            animation: float 7s ease-in-out infinite;
        }

        .circle.one {
            width: 250px;
            height: 250px;
            border: 1px solid rgba(213,170,72,.35);
            top: -90px;
            left: -70px;
            box-shadow: 0 0 0 35px rgba(213,170,72,.04),
                        0 0 0 70px rgba(213,170,72,.03);
        }

        .circle.two {
            width: 320px;
            height: 320px;
            background: rgba(41,67,99,.045);
            bottom: -150px;
            right: -100px;
            animation-delay: 2s;
        }

        .circle.three {
            width: 85px;
            height: 85px;
            background: rgba(255,255,255,.7);
            top: 25%;
            right: 10%;
            filter: blur(5px);
            animation-delay: 1s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-18px); }
        }

        /* MAIN CONTAINER */

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1100px;
            padding: 48px 55px 30px;
            overflow: hidden;
            border-radius: 30px;

            background: rgba(255,255,255,.72);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);

            border: 1px solid rgba(255,255,255,.95);

            box-shadow:
                0 30px 80px rgba(35,49,67,.12),
                inset 0 1px 0 rgba(255,255,255,.9);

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

        /* BRAND */

        .brand {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            margin-bottom: 35px;
        }

        .brand img {
            width: 62px;
            height: 62px;
            object-fit: contain;
            padding: 6px;
            border-radius: 17px;
            background: white;
            box-shadow: 0 8px 25px rgba(0,0,0,.09);
        }

        .brand h2 {
            color: var(--navy);
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -.8px;
        }

        .brand h2 span {
            color: var(--gold);
        }

        /* HERO SECTION */

        .heading {
            text-align: center;
            margin-bottom: 38px;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 17px;
            margin-bottom: 20px;
            border-radius: 30px;

            color: #9a762b;
            background: #fff8e8;
            border: 1px solid #f0dfb6;

            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .welcome-badge span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--gold);
            box-shadow: 0 0 0 4px rgba(213,170,72,.14);
        }

        .heading h1 {
            color: var(--navy);
            font-size: clamp(30px, 4vw, 43px);
            font-weight: 900;
            letter-spacing: -1.5px;
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .heading h1 span {
            color: #bd9136;
        }

        .heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        /* FEATURE HIGHLIGHTS */

        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 42px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 30px;
            background: rgba(255,255,255,.8);
            border: 1px solid #e8ebef;
            color: #536175;
            font-size: 11px;
            font-weight: 700;
        }

        .feature span {
            color: #bd9136;
            font-size: 15px;
        }

        /* SECTION TITLE */

        .section-title {
            text-align: center;
            margin-bottom: 24px;
        }

        .section-title h3 {
            font-size: 19px;
            color: var(--navy);
            font-weight: 800;
            margin-bottom: 7px;
        }

        .section-title p {
            color: #929ba6;
            font-size: 12px;
        }

        /* ACCOUNT CARDS */

        .account-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            max-width: 850px;
            margin: auto;
        }

        .account-card {
            position: relative;
            padding: 35px 30px 30px;
            text-align: center;
            overflow: hidden;

            background: rgba(255,255,255,.92);
            border: 1px solid #e6e9ed;
            border-radius: 23px;

            box-shadow: 0 12px 30px rgba(35,49,67,.055);
            transition: transform .35s, box-shadow .35s, border-color .35s;
        }

        .account-card::before {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            top: -105px;
            right: -75px;
            background: rgba(213,170,72,.09);
            transition: .4s;
        }

        .debtor::before {
            background: rgba(41,67,99,.08);
        }

        .account-card:hover {
            transform: translateY(-9px);
            border-color: rgba(213,170,72,.7);
            box-shadow: 0 22px 45px rgba(35,49,67,.12);
        }

        .account-card:hover::before {
            transform: scale(1.5);
        }

        .card-content {
            position: relative;
            z-index: 1;
        }

        .card-label {
            display: inline-block;
            padding: 7px 13px;
            margin-bottom: 23px;
            border-radius: 30px;
            color: #987329;
            background: #fff7e4;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .debtor .card-label {
            color: #355577;
            background: #edf3f9;
        }

        .account-icon {
            width: 90px;
            height: 90px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 23px;
            border-radius: 27px;
            background: linear-gradient(145deg, #fff8e7, #f2e4c1);
            box-shadow: 0 9px 22px rgba(177,135,45,.10);
            transition: transform .35s;
        }

        .debtor .account-icon {
            background: linear-gradient(145deg, #edf3fa, #dce6f1);
            box-shadow: 0 9px 22px rgba(41,67,99,.10);
        }

        .account-card:hover .account-icon {
            transform: rotate(-5deg) scale(1.07);
        }

        .account-icon svg {
            width: 43px;
            height: 43px;
            fill: none;
            stroke: #a47b25;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .debtor .account-icon svg {
            stroke: #294363;
        }

        .account-card h2 {
            color: var(--navy);
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .account-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
            max-width: 300px;
            min-height: 68px;
            margin: 0 auto 25px;
        }

        /* CARD FEATURES */

        .card-features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 25px;
        }

        .card-features span {
            padding: 7px 10px;
            color: #68778a;
            background: #f5f6f8;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 600;
        }

        /* BUTTONS */

        .account-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            width: 100%;
            padding: 16px 18px;
            border-radius: 12px;
            text-decoration: none;

            color: #26364d;
            background: linear-gradient(135deg, #f0d58d, #d4a642);

            font-size: 12px;
            font-weight: 900;
            letter-spacing: .4px;

            box-shadow: 0 7px 18px rgba(177,135,45,.17);
            transition: .3s;
        }

        .account-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(177,135,45,.25);
        }

        .account-btn span {
            font-size: 18px;
            transition: transform .3s;
        }

        .account-btn:hover span {
            transform: translateX(5px);
        }

        .debtor .account-btn {
            color: white;
            background: linear-gradient(135deg, #355779, #172943);
            box-shadow: 0 7px 18px rgba(23,41,67,.17);
        }

        .debtor .account-btn:hover {
            box-shadow: 0 12px 25px rgba(23,41,67,.24);
        }

        /* BOTTOM INFO */

        .bottom-info {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            margin-top: 37px;
            color: #8b96a3;
            font-size: 11px;
        }

        .bottom-info span {
            color: #b38a32;
            font-size: 15px;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #a0a8b2;
            font-size: 10px;
            margin-top: 23px;
            padding-top: 20px;
            border-top: 1px solid rgba(220,225,231,.7);
        }

        /* RESPONSIVE */

        @media(max-width: 700px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 35px 22px 25px;
                border-radius: 23px;
            }

            .account-cards {
                grid-template-columns: 1fr;
                max-width: 420px;
            }

            .heading h1 {
                font-size: 30px;
            }

            .features {
                gap: 8px;
                margin-bottom: 32px;
            }

            .feature {
                font-size: 10px;
                padding: 9px 11px;
            }

            .account-card {
                padding: 30px 23px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <!-- BACKGROUND -->
    <div class="circle one"></div>
    <div class="circle two"></div>
    <div class="circle three"></div>

    <main class="container">

        <!-- BRAND -->
        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo">
            <h2>Track<span>&</span>Tally</h2>
        </div>

        <!-- HERO -->
        <section class="heading">

            <div class="welcome-badge">
                <span></span>
                SMART BUSINESS MANAGEMENT
            </div>

            <h1>
                Welcome to <span>Track&Tally!</span>
            </h1>

            <p>
                Your business and payment tracking made easier.<br>
                Select your account type to get started.
            </p>

        </section>

        <!-- FEATURES -->
        <div class="features">

            <div class="feature">
                <span>✓</span> Inventory Management
            </div>

            <div class="feature">
                <span>✓</span> Sales Tracking
            </div>

            <div class="feature">
                <span>✓</span> Debt Monitoring
            </div>

            <div class="feature">
                <span>✓</span> Payment Records
            </div>

        </div>

        <!-- ACCOUNT SELECTION -->
        <div class="section-title">
            <h3>Choose Your Account</h3>
            <p>How would you like to access Track&Tally?</p>
        </div>

        <div class="account-cards">

            <!-- STORE OWNER -->
            <div class="account-card owner">

                <div class="card-content">

                    <div class="card-label">
                        BUSINESS MANAGEMENT
                    </div>

                    <div class="account-icon">

                        <svg viewBox="0 0 24 24">
                            <path d="M3 10h18"/>
                            <path d="M5 10v10h14V10"/>
                            <path d="M3 10l2-7h14l2 7"/>
                            <path d="M9 20v-6h6v6"/>
                            <path d="M3 10a2 2 0 0 0 4 0"/>
                            <path d="M7 10a2 2 0 0 0 4 0"/>
                            <path d="M11 10a2 2 0 0 0 4 0"/>
                            <path d="M15 10a2 2 0 0 0 4 0"/>
                        </svg>

                    </div>

                    <h2>Store Owner</h2>

                    <p>
                        Manage your store, products, inventory,
                        daily sales, customer debts, and business reports.
                    </p>

                    <div class="card-features">
                        <span>Inventory</span>
                        <span>Sales</span>
                        <span>Reports</span>
                    </div>

                    <a href="{{ route('login') }}" class="account-btn">
                        Continue as Store Owner
                        <span>→</span>
                    </a>

                </div>

            </div>

            <!-- DEBTOR -->
            <div class="account-card debtor">

                <div class="card-content">

                    <div class="card-label">
                        CUSTOMER ACCOUNT
                    </div>

                    <div class="account-icon">

                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                            <path d="M17 11l2 2 4-4"/>
                        </svg>

                    </div>

                    <h2>Debtor Account</h2>

                    <p>
                        View your outstanding balance,
                        check your credit transactions,
                        and monitor your payment records.
                    </p>

                    <div class="card-features">
                        <span>Balance</span>
                        <span>Transactions</span>
                        <span>Payments</span>
                    </div>

                    <a href="{{ route('debtor.login') }}" class="account-btn">
                        Continue as Debtor
                        <span>→</span>
                    </a>

                </div>

            </div>

        </div>

        <!-- SECURITY INFO -->
        <div class="bottom-info">
            <span>🔒</span>
            Secure account access for Store Owners and Debtors
        </div>

        <!-- FOOTER -->
        <footer class="footer">
            © {{ date('Y') }} Track&Tally. All rights reserved.
        </footer>

    </main>

</body>
</html>
