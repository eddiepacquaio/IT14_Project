
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell Products | Track&Tally</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Inter, sans-serif; }

        body { background: #f5f2e8; color: #172b46; }

        header {
            background: #142b4a;
            color: white;
            padding: 22px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        header h1 { font-size: 24px; font-weight: 800; }
        header span { color: #d9a928; }

        .cart-link {
            text-decoration: none;
            background: #d9a928;
            color: #142b4a;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 700;
        }

        main { max-width: 1200px; margin: 35px auto; padding: 0 20px; }

        .heading { margin-bottom: 25px; }
        .heading h2 { font-size: 27px; margin-bottom: 8px; }
        .heading p { color: #788493; font-size: 14px; }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            background: #e9f7ee;
            color: #247346;
        }

        .error { background: #fce8e6; color: #a32e26; }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .product {
            background: white;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 5px 20px rgba(20,43,74,.06);
        }

        .product h3 { font-size: 17px; margin-bottom: 10px; }
        .price { color: #bd8b12; font-size: 22px; font-weight: 800; }
        .stock { color: #84909e; font-size: 12px; margin: 12px 0; }

        .product form { display: flex; gap: 8px; margin-top: 15px; }

        input {
            width: 65px;
            padding: 10px;
            border: 1px solid #e0e4ea;
            border-radius: 8px;
        }

        button {
            flex: 1;
            border: 0;
            background: #142b4a;
            color: white;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

        button:disabled { opacity: .5; cursor: not-allowed; }

        .empty {
            grid-column: 1/-1;
            background: white;
            border-radius: 15px;
            padding: 50px;
            text-align: center;
            color: #84909e;
        }
    </style>
</head>

<body>

<header>
    <h1>Track<span>&</span>Tally</h1>
    <a href="{{ route('sell.cart') }}" class="cart-link">
        Cart ({{ $cartCount }})
    </a>
</header>

<main>

    <div class="heading">
        <h2>Sell Products</h2>
        <p>Select products to add them to your shopping cart.</p>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <div class="products">

        @forelse($products as $product)

            <div class="product">
                <h3>{{ $product->name }}</h3>

                <div class="price">
                    ₱{{ number_format($product->unit_price, 2) }}
                </div>

                <div class="stock">
                    Available stock: {{ $product->stock_quantity }}
                </div>

                <form method="POST"
                      action="{{ route('sell.cart.add', $product->id) }}">
                    @csrf

                    <input type="number"
                           name="quantity"
                           value="1"
                           min="1"
                           max="{{ $product->stock_quantity }}"
                           required>

                    <button type="submit"
                        {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                        Add to Cart
                    </button>
                </form>
            </div>

        @empty

            <div class="empty">
                <h3>No products available</h3>
                <p>Add products to your inventory before selling.</p>
            </div>

        @endforelse

    </div>

</main>

</body>
</html>
