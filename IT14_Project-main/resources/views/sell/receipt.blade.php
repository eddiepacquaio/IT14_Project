<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sale Receipt #{{ $sale->id }} | Track&amp;Tally</title>
    <style>
        body {
            background: #f5f3ed;
            color: #172b4d;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            margin: 0;
        }

        .receipt-page {
            margin: 0 auto;
            max-width: 760px;
            padding: 28px 20px;
        }

        .receipt-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .receipt-actions a,
        .receipt-actions button {
            align-items: center;
            background: #176b54;
            border: 0;
            border-radius: 9px;
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            font: inherit;
            font-weight: 700;
            justify-content: center;
            min-height: 44px;
            padding: 0 16px;
            text-decoration: none;
        }

        .receipt-paper {
            background: #fff;
            border: 1px solid #e6e9ed;
            border-radius: 16px;
            box-shadow: 0 12px 32px rgb(23 43 77 / 8%);
            padding: clamp(20px, 5vw, 42px);
        }

        .receipt-brand {
            border-bottom: 1px solid #e6e9ed;
            margin-bottom: 24px;
            padding-bottom: 18px;
            text-align: center;
        }

        .receipt-brand h1 {
            font-size: 24px;
            margin: 0 0 5px;
        }

        .receipt-brand p,
        .receipt-meta dt {
            color: #64748b;
        }

        .receipt-brand p {
            margin: 0;
        }

        .receipt-meta {
            display: grid;
            gap: 8px 18px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin: 0 0 24px;
        }

        .receipt-meta div {
            min-width: 0;
        }

        .receipt-meta dt {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .receipt-meta dd {
            margin: 0;
            overflow-wrap: anywhere;
        }

        .receipt-items {
            border-collapse: collapse;
            width: 100%;
        }

        .receipt-items th,
        .receipt-items td {
            border-bottom: 1px solid #e6e9ed;
            padding: 12px 8px;
            text-align: left;
        }

        .receipt-items th:last-child,
        .receipt-items td:last-child {
            text-align: right;
        }

        .receipt-total {
            align-items: baseline;
            border-top: 2px solid #172b4d;
            display: flex;
            font-size: 18px;
            font-weight: 800;
            justify-content: space-between;
            margin-top: 18px;
            padding-top: 14px;
        }

        .receipt-thanks {
            color: #64748b;
            margin: 24px 0 0;
            text-align: center;
        }

        @media (max-width: 600px) {
            .receipt-page {
                padding: 16px 10px;
            }

            .receipt-meta {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media print {
            body {
                background: #fff;
            }

            .receipt-page {
                max-width: none;
                padding: 0;
            }

            .receipt-actions,
            .responsive-navigation {
                display: none !important;
            }

            .receipt-paper {
                border: 0;
                border-radius: 0;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
    <x-responsive-assets />
</head>
<body>
    <x-responsive-nav audience="store" />

    <main class="receipt-page">
        <div class="receipt-actions">
            <a href="{{ route('sell.index') }}">Back to sales</a>
            <button type="button" onclick="window.print()">Print receipt</button>
        </div>

        <article class="receipt-paper">
            <header class="receipt-brand">
                <h1>Track&amp;Tally</h1>
                <p>{{ session('store_name', 'Store') }}</p>
            </header>

            <h2>Sale receipt #{{ $sale->id }}</h2>
            <dl class="receipt-meta">
                <div>
                    <dt>Date</dt>
                    <dd>{{ \Illuminate\Support\Carbon::parse($sale->created_at)->format('M j, Y g:i A') }}</dd>
                </div>
                <div>
                    <dt>Payment type</dt>
                    <dd>{{ ucfirst($sale->sale_type) }}</dd>
                </div>
                @if (!empty($sale->customer_name))
                    <div>
                        <dt>Customer</dt>
                        <dd>{{ $sale->customer_name }}</dd>
                    </div>
                @endif
            </dl>

            <div class="table-wrapper">
                <table class="receipt-items">
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Qty</th>
                            <th scope="col">Unit price</th>
                            <th scope="col">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ \App\Support\DisplayFormat::quantity($item->quantity) }}</td>
                                <td>₱{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td>₱{{ number_format((float) $item->unit_price * (int) $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="receipt-total">
                <span>Total</span>
                <span>₱{{ number_format((float) $sale->total_amount, 2) }}</span>
            </div>
            <p class="receipt-thanks">Thank you for shopping with us.</p>
        </article>
    </main>
</body>
</html>
