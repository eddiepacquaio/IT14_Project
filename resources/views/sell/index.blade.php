<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sell Products | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    </noscript>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',Arial,sans-serif; background:#F7F5EF; color:#27364B; min-height:100vh; overflow-x:hidden; }
    </style>

    @include('partials.sidebar-styles')

    <style>
        .topbar { margin-bottom:24px; }
        .eyebrow { color:var(--gold); font-size:10px; font-weight:900; letter-spacing:1.6px; margin-bottom:7px; }
        .page-title { color:var(--navy); font-size:27px; font-weight:900; letter-spacing:-.7px; }
        .page-subtitle { color:var(--muted); font-size:12px; margin-top:6px; }

        .stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; margin-bottom:22px; }
        .stat { background:#fff; border:1px solid var(--border); border-radius:16px; padding:18px 20px; box-shadow:var(--shadow); position:relative; }
        .stat-label { color:var(--muted); font-size:12px; font-weight:700; }
        .stat-value { color:var(--navy); font-size:28px; font-weight:900; margin:8px 0 4px; }
        .stat-note { color:var(--muted); font-size:11px; }
        .stat-icon { position:absolute; top:16px; right:16px; width:32px; height:32px; border-radius:10px; display:grid; place-items:center; background:#F7F1DF; color:var(--gold); font-size:14px; }
        .stat.warn .stat-icon { background:#FDEDEC; color:var(--red); }

        .sell-layout { display:grid; grid-template-columns:minmax(0,1fr) 320px; gap:20px; align-items:start; }

        .panel { background:#fff; border:1px solid var(--border); border-radius:18px; padding:22px; box-shadow:var(--shadow); }
        .panel-head { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-bottom:16px; }
        .panel-title { font-size:17px; font-weight:900; color:var(--navy); }
        .panel-sub { color:var(--muted); font-size:11px; margin-top:4px; }
        .search { position:relative; min-width:240px; }
        .search i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:12px; }
        .search input { width:100%; padding:10px 12px 10px 34px; border:1px solid var(--border); border-radius:11px; font-family:inherit; font-size:12px; background:#FAFBFD; outline:none; }
        .search input:focus { border-color:var(--navy); }

        .chips { display:flex; flex-wrap:wrap; gap:8px; align-items:center; margin-bottom:18px; }
        .chips-label { color:var(--muted); font-size:11px; font-weight:700; margin-right:4px; }
        .chip { border:1px solid var(--border); background:#fff; color:var(--text); padding:7px 13px; border-radius:999px; font-size:11px; font-weight:700; cursor:pointer; font-family:inherit; transition:.2s; }
        .chip b { color:var(--muted); margin-left:5px; }
        .chip:hover { border-color:var(--navy); }
        .chip.active { background:var(--navy); border-color:var(--navy); color:#fff; }
        .chip.active b { color:#D6DDE8; }

        .products { display:grid; grid-template-columns:repeat(auto-fill,minmax(235px,1fr)); gap:14px; }
        .product { display:flex; flex-wrap:wrap; align-items:center; gap:12px; border:1px solid var(--border); border-radius:15px; padding:14px; background:linear-gradient(145deg,#fff,#FAFBFD); transition:.2s; }
        .product:hover { box-shadow:var(--shadow); }
        .product.in-cart { border-color:#E3C971; background:linear-gradient(145deg,#FFFDF5,#FFF9E6); }
        .p-icon { width:44px; height:44px; border-radius:13px; background:#F0F3F8; color:#7A8AA5; display:grid; place-items:center; font-size:18px; flex-shrink:0; }
        .p-info { flex:1; min-width:0; }
        .p-name { font-weight:800; color:var(--navy); font-size:14px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .p-price { color:#BD8B12; font-weight:800; font-size:12px; margin-top:3px; }
        .p-stock { display:inline-flex; align-items:center; gap:5px; margin-top:6px; background:#EAF6EF; color:var(--green); font-size:10px; font-weight:700; padding:3px 8px; border-radius:7px; }
        .p-stock.low { background:#FFF3DC; color:#B7791F; }
        .p-stock.out { background:#FDEDEC; color:var(--red); }

        .add-btn { border:0; background:var(--gold); color:var(--navy); font-weight:800; font-size:12px; padding:10px 14px; border-radius:10px; cursor:pointer; font-family:inherit; white-space:nowrap; transition:.2s; }
        .add-btn:hover { filter:brightness(1.06); transform:translateY(-1px); }
        .add-btn:disabled { opacity:.45; cursor:not-allowed; transform:none; filter:none; }

        .stepper { display:none; flex-basis:100%; align-items:center; justify-content:center; gap:10px; }
        .stepper button { width:30px; height:30px; border-radius:9px; border:1px solid var(--border); background:#fff; color:var(--navy); font-weight:900; cursor:pointer; font-family:inherit; display:grid; place-items:center; }
        .stepper button:hover { border-color:var(--navy); }
        .stepper button:disabled { opacity:.4; cursor:not-allowed; }
        .stepper .trash { color:var(--red); border-color:#F1D9D4; }
        .stepper .trash:hover { background:#FDEDEC; border-color:var(--red); }
        .qty-input { width:52px; text-align:center; border:1px solid var(--border); border-radius:9px; padding:6px 4px; font-weight:800; font-family:inherit; color:var(--navy); }

        .empty { background:#FAFBFD; border:1px dashed var(--border); border-radius:15px; padding:45px 20px; text-align:center; color:var(--muted); font-size:13px; }
        .empty h3 { color:var(--navy); font-size:15px; margin-bottom:6px; }

        .cart-panel { position:sticky; top:20px; background:linear-gradient(160deg,#FFF8E5,#FBF1D3); border:1px solid #EAD9A5; border-radius:18px; padding:22px; box-shadow:var(--shadow); }
        .cart-title { color:var(--navy); font-size:17px; font-weight:900; margin-bottom:18px; }
        .cart-row { display:flex; justify-content:space-between; align-items:baseline; padding:10px 0; border-bottom:1px dashed #E3D3A0; }
        .cart-row span { color:#7A6A3A; font-size:11px; font-weight:800; letter-spacing:.8px; text-transform:uppercase; }
        .cart-row b { color:var(--navy); font-size:20px; font-weight:900; }
        .cart-row.total b { font-size:24px; }
        .clear-btn { width:100%; margin-top:16px; padding:11px; border-radius:11px; border:1px solid #E3D3A0; background:rgba(255,255,255,.55); color:#6B5A2B; font-weight:700; font-size:12px; cursor:pointer; font-family:inherit; }
        .clear-btn:hover:not(:disabled) { background:#fff; }
        .clear-btn:disabled { opacity:.5; cursor:not-allowed; }
        .checkout-btn { display:block; width:100%; margin-top:10px; padding:13px; border-radius:12px; background:var(--navy); color:#fff; text-align:center; text-decoration:none; font-weight:800; font-size:13px; transition:.2s; }
        .checkout-btn:hover { background:var(--navy-light); }
        .checkout-btn.disabled { opacity:.45; pointer-events:none; }

        .footer-note { text-align:center; color:var(--muted); font-size:11px; margin-top:28px; }

        .toast { position:fixed; right:22px; bottom:22px; background:var(--navy); color:#fff; padding:12px 18px; border-radius:12px; font-size:13px; font-weight:600; box-shadow:0 10px 30px rgba(23,43,77,.25); opacity:0; transform:translateY(10px); transition:.25s; z-index:300; pointer-events:none; }
        .toast.show { opacity:1; transform:none; }
        .toast.err { background:var(--red); }

        @media (max-width:1100px) { .sell-layout { grid-template-columns:1fr; } .cart-panel { position:static; order:-1; } }
        @media (max-width:900px) { .stats { grid-template-columns:1fr; } }
        @media (max-width:760px) { .page-title { font-size:23px; } .search { width:100%; min-width:0; } }
    </style>
<style>
/* sell-fix */
.app-content .product[hidden] { display:none !important; }
:where(:root) { --navy:#172B4D; --navy-light:#243D63; --gold:#D9A928; --cream:#F7F5EF; --text:#27364B; --muted:#8993A3; --border:#E8E9EC; --green:#218653; --red:#D94B45; --shadow:0 5px 20px rgba(23,43,77,.055); }

/* Product list (left) + Cart Summary (right) */
@media (min-width:1101px) {
    .app-content .sell-layout { display:grid !important; grid-template-columns:minmax(0,1fr) 320px !important; gap:20px; align-items:start; }
    .app-content .sell-layout > .panel { grid-column:1; grid-row:1; min-width:0; }
    .app-content .sell-layout > .cart-panel { grid-column:2; grid-row:1; display:block !important; position:sticky; top:20px; order:0; }
}

/* Category chips */
.app-content .chips { display:flex; flex-wrap:wrap; align-items:center; gap:8px; }
.app-content .chip { border:1px solid #E8E9EC; background:#fff; color:#27364B; }
.app-content .chip b { color:#8993A3; }
.app-content .chip.active { background:#172B4D !important; border-color:#172B4D !important; color:#fff !important; }
.app-content .chip.active b { color:#D6DDE8 !important; }

/* Product cards */
.app-content .products { grid-template-columns:repeat(auto-fill,minmax(min(270px,100%),1fr)); gap:16px; align-items:stretch; }
.app-content .product { display:grid !important; grid-template-columns:48px minmax(0,1fr); grid-template-areas:"icon info" "action action"; align-items:start; gap:12px 14px; padding:16px; }
.app-content .product .p-icon { grid-area:icon; width:48px; height:48px; }
.app-content .product .p-info { grid-area:info; min-width:0; display:flex; flex-direction:column; align-items:flex-start; gap:6px; }
.app-content .product .p-name { width:100%; white-space:normal !important; overflow:hidden; display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:2; line-height:1.3; word-break:break-word; }
.app-content .product .p-price,
.app-content .product .p-stock { display:inline-flex !important; align-items:center; width:fit-content; max-width:100%; margin:0 !important; }
.app-content .product .add-btn { grid-area:action; width:100%; padding:11px 14px; align-self:end; }
.app-content .product .stepper { grid-area:action; width:100%; align-self:end; }

/* Same spacing from the sidebar as the Dashboard */
.app-content { padding:32px 38px !important; }
@media (min-width:761px) and (max-width:1100px) { .app-content { padding:25px 23px !important; } }
@media (max-width:760px) { .app-content { padding:72px 17px 22px !important; } }

/* Hide the Cart Summary until something is added to the cart */
.app-content .sell-layout:has(#clearCart:disabled) { grid-template-columns:minmax(0,1fr) !important; }
.app-content .sell-layout:has(#clearCart:disabled) > .cart-panel { display:none !important; }
</style>
</head>
<body>

    @include('partials.sidebar')

    <main class="app-content">

        @php
            $list = collect($products)->map(function ($p) {
                $c = $p->category ?? $p->category_name ?? null;
                if (is_object($c)) { $c = $c->name ?? null; }
                $p->cat_label  = (is_string($c) && trim($c) !== '') ? trim($c) : 'Uncategorized';
                $p->unit_label = (isset($p->unit) && is_string($p->unit) && trim($p->unit) !== '') ? trim($p->unit) : 'piece';
                $p->price_val  = (float) ($p->unit_price ?? $p->selling_price ?? 0);
                $p->stock_val  = (float) ($p->stock_quantity ?? $p->stock ?? 0);
                $p->low_val    = (float) ($p->low_stock_threshold ?? 5);
                return $p;
            });

            $fmt = function ($n) { return rtrim(rtrim(number_format($n, 2, '.', ','), '0'), '.'); };

            $totalProducts = $list->count();
            $totalStock    = $list->sum('stock_val');
            $outCount      = $list->filter(function ($p) { return $p->stock_val <= 0; })->count();
            $lowCount      = $list->filter(function ($p) { return $p->stock_val > 0 && $p->stock_val <= $p->low_val; })->count();
            $cats          = $list->groupBy('cat_label')->map(function ($g) { return $g->count(); })->sortKeys();

            $initialItems = collect(session('sell_cart', []))->map(function ($i, $k) {
                return [
                    'id'    => (int) ($i['product_id'] ?? $k),
                    'name'  => $i['name'] ?? $i['product_name'] ?? 'Product',
                    'price' => (float) ($i['unit_price'] ?? 0),
                    'qty'   => (int) ($i['quantity'] ?? 0),
                ];
            })->values()->all();
        @endphp

        <header class="topbar">
            <div class="eyebrow">SALES MANAGEMENT</div>
            <h1 class="page-title">Sell Products</h1>
            <p class="page-subtitle">Select a product from your inventory and add it to your sale.</p>
        </header>

        <section class="stats">
            <div class="stat">
                <div class="stat-icon"><i class="fa-solid fa-box"></i></div>
                <div class="stat-label">Available Products</div>
                <div class="stat-value">{{ number_format($totalProducts) }}</div>
                <div class="stat-note">Products in your inventory</div>
            </div>

            <div class="stat">
                <div class="stat-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div class="stat-label">Total Stock</div>
                <div class="stat-value">{{ $fmt($totalStock) }}</div>
                <div class="stat-note">Total available item quantities</div>
            </div>

            <div class="stat warn">
                <div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="stat-label">Low / Out of Stock</div>
                <div class="stat-value">{{ $lowCount + $outCount }}</div>
                <div class="stat-note">{{ $lowCount }} low stock &middot; {{ $outCount }} out of stock</div>
            </div>
        </section>

        <div class="sell-layout">

            <section class="panel">

                <div class="panel-head">
                    <div>
                        <div class="panel-title">Product List</div>
                        <div class="panel-sub">Choose a product to add to your sale. You can also type the quantity directly.</div>
                    </div>

                    <div class="search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="productSearch" placeholder="Search product name or category..." autocomplete="off">
                    </div>
                </div>

                @if($list->isEmpty())

                    <div class="empty">
                        <h3>No products available</h3>
                        <p>Add products to your inventory before selling.</p>
                    </div>

                @else

                    <div class="chips">
                        <span class="chips-label">Category:</span>
                        <button type="button" class="chip active" data-cat="all">All <b>{{ $totalProducts }}</b></button>
                        @foreach($cats as $label => $count)
                            <button type="button" class="chip" data-cat="{{ strtolower($label) }}">{{ $label }} <b>{{ $count }}</b></button>
                        @endforeach
                    </div>

                    <div class="products">
                        @foreach($list as $product)
                            @php
                                $isOut = $product->stock_val <= 0;
                                $isLow = !$isOut && $product->stock_val <= $product->low_val;
                            @endphp
                            <div class="product"
                                 data-id="{{ $product->id }}"
                                 data-stock="{{ $product->stock_val }}"
                                 data-name="{{ strtolower($product->name) }}"
                                 data-cat="{{ strtolower($product->cat_label) }}">

                                <div class="p-icon"><i class="fa-solid fa-box"></i></div>

                                <div class="p-info">
                                    <div class="p-name" title="{{ $product->name }}">{{ $product->name }}</div>
                                    <div class="p-price">&#8369;{{ number_format($product->price_val, 2) }} / {{ $product->unit_label }}</div>

                                    @if($isOut)
                                        <div class="p-stock out"><i class="fa-solid fa-ban"></i> Out of stock</div>
                                    @else
                                        <div class="p-stock {{ $isLow ? 'low' : '' }}"><i class="fa-solid fa-cube"></i> Available: {{ $fmt($product->stock_val) }} {{ $product->unit_label }}</div>
                                    @endif
                                </div>

                                <button type="button" class="add-btn" data-add {{ $isOut ? 'disabled' : '' }}>+ Add</button>

                                <div class="stepper">
                                    <button type="button" data-dec aria-label="Decrease"><i class="fa-solid fa-minus"></i></button>
                                    <input type="number" class="qty-input" min="1" value="1" aria-label="Quantity">
                                    <button type="button" data-inc aria-label="Increase"><i class="fa-solid fa-plus"></i></button>
                                    <button type="button" class="trash" data-del aria-label="Remove"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="empty" id="noMatch" style="display:none; margin-top:14px;">
                        <h3>No matching products</h3>
                        <p>Try a different search or category.</p>
                    </div>

                @endif

            </section>

            <aside class="cart-panel">
                <div class="cart-title">Cart Summary</div>

                <div class="cart-row">
                    <span><i class="fa-solid fa-cubes"></i> Total Quantity</span>
                    <b id="cartQty">0</b>
                </div>

                <div class="cart-row total">
                    <span>&#8369; Total Amount</span>
                    <b id="cartTotal">&#8369;0.00</b>
                </div>

                <button type="button" class="clear-btn" id="clearCart" disabled>
                    <i class="fa-solid fa-trash"></i> Clear Cart
                </button>

                <a href="{{ route('sell.checkout') }}" class="checkout-btn disabled" id="checkoutBtn">
                    Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
                </a>
            </aside>

        </div>

        <div class="footer-note">Track&amp;Tally &copy; {{ date('Y') }}</div>

    </main>

    <div class="toast" id="toast"></div>

    <script>
    (function () {
        var csrf  = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var base  = "{{ url('/sell/api') }}";
        var cart  = {};
        var cards = [].slice.call(document.querySelectorAll('.product'));
        var chips = [].slice.call(document.querySelectorAll('.chip'));
        var q     = document.getElementById('productSearch');
        var none  = document.getElementById('noMatch');
        var qtyEl = document.getElementById('cartQty');
        var totEl = document.getElementById('cartTotal');
        var clr   = document.getElementById('clearCart');
        var chk   = document.getElementById('checkoutBtn');
        var toastEl = document.getElementById('toast');
        var toastTimer = null;
        var cat = 'all';

        function peso(n) {
            return '\u20B1' + Number(n || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function toast(msg, isErr) {
            toastEl.textContent = msg;
            toastEl.className = 'toast show' + (isErr ? ' err' : '');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () { toastEl.className = 'toast'; }, 2200);
        }

        function render() {
            cards.forEach(function (c) {
                var id    = c.dataset.id;
                var item  = cart[id];
                var stock = Number(c.dataset.stock);
                var add   = c.querySelector('.add-btn');
                var st    = c.querySelector('.stepper');
                var inp   = c.querySelector('.qty-input');
                var inc   = c.querySelector('[data-inc]');

                if (item && item.qty > 0) {
                    add.style.display = 'none';
                    st.style.display  = 'flex';
                    inp.value = item.qty;
                    inp.max   = stock;
                    inc.disabled = item.qty >= stock;
                    c.classList.add('in-cart');
                } else {
                    add.style.display = '';
                    st.style.display  = 'none';
                    c.classList.remove('in-cart');
                }
            });

            var tq = 0, tt = 0;
            Object.keys(cart).forEach(function (k) {
                tq += cart[k].qty;
                tt += cart[k].qty * cart[k].price;
            });

            qtyEl.textContent = tq;
            totEl.textContent = peso(tt);
            clr.disabled = tq === 0;
            if (tq === 0) { chk.classList.add('disabled'); } else { chk.classList.remove('disabled'); }
        }

        function apply(s) {
            if (s && s.items) {
                cart = {};
                s.items.forEach(function (i) { cart[i.id] = i; });
                render();
            }
            if (s && s.message) { toast(s.message, s.ok === false); }
        }

        function api(method, path, body) {
            return fetch(base + path, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body ? JSON.stringify(body) : undefined,
                credentials: 'same-origin'
            })
            .then(function (r) {
                return r.json().catch(function () { return { ok: false, message: 'Server error. Please refresh.' }; });
            })
            .then(apply)
            .catch(function () { toast('Network error. Please try again.', true); });
        }

        document.addEventListener('click', function (e) {
            var t = e.target.closest('[data-add],[data-inc],[data-dec],[data-del]');
            if (!t) return;
            var card = t.closest('.product');
            if (!card) return;
            var id  = card.dataset.id;
            var cur = cart[id] ? cart[id].qty : 0;

            if (t.hasAttribute('data-add')) {
                api('POST', '/add/' + id, { quantity: 1 });
            } else if (t.hasAttribute('data-inc')) {
                api('PATCH', '/update/' + id, { quantity: cur + 1 });
            } else if (t.hasAttribute('data-dec')) {
                if (cur <= 1) { api('DELETE', '/remove/' + id); }
                else { api('PATCH', '/update/' + id, { quantity: cur - 1 }); }
            } else if (t.hasAttribute('data-del')) {
                api('DELETE', '/remove/' + id);
            }
        });

        document.addEventListener('change', function (e) {
            if (!e.target.classList.contains('qty-input')) return;
            var card = e.target.closest('.product');
            var id   = card.dataset.id;
            var v    = parseInt(e.target.value, 10);
            if (!v || v < 1) { api('DELETE', '/remove/' + id); }
            else { api('PATCH', '/update/' + id, { quantity: v }); }
        });

        clr.addEventListener('click', function () {
            if (confirm('Clear all items from the cart?')) { api('DELETE', '/clear'); }
        });

        function filter() {
            var term = ((q && q.value) || '').trim().toLowerCase(), shown = 0;
            cards.forEach(function (c) {
                var ok = (cat === 'all' || c.dataset.cat === cat) &&
                         (!term || c.dataset.name.indexOf(term) > -1 || c.dataset.cat.indexOf(term) > -1);
                c.hidden = !ok;
                if (ok) shown++;
            });
            if (none) none.style.display = shown ? 'none' : '';
        }

        chips.forEach(function (ch) {
            ch.addEventListener('click', function () {
                chips.forEach(function (x) { x.classList.remove('active'); });
                ch.classList.add('active');
                cat = ch.dataset.cat;
                filter();
            });
        });
        if (q) { q.addEventListener('input', filter); }

        apply({ ok: true, message: '', items: {!! json_encode($initialItems) !!} });
    })();
    </script>

    @include('sell.partials.checkout-modal')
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