
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#172943">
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
            padding: 45px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            position: relative;
            background:
                radial-gradient(circle at 10% 15%, rgba(213,170,72,.20), transparent 30%),
                radial-gradient(circle at 90% 85%, rgba(41,67,99,.18), transparent 35%),
                linear-gradient(135deg, #f8f6f0, #e9edf2, #f5f0e5);
        }

        /* BACKGROUND DECORATIONS */

        .background-glow {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(2px);
        }

        .glow-one {
            width: 350px;
            height: 350px;
            top: -130px;
            left: -120px;
            background: rgba(213,170,72,.12);
            animation: float 8s ease-in-out infinite;
        }

        .glow-two {
            width: 420px;
            height: 420px;
            bottom: -180px;
            right: -140px;
            background: rgba(41,67,99,.09);
            animation: float 10s ease-in-out infinite reverse;
        }

        .circle {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .circle.one {
            width: 230px;
            height: 230px;
            border: 1px solid rgba(213,170,72,.35);
            top: -90px;
            left: -70px;
            box-shadow: 0 0 0 35px rgba(213,170,72,.04),
                        0 0 0 70px rgba(213,170,72,.025);
        }

        .circle.two {
            width: 300px;
            height: 300px;
            border: 1px solid rgba(41,67,99,.15);
            bottom: -130px;
            right: -100px;
        }

        .circle.three {
            width: 75px;
            height: 75px;
            background: rgba(255,255,255,.65);
            top: 22%;
            right: 9%;
            filter: blur(5px);
            animation: float 6s ease-in-out infinite;
        }

        .circle.four {
            width: 15px;
            height: 15px;
            background: var(--gold);
            top: 70%;
            left: 8%;
            box-shadow: 0 0 25px rgba(213,170,72,.6);
            animation: float 5s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* MAIN CONTAINER */

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1120px;
            padding: 42px 55px 28px;
            overflow: hidden;
            border-radius: 32px;

            background: rgba(255,255,255,.75);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);

            border: 1px solid rgba(255,255,255,.95);

            box-shadow:
                0 35px 90px rgba(35,49,67,.13),
                0 8px 25px rgba(35,49,67,.04),
                inset 0 1px 0 rgba(255,255,255,.95);

            animation: appear .8s ease both;
        }

        .container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 10%;
            width: 80%;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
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
            margin-bottom: 32px;
        }

        .brand img {
            width: 65px;
            height: 65px;
            object-fit: contain;
            padding: 7px;
            border-radius: 19px;
            background: white;
            border: 1px solid #f0eadc;
            box-shadow: 0 9px 25px rgba(0,0,0,.09);
            transition: .4s;
        }

        .brand img:hover {
            transform: rotate(-8deg) scale(1.08);
        }

        .brand h2 {
            color: var(--navy);
            font-size: 29px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .brand h2 span {
            color: var(--gold);
        }

        .brand small {
            display: block;
            color: #9aa2ad;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2.5px;
            margin-top: 4px;
        }

        /* HERO SECTION */

        .heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 18px;
            margin-bottom: 20px;
            border-radius: 30px;
            color: #9a762b;
            background: linear-gradient(135deg, #fff9eb, #fff2d5);
            border: 1px solid #f0dfb6;
            box-shadow: 0 5px 15px rgba(213,170,72,.08);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
        }

        .welcome-badge span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gold);
            box-shadow: 0 0 0 4px rgba(213,170,72,.15);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            50% { box-shadow: 0 0 0 7px rgba(213,170,72,.04); }
        }

        .heading h1 {
            color: var(--navy);
            font-size: clamp(32px, 4vw, 47px);
            font-weight: 900;
            letter-spacing: -2px;
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .heading h1 span {
            background: linear-gradient(100deg, #b98c31, #e0bb65, #a87a24);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        /* FEATURES */

        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 11px;
            margin-bottom: 37px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 11px 15px;
            border-radius: 30px;
            background: rgba(255,255,255,.85);
            border: 1px solid #e8ebef;
            color: #536175;
            font-size: 10px;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(35,49,67,.035);
            transition: .3s;
        }

        .feature:hover {
            transform: translateY(-4px);
            border-color: var(--gold);
            box-shadow: 0 9px 20px rgba(213,170,72,.12);
        }

        .feature span {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 21px;
            height: 21px;
            border-radius: 50%;
            color: #a47b25;
            background: #fff4d9;
            font-size: 12px;
        }

        /* SECTION TITLE */

        .section-title {
            text-align: center;
            margin-bottom: 24px;
        }

        .section-title h3 {
            font-size: 20px;
            color: var(--navy);
            font-weight: 900;
            margin-bottom: 7px;
        }

        .section-title p {
            color: #929ba6;
            font-size: 11px;
        }

        .section-line {
            width: 45px;
            height: 3px;
            border-radius: 5px;
            background: linear-gradient(90deg, var(--gold), #f1d58d);
            margin: 12px auto 0;
        }

        /* ACCOUNT CARDS */

        .account-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            max-width: 870px;
            margin: auto;
        }

        .account-card {
            position: relative;
            padding: 34px 30px 29px;
            text-align: center;
            overflow: hidden;
            background: rgba(255,255,255,.94);
            border: 1px solid #e6e9ed;
            border-radius: 24px;
            box-shadow: 0 12px 30px rgba(35,49,67,.055);
            transition: transform .4s, box-shadow .4s, border-color .4s;
        }

        .account-card::before {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            top: -115px;
            right: -80px;
            background: rgba(213,170,72,.10);
            transition: .5s;
        }

        .account-card::after {
            content: "";
            position: absolute;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            bottom: -90px;
            left: -60px;
            background: rgba(213,170,72,.055);
            transition: .5s;
        }

        .debtor::before {
            background: rgba(41,67,99,.09);
        }

        .debtor::after {
            background: rgba(41,67,99,.05);
        }

        .account-card:hover {
            transform: translateY(-10px);
            border-color: rgba(213,170,72,.7);
            box-shadow: 0 25px 50px rgba(35,49,67,.13);
        }

        .account-card:hover::before {
            transform: scale(1.5);
        }

        .account-card:hover::after {
            transform: scale(1.4);
        }

        .card-content {
            position: relative;
            z-index: 1;
        }

        .card-label {
            display: inline-block;
            padding: 8px 14px;
            margin-bottom: 22px;
            border-radius: 30px;
            color: #987329;
            background: #fff7e4;
            border: 1px solid #f3e8cc;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 1.2px;
        }

        .debtor .card-label {
            color: #355577;
            background: #edf3f9;
            border-color: #dce7f2;
        }

        .account-icon {
            width: 92px;
            height: 92px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 22px;
            border-radius: 29px;
            background: linear-gradient(145deg, #fff8e7, #f2e4c1);
            border: 1px solid rgba(213,170,72,.18);
            box-shadow: 0 12px 25px rgba(177,135,45,.12);
            transition: transform .4s;
        }

        .debtor .account-icon {
            background: linear-gradient(145deg, #edf3fa, #dce6f1);
            border-color: rgba(41,67,99,.12);
            box-shadow: 0 12px 25px rgba(41,67,99,.11);
        }

        .account-card:hover .account-icon {
            transform: rotate(-6deg) scale(1.09);
        }

        .account-icon svg {
            width: 45px;
            height: 45px;
            fill: none;
            stroke: #a47b25;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .debtor .account-icon svg {
            stroke: #0b3a74;
        }

        .account-card h2 {
            color: var(--navy);
            font-size: 23px;
            font-weight: 900;
            margin-bottom: 12px;
        }

        .account-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
            max-width: 300px;
            min-height: 65px;
            margin: 0 auto 22px;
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
            padding: 8px 11px;
            color: #68778a;
            background: #f5f6f8;
            border: 1px solid #edf0f3;
            border-radius: 8px;
            font-size: 9px;
            font-weight: 700;
            transition: .3s;
        }

        .account-card:hover .card-features span {
            border-color: #ead8aa;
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
<<<<<<< HEAD
            background: linear-gradient(135deg, #ffd700, #d4a017);
=======
            background: linear-gradient(135deg, #f1b341d7, #b1975c);
 track
>>>>>>> 5eec1a22fc9a4c83c02349e030c946eb56c778c3
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .4px;
            box-shadow: 0 8px 20px rgba(255, 183, 0, 0.3);
            transition: .3s;
        }

        .account-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(177,135,45,.28);
        }

        .account-btn span {
            font-size: 19px;
            transition: transform .3s;
        }

        .account-btn:hover span {
            transform: translateX(6px);
        }

        .debtor .account-btn {
            color: white;
<<<<<<< HEAD
            background: linear-gradient(135deg, #153acd, #123566);
            box-shadow: 0 8px 20px rgba(23,41,67,.18);
=======
            background: linear-gradient(135deg, #115026, #172943);
            box-shadow: 0 8px 20px rgba(54, 74, 102, 0.18);
>>>>>>> 5eec1a22fc9a4c83c02349e030c946eb56c778c3
        }

        .debtor .account-btn:hover {
            box-shadow: 0 14px 28px rgba(23,41,67,.28);
        }

        /* BOTTOM INFO */

        .bottom-info {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            margin-top: 35px;
            color: #7e8998;
            font-size: 10px;
            font-weight: 600;
        }

        .bottom-info span {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            color: #987329;
            background: #fff4d9;
            font-size: 12px;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #a0a8b2;
            font-size: 9px;
            margin-top: 22px;
            padding-top: 19px;
            border-top: 1px solid rgba(220,225,231,.7);
        }

        .footer strong {
            color: #8d702f;
        }

        /* RESPONSIVE */

        @media(max-width: 700px) {
            body {
                padding: 18px 13px;
            }

            .container {
                padding: 32px 20px 23px;
                border-radius: 24px;
            }

            .account-cards {
                grid-template-columns: 1fr;
                max-width: 430px;
            }

            .heading h1 {
                font-size: 31px;
                letter-spacing: -1px;
            }

            .heading p {
                font-size: 12px;
            }

            .features {
                gap: 8px;
                margin-bottom: 32px;
            }

            .feature {
                font-size: 9px;
                padding: 9px 11px;
            }

            .account-card {
                padding: 30px 22px;
            }

            .brand img {
                width: 57px;
                height: 57px;
            }

            .brand h2 {
                font-size: 25px;
            }
        }

        @media(max-width: 380px) {
            .heading h1 {
                font-size: 27px;
            }

            .feature {
                font-size: 8px;
            }

            .account-card h2 {
                font-size: 21px;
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

    <!-- BACKGROUND DECORATIONS -->
    <div class="background-glow glow-one"></div>
    <div class="background-glow glow-two"></div>
    <div class="circle one"></div>
    <div class="circle two"></div>
    <div class="circle three"></div>
    <div class="circle four"></div>

    <main class="container">

        <!-- BRAND -->
        <div class="brand">
            <img src="{{ asset('icon.png') }}" alt="Track&Tally Logo">

            <div>
                <h2>Track<span>&</span>Tally</h2>
                <small>SMART BUSINESS TRACKING</small>
            </div>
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
                Simple, organized, and reliable business management in one place.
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
            <p>Select the account type that matches your role.</p>
            <div class="section-line"></div>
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
                        <span>Customer Debts</span>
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
                        <span>History</span>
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
            © {{ date('Y') }} <strong>Track&Tally.</strong> All rights reserved.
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
