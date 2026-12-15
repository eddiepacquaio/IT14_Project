
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $sale->id }} | Track&Tally</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; font-family: Inter, sans-serif; }

        body {
            background: #f5f2e8;
            color: #142b4a;
            padding: 30px 15px;
        }

        .receipt {
            max-width: 520px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(20,43,74,.08);
        }

        .brand { text-align: center; margin-bottom: 25px; }
        .brand h1 { font-size: 27px; font-weight: 800; }
        .brand span { color: #d9a928; }
        .brand p { font-size: 12px; color: #84909e; margin-top: 6px; }

        .success {
            background: #e9f7ee;
            color: #247346;
            padding: 12px;
            border-radius: 9px;
            text-align: center;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .details { font-size: 13px; line-height: 2; margin-bottom: 20px; }

        .line {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px dashed #dce1e8;
            font-size: 13px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            padding: 20px 0;
            font-size: 20px;
            font-weight: 800;
        }

        .footer {
            text-align: center;
            color: #84909e;
            font-size: 12px;
            margin-top: 20px;
        }

        .buttons { display: flex; gap: 10px; margin-top: 25px; }

        .buttons a, .buttons button {
            flex: 1;
            padding: 13px;
            text-align: center;
            border: 0;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
            cursor: pointer;
        }

        .back { background: #142b4a; color: white; }
        .print { background: #d9a928; color: #142b4a; }

        @media print {
            body { background: white; padding: 0; }
            .receipt { box-shadow: none; }
            .buttons { display: none; }
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="brand">
        <h1>Track<span>&</span>Tally</h1>
        <p>STORE SALES RECEIPT</p>
    </div>

    <div class="success">
        SALE COMPLETED SUCCESSFULLY
    </div>

    <div class="details">
        <p><strong>Receipt No:</strong> #{{ $sale->id }}</p>
        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($sale->created_at)->format('M d, Y h:i A') }}</p>
        <p><strong>Customer:</strong> {{ $sale->customer_name ?: 'Walk-in Customer' }}</p>
        <p><strong>Sale Type:</strong> {{ ucfirst($sale->sale_type) }}</p>
        <p><strong>Payment:</strong> {{ ucfirst($sale->payment_method) }}</p>

        @if($sale->payment_provider)
            <p><strong>Provider:</strong> {{ $sale->payment_provider }}</p>
        @endif

        @if($sale->payment_reference)
            <p><strong>Reference:</strong> {{ $sale->payment_reference }}</p>
        @endif
    </div>

    <h3>Purchased Items</h3>

    @foreach($items as $item)
        <div class="line">
            <div>
                <strong>{{ $item->product_name }}</strong>
                <p>{{ $item->quantity }} × ₱{{ number_format($item->unit_price, 2) }}</p>
            </div>

            <strong>
                ₱{{ number_format($item->quantity * $item->unit_price, 2) }}
            </strong>
        </div>
    @endforeach

    <div class="total">
        <span>Total</span>
        <span>₱{{ number_format($total, 2) }}</span>
    </div>

    @if($sale->sale_type === 'credit')
        <p><strong>Payment Status:</strong> Unpaid / Utang</p>
    @else
        <p><strong>Payment Status:</strong> Paid</p>
    @endif

    <div class="footer">
        <p>Thank you for shopping with us!</p>
        <p>Powered by Track&Tally</p>
    </div>

    <div class="buttons">
        <a href="{{ route('sell.index') }}" class="back">Back to Sell</a>
        <button onclick="window.print()" class="print">Print Receipt</button>
    </div>

</div>

</body>
</html>
