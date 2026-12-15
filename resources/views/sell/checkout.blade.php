
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Track&Tally</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Inter, sans-serif; }
        body { background: #f5f2e8; color: #142b4a; }

        header { background: #142b4a; padding: 22px 6%; color: white; }
        header a { color: #d9a928; text-decoration: none; font-weight: 700; }

        main { max-width: 950px; margin: 35px auto; padding: 0 20px; }
        h2 { margin-bottom: 20px; }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(20,43,74,.05);
        }

        .line {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #edf0f3;
        }

        label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 8px; }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce1e8;
            border-radius: 9px;
            margin-bottom: 17px;
        }

        .total { font-size: 23px; font-weight: 800; margin-top: 20px; }

        button {
            width: 100%;
            padding: 15px;
            background: #d9a928;
            color: #142b4a;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
        }

        .error { color: #b42318; font-size: 13px; margin-bottom: 15px; }

        .hidden { display: none; }
    </style>
</head>

<body>

<header>
    <a href="{{ route('sell.cart') }}">← Back to Cart</a>
</header>

<main>

    <h2>Checkout</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h3>Order Summary</h3>

        @foreach($cart as $item)
            <div class="line">
                <span>
                    {{ $item['product_name'] }} × {{ $item['quantity'] }}
                </span>

                <strong>
                    ₱{{ number_format($item['unit_price'] * $item['quantity'], 2) }}
                </strong>
            </div>
        @endforeach

        <div class="total">
            Total: ₱{{ number_format($total, 2) }}
        </div>
    </div>

    <form method="POST" action="{{ route('sell.complete') }}">
        @csrf

        <div class="card">

            <h3>Payment Details</h3>

            <br>

            <label for="sale_type">Sale Type</label>

            <select name="sale_type" id="sale_type" required>
                <option value="cash">Cash Sale</option>
                <option value="credit">Credit / Utang</option>
            </select>

            <div id="cashFields">

                <label for="customer_name">Customer Name (Optional)</label>
                <input type="text"
                       name="customer_name"
                       id="customer_name"
                       placeholder="Enter customer name">

                <label for="payment_method">Payment Method</label>
                <select name="payment_method" id="payment_method">
                    <option value="cash">Cash</option>
                    <option value="gcash">GCash</option>
                    <option value="maya">Maya</option>
                </select>

                <div id="providerFields" class="hidden">
                    <label for="payment_provider">Payment Provider</label>
                    <input type="text"
                           name="payment_provider"
                           id="payment_provider"
                           placeholder="GCash or Maya">

                    <label for="payment_reference">Reference Number</label>
                    <input type="text"
                           name="payment_reference"
                           id="payment_reference"
                           placeholder="Enter reference number">
                </div>

            </div>

            <div id="creditFields" class="hidden">

                <label for="debtor_id">Select Debtor</label>

                <select name="debtor_id" id="debtor_id">
                    <option value="">Choose a debtor</option>

                    @foreach($debtors as $debtor)
                        <option value="{{ $debtor->id }}">
                            {{ $debtor->full_name }}
                        </option>
                    @endforeach
                </select>

                @if($debtors->isEmpty())
                    <p>No debtors available. Add a debtor first.</p>
                @endif

            </div>

        </div>

        <button type="submit">Complete Sale</button>

    </form>

</main>

<script>
    const saleType = document.getElementById('sale_type');
    const cashFields = document.getElementById('cashFields');
    const creditFields = document.getElementById('creditFields');
    const debtorSelect = document.getElementById('debtor_id');

    const paymentMethod = document.getElementById('payment_method');
    const providerFields = document.getElementById('providerFields');

    function updateCheckout() {
        const isCredit = saleType.value === 'credit';

        cashFields.classList.toggle('hidden', isCredit);
        creditFields.classList.toggle('hidden', !isCredit);

        debtorSelect.required = isCredit;

        updatePayment();
    }

    function updatePayment() {
        const needsReference = !creditFields.classList.contains('hidden')
            ? false
            : ['gcash', 'maya'].includes(paymentMethod.value);

        providerFields.classList.toggle('hidden', !needsReference);
    }

    saleType.addEventListener('change', updateCheckout);
    paymentMethod.addEventListener('change', updatePayment);

    updateCheckout();
</script>

</body>
</html>
