<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventory Tools') | Track&amp;Tally</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --bulk-navy: #172b4d;
            --bulk-gold: #d9a928;
            --bulk-cream: #f5f3ed;
            --bulk-ink: #27364b;
            --bulk-muted: #6c7889;
            --bulk-border: #e4e8ed;
            --bulk-white: #fff;
            --bulk-red: #b42318;
            --bulk-green: #167347;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            background: var(--bulk-cream);
            color: var(--bulk-ink);
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            margin: 0;
            min-height: 100vh;
        }

        a {
            color: inherit;
        }

        .bulk-page {
            margin: 0 auto;
            max-width: 1120px;
            padding: 28px 24px 48px;
            width: 100%;
        }

        .bulk-heading {
            align-items: flex-start;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .bulk-heading h1 {
            color: var(--bulk-navy);
            font-size: clamp(24px, 3vw, 32px);
            line-height: 1.2;
            margin: 0;
        }

        .bulk-heading p {
            color: var(--bulk-muted);
            font-size: 15px;
            line-height: 1.55;
            margin: 8px 0 0;
            max-width: 720px;
        }

        .bulk-back-link {
            align-items: center;
            color: var(--bulk-navy);
            display: inline-flex;
            font-size: 14px;
            font-weight: 700;
            gap: 8px;
            min-height: 44px;
            text-decoration: none;
        }

        .bulk-card {
            background: var(--bulk-white);
            border: 1px solid var(--bulk-border);
            border-radius: 16px;
            box-shadow: 0 8px 28px rgb(23 43 77 / 6%);
            min-width: 0;
            padding: clamp(16px, 2.8vw, 26px);
        }

        .bulk-card + .bulk-card {
            margin-top: 16px;
        }

        .bulk-card h2 {
            color: var(--bulk-navy);
            font-size: 18px;
            margin: 0 0 8px;
        }

        .bulk-card > p,
        .bulk-help {
            color: var(--bulk-muted);
            font-size: 14px;
            line-height: 1.55;
        }

        .bulk-alert {
            border: 1px solid;
            border-radius: 11px;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 16px;
            padding: 13px 15px;
        }

        .bulk-alert--success {
            background: #eaf6ef;
            border-color: #b6dfc6;
            color: #155e37;
        }

        .bulk-alert--error {
            background: #fdf0ef;
            border-color: #f1c5c1;
            color: #8c241d;
        }

        .bulk-alert ul {
            margin: 0;
            padding-left: 20px;
        }

        .bulk-button,
        .bulk-button-secondary,
        .bulk-button-danger {
            align-items: center;
            border: 1px solid transparent;
            border-radius: 10px;
            cursor: pointer;
            display: inline-flex;
            font: inherit;
            font-size: 14px;
            font-weight: 800;
            justify-content: center;
            min-height: 46px;
            padding: 10px 16px;
            text-decoration: none;
            transition: background .15s, border-color .15s;
        }

        .bulk-button {
            background: var(--bulk-navy);
            color: #fff;
        }

        .bulk-button:hover {
            background: #29456f;
        }

        .bulk-button-secondary {
            background: #fff;
            border-color: var(--bulk-border);
            color: var(--bulk-navy);
        }

        .bulk-button-secondary:hover {
            border-color: var(--bulk-gold);
        }

        .bulk-button-danger {
            background: #fff3f1;
            border-color: #f1c5c1;
            color: var(--bulk-red);
        }

        .bulk-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .bulk-grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .bulk-field {
            min-width: 0;
        }

        .bulk-field label {
            color: var(--bulk-navy);
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .bulk-field input,
        .bulk-field select {
            background: #fff;
            border: 1px solid #cbd2dc;
            border-radius: 9px;
            color: var(--bulk-ink);
            font: inherit;
            font-size: 16px;
            min-height: 46px;
            padding: 10px 12px;
            width: 100%;
        }

        .bulk-field input:focus,
        .bulk-field select:focus {
            border-color: var(--bulk-gold);
            outline: 3px solid rgb(217 169 40 / 18%);
        }

        .bulk-product-list,
        .bulk-restock-list {
            display: grid;
            gap: 14px;
            grid-template-columns: minmax(0, 1fr);
        }

        .bulk-product-row,
        .bulk-restock-row {
            background: #fcfcfd;
            border: 1px solid var(--bulk-border);
            border-radius: 12px;
            min-width: 0;
            padding: 16px;
        }

        .bulk-row-heading {
            align-items: center;
            display: flex;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .bulk-row-heading strong {
            color: var(--bulk-navy);
            font-size: 14px;
        }

        .bulk-file-field {
            margin-top: 14px;
        }

        .bulk-file-field input {
            min-height: auto;
            padding: 10px;
        }

        .bulk-restock-row {
            align-items: center;
            display: grid;
            gap: 12px;
            grid-template-columns: auto minmax(0, 1fr) minmax(105px, 150px);
        }

        .bulk-restock-row input[type="checkbox"] {
            accent-color: var(--bulk-navy);
            height: 22px;
            width: 22px;
        }

        .bulk-restock-name {
            color: var(--bulk-navy);
            font-size: 15px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .bulk-restock-meta {
            color: var(--bulk-muted);
            font-size: 13px;
            margin-top: 4px;
        }

        .bulk-table-wrap {
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .bulk-table {
            border-collapse: collapse;
            width: 100%;
        }

        .bulk-table th,
        .bulk-table td {
            border-bottom: 1px solid #edf0f3;
            padding: 12px 10px;
            text-align: left;
            vertical-align: top;
        }

        .bulk-table th {
            color: var(--bulk-muted);
            font-size: 12px;
            letter-spacing: .03em;
            text-transform: uppercase;
        }

        .bulk-table td {
            font-size: 14px;
        }

        .bulk-status {
            border-radius: 999px;
            display: inline-block;
            font-size: 12px;
            font-weight: 800;
            padding: 5px 9px;
        }

        .bulk-status--valid {
            background: #eaf6ef;
            color: var(--bulk-green);
        }

        .bulk-status--invalid {
            background: #fdf0ef;
            color: var(--bulk-red);
        }

        .bulk-row-errors {
            color: var(--bulk-red);
            margin: 7px 0 0;
            padding-left: 17px;
        }

        .bulk-summary {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .bulk-summary-item {
            background: #f7f8fa;
            border-radius: 10px;
            padding: 14px;
        }

        .bulk-summary-item small {
            color: var(--bulk-muted);
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .bulk-summary-item strong {
            color: var(--bulk-navy);
            font-size: 16px;
        }

        @media (min-width: 601px) {
            .bulk-product-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .bulk-restock-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .bulk-page {
                padding: 22px 14px 28px;
            }

            .bulk-heading {
                display: block;
            }

            .bulk-back-link {
                margin-bottom: 12px;
            }

            .bulk-grid,
            .bulk-summary {
                grid-template-columns: minmax(0, 1fr);
            }

            .bulk-restock-row {
                align-items: start;
                grid-template-columns: auto minmax(0, 1fr);
            }

            .bulk-restock-row .bulk-field {
                grid-column: 2;
            }

            .bulk-actions > * {
                flex: 1 1 100%;
                width: 100%;
            }

            .bulk-product-row,
            .bulk-restock-row {
                padding: 13px;
            }

            .bulk-table th,
            .bulk-table td {
                padding: 10px 7px;
            }
        }
    </style>
    <x-responsive-assets />
</head>
<body>
    <x-responsive-nav audience="store" />
    <main class="bulk-page">
        <header class="bulk-heading">
            <div>
                <a class="bulk-back-link" href="{{ route('inventory.index') }}">
                    <span aria-hidden="true">&larr;</span> Inventory
                </a>
                <h1>@yield('page_heading')</h1>
                @hasSection('page_description')
                    <p>@yield('page_description')</p>
                @endif
            </div>
        </header>

        @if (session('success'))
            <div class="bulk-alert bulk-alert--success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="bulk-alert bulk-alert--error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="bulk-alert bulk-alert--error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
