<style>
    .sell-layout.empty-cart { grid-template-columns:1fr; }
    .sell-layout.empty-cart .cart-panel { display:none; }
    #coModal { position:fixed; inset:0; z-index:250; background:rgba(20,43,74,.55); display:none; align-items:center; justify-content:center; padding:16px; color:#142b4a; }
    #coModal.open { display:flex; }
    #coModal form { width:100%; max-width:860px; max-height:92vh; overflow-y:auto; background:#FAFBFD; border-radius:18px; }
    #coModal .head { background:#1f3a68; color:#fff; padding:18px 22px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; }
    #coModal .x { border:0; background:rgba(255,255,255,.12); color:#fff; width:32px; height:32px; border-radius:9px; font-size:20px; cursor:pointer; }
    #coModal .grid { display:grid; grid-template-columns:minmax(0,1.7fr) minmax(0,1fr); gap:16px; padding:18px; align-items:start; }
    #coModal .card { background:#fff; border:1px solid #E6E9EF; border-radius:14px; padding:16px; margin-bottom:14px; }
    #coModal h3 { font-size:14px; margin-bottom:12px; display:flex; justify-content:space-between; }
    #coModal .badge { background:#FBF1D3; font-size:10px; padding:4px 9px; border-radius:99px; }
    #coModal .row { display:flex; justify-content:space-between; gap:10px; padding:8px 0; font-size:13px; }
    #coModal .row small { display:block; color:#7A8AA5; }
    #coModal .types { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:14px; }
    #coModal .type { border:1.5px solid #E6E9EF; border-radius:12px; padding:12px; background:#fff; text-align:left; cursor:pointer; font-family:inherit; color:inherit; }
    #coModal .type small { display:block; color:#7A8AA5; margin-top:4px; }
    #coModal .type.on { border-color:#d9a928; background:#FFFDF5; }
    #coModal label { display:block; font-size:12px; font-weight:700; margin-bottom:6px; }
    #coModal input, #coModal select { width:100%; padding:11px; margin-bottom:12px; border:1px solid #dce1e8; border-radius:9px; font-family:inherit; }
    #coModal .quick { display:flex; flex-wrap:wrap; gap:7px; margin-bottom:10px; }
    #coModal .quick button { border:1px solid #E6E9EF; background:#fff; border-radius:8px; padding:7px 12px; font-weight:700; cursor:pointer; }
    #coModal .big { font-size:24px; font-weight:900; }
    #coModal .done, #coModal .back { width:100%; padding:13px; border-radius:11px; font-weight:800; cursor:pointer; font-family:inherit; margin-top:10px; }
    #coModal .done { border:0; background:#d9a928; color:#142b4a; }
    #coModal .done:disabled { opacity:.45; cursor:not-allowed; }
    #coModal .back { border:1px solid #E6E9EF; background:#fff; color:#142b4a; }
    #coModal .hide { display:none; }
    .co-msg { padding:12px 14px; border-radius:10px; margin-bottom:14px; font-size:13px; }
    .co-err { background:#FDEDEC; color:#b42318; }
    .co-ok { background:#EAF6EF; color:#1e7a46; }
    @media (max-width:760px) { #coModal .grid, #coModal .types { grid-template-columns:1fr; } }
</style>

@if(session('success'))
    <div class="co-msg co-ok" id="coSuccess">{{ session('success') }}</div>
@endif

<div id="coModal" role="dialog" aria-modal="true" aria-label="Checkout">
<form method="POST" action="{{ route('sell.complete') }}">
    @csrf
    <input type="hidden" name="sale_type" value="cash">
    <input type="hidden" name="payment_provider">
    <div class="head"><h2>Complete Your Checkout</h2><button type="button" class="x" data-close aria-label="Close">&times;</button></div>
    <div class="grid">
        <div>
            @if($errors->any() || session('error'))
                <div class="co-msg co-err" id="coErrors">
                    @if(session('error')) <p>{{ session('error') }}</p> @endif
                    @foreach($errors->all() as $error) <p>{{ $error }}</p> @endforeach
                </div>
            @endif
            <div class="card">
                <h3>Order Items <span class="badge" id="coCount"></span></h3>
                <div id="coItems"></div>
            </div>
            <div class="card">
                <h3>Payment Method</h3>
                <div class="types">
                    <button type="button" class="type" data-type="cash"><b>Cash Payment</b><small>Customer pays the full amount immediately</small></button>
                    <button type="button" class="type" data-type="credit"><b>Utang / Credit</b><small>Record the sale under a debtor's account</small></button>
                </div>
                <div id="coCash">
                    <label>Customer Name (optional)</label>
                    <input type="text" name="customer_name">
                    <label>Paid via</label>
                    <select name="payment_method">
                        <option value="cash">Cash</option>
                        <option value="gcash">GCash</option>
                        <option value="maya">Maya</option>
                    </select>
                    <div id="coRef">
                        <label>Reference Number</label>
                        <input type="text" name="payment_reference">
                    </div>
                    <div id="coTender">
                        <label>Amount Received</label>
                        <input type="number" name="amount_received" min="0" step="0.01" placeholder="0.00">
                        <div class="quick">
                            <button type="button" data-amt="exact">Exact</button>
                            <button type="button" data-amt="50">&#8369;50</button>
                            <button type="button" data-amt="100">&#8369;100</button>
                            <button type="button" data-amt="500">&#8369;500</button>
                            <button type="button" data-amt="1000">&#8369;1,000</button>
                        </div>
                    </div>
                </div>
                <div id="coCredit">
                    <label>Select Debtor</label>
                    <select name="debtor_id"><option value="">Loading...</option></select>
                </div>
            </div>
        </div>
        <div class="card">
            <h3>Order Summary</h3>
            <div class="row"><span>Subtotal</span><b data-total></b></div>
            <div class="row"><span>Discount</span><b>&#8369;0.00</b></div>
            <div class="row"><span>Total Amount</span><span class="big" data-total></span></div>
            <div class="row"><span>Amount Received</span><b id="coReceived"></b></div>
            <div class="row"><span>Change</span><b id="coChange"></b></div>
            <button type="submit" class="done">Complete Transaction</button>
            <button type="button" class="back" data-close>Back to Sale</button>
        </div>
    </div>
</form>
</div>

<script>
(function () {
    var modal = document.getElementById('coModal');
    var form  = modal.querySelector('form');
    var btn   = document.getElementById('checkoutBtn');
    var qtyEl = document.getElementById('cartQty');
    var ok    = document.getElementById('coSuccess');
    var old   = {!! json_encode((object) session()->getOldInput()) !!};
    var total = 0;
    var f = function (n) { return form.elements[n]; };
    var id = function (n) { return document.getElementById(n); };
    var peso = function (n) { return '\u20B1' + n.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
    if (ok) { document.querySelector('.app-content').prepend(ok); }

    // Itago ang Cart Summary kung walay sulod
    function toggleCart() {
        document.querySelector('.sell-layout').classList.toggle('empty-cart', !Number(qtyEl.textContent));
    }
    new MutationObserver(toggleCart).observe(qtyEl, { childList: true });
    toggleCart();

    function items() {
        var list = id('coItems'), count = 0;
        list.innerHTML = '';
        total = 0;
        document.querySelectorAll('.product.in-cart').forEach(function (c) {
            var parts = c.querySelector('.p-price').textContent.split('/');
            var price = Number(parts[0].replace(/[^0-9.]/g, ''));
            var qty = Number(c.querySelector('.qty-input').value);
            var row = document.createElement('div');
            row.className = 'row';
            row.innerHTML = '<div><b></b><small></small></div><b></b>';
            row.querySelector('div b').textContent = c.querySelector('.p-name').textContent;
            row.querySelector('small').textContent = qty + ' ' + (parts[1] || '').trim() + ' x ' + peso(price);
            row.lastChild.textContent = peso(price * qty);
            list.appendChild(row);
            total += price * qty;
            count++;
        });
        id('coCount').textContent = count + (count === 1 ? ' item' : ' items');
        form.querySelectorAll('[data-total]').forEach(function (e) { e.textContent = peso(total); });
    }

    function sync() {
        var credit = f('sale_type').value === 'credit';
        var method = f('payment_method').value;
        var online = !credit && method !== 'cash';
        var got = credit ? 0 : (online ? total : Number(f('amount_received').value));
        form.querySelectorAll('.type').forEach(function (t) { t.classList.toggle('on', t.dataset.type === f('sale_type').value); });
        id('coCash').classList.toggle('hide', credit);
        id('coCredit').classList.toggle('hide', !credit);
        id('coRef').classList.toggle('hide', !online);
        id('coTender').classList.toggle('hide', online);
        f('payment_reference').disabled = !online;
        f('payment_provider').value = online ? (method === 'gcash' ? 'GCash' : 'Maya') : '';
        id('coReceived').textContent = peso(got);
        id('coChange').textContent = peso(Math.max(0, got - total));
        form.querySelector('.done').disabled = !total || (credit ? !f('debtor_id').value : got < total - 0.001);
    }

    // Kuhaon ang listahan sa debtors gikan sa checkout page
    function debtors() {
        fetch(btn.href, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.text(); })
            .then(function (html) {
                var src = new DOMParser().parseFromString(html, 'text/html').getElementById('debtor_id');
                var sel = f('debtor_id');
                var keep = sel.value || old.debtor_id || '';
                if (!src) { sel.options[0].textContent = 'Could not load debtors'; return; }
                sel.innerHTML = src.innerHTML;
                sel.value = keep;
                sync();
            })
            .catch(function () { f('debtor_id').options[0].textContent = 'Could not load debtors'; });
    }

    function open() { items(); sync(); debtors(); modal.classList.add('open'); }
    function close() { modal.classList.remove('open'); }

    btn.addEventListener('click', function (e) { e.preventDefault(); open(); });
    modal.addEventListener('click', function (e) {
        if (e.target === modal || e.target.closest('[data-close]')) { close(); return; }
        var t = e.target.closest('[data-type]');
        if (t) { f('sale_type').value = t.dataset.type; }
        var a = e.target.closest('[data-amt]');
        if (a) { f('amount_received').value = a.dataset.amt === 'exact' ? total.toFixed(2) : a.dataset.amt; }
        if (t || a) { sync(); }
    });
    form.addEventListener('input', sync);
    form.addEventListener('change', sync);
    form.addEventListener('submit', function () { form.querySelector('.done').disabled = true; });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });

    ['sale_type', 'customer_name', 'payment_method', 'payment_reference', 'amount_received'].forEach(function (k) {
        if (old[k]) { f(k).value = old[k]; }
    });
    if (id('coErrors')) { open(); }
})();
</script>

<style id="coGold">
    #coModal form { background:#FBF9F3; box-shadow:0 25px 60px rgba(10,20,40,.35); }
    #coModal .head { background:linear-gradient(120deg,#172b4d,#27477d); border-bottom:4px solid #d9a928; z-index:2; }
    #coModal h2::before, #coModal h3::before, #coModal .type::before, #coModal #coItems .row::before, #coModal .done::before, #coModal .back::before { font-family:'Font Awesome 6 Free'; font-weight:900; }
    #coModal h2::before { content:'\f543'; color:#f0c14b; margin-right:10px; }
    #coModal h3 { justify-content:flex-start; align-items:center; gap:8px; }
    #coModal h3::before { color:#d9a928; }
    #coModal .grid > div .card:nth-last-child(2) h3::before { content:'\f290'; }
    #coModal .grid > div .card:last-child h3::before { content:'\f555'; }
    #coModal .grid > .card h3::before { content:'\f571'; }
    #coModal .badge { margin-left:auto; background:#FBEBB8; color:#8a6410; font-weight:800; }
    #coModal .card { border-color:#EFE6CC; box-shadow:0 4px 14px rgba(20,43,74,.06); }
    #coModal .grid > .card { background:linear-gradient(160deg,#FFF8E5,#FBF1D3); border-color:#EAD9A5; }
    #coModal .grid > .card .row { border-bottom:1px dashed #E3D3A0; }
    #coModal .big, #coModal #coChange { color:#B8860B; }
    #coModal #coItems .row { align-items:center; border-bottom:1px solid #F3EEDC; }
    #coModal #coItems .row::before { content:'\f466'; width:36px; height:36px; border-radius:10px; background:#FBF1D3; color:#B8860B; display:grid; place-items:center; flex-shrink:0; }
    #coModal #coItems .row > div { margin-right:auto; }
    #coModal .type { display:grid; grid-template-columns:40px 1fr; column-gap:10px; align-content:start; }
    #coModal .type::before { grid-row:span 2; width:40px; height:40px; border-radius:10px; background:#1f3a68; color:#f0c14b; display:grid; place-items:center; }
    #coModal .type[data-type="cash"]::before { content:'\f0d6'; }
    #coModal .type[data-type="credit"]::before { content:'\f2b5'; }
    #coModal .type.on { border-color:#d9a928; background:#FFF6DA; box-shadow:0 0 0 3px rgba(217,169,40,.2); }
    #coModal input:focus, #coModal select:focus { outline:none; border-color:#d9a928; box-shadow:0 0 0 3px rgba(217,169,40,.2); }
    #coModal .quick button:hover { background:#d9a928; border-color:#d9a928; }
    #coModal .done { background:linear-gradient(135deg,#f0c14b,#d9a928); box-shadow:0 6px 16px rgba(217,169,40,.4); }
    #coModal .done:disabled { box-shadow:none; }
    #coModal .done::before { content:'\f058'; margin-right:8px; }
    #coModal .back::before { content:'\f060'; margin-right:8px; }
    #coModal .back:hover { border-color:#d9a928; }
</style>

<style id="coMore">
    /* Sell page */
    .page-title::after { content:''; display:block; width:56px; height:4px; margin-top:8px; border-radius:9px; background:linear-gradient(90deg,#d9a928,#f0c14b); }
    .stat { border-top:4px solid #d9a928; transition:transform .2s, box-shadow .2s; }
    .stat.warn { border-top-color:#d9534f; }
    .stat:hover { transform:translateY(-3px); box-shadow:0 12px 26px rgba(20,43,74,.12); }
    .stat-icon { width:40px; height:40px; background:linear-gradient(135deg,#1f3a68,#172b4d); color:#f0c14b; }
    .panel { border-color:#EFE6CC; }
    .product:hover { border-color:#d9a928; transform:translateY(-3px); box-shadow:0 12px 24px rgba(184,134,11,.16); }
    .p-icon { background:linear-gradient(135deg,#FFF4D0,#FBE7A6); color:#B8860B; }
    .add-btn { background:linear-gradient(135deg,#f0c14b,#d9a928); box-shadow:0 4px 10px rgba(217,169,40,.35); }
    .add-btn:disabled { box-shadow:none; }
    .chip.active { box-shadow:inset 0 -3px 0 #d9a928; }
    .search input:focus { border-color:#d9a928; box-shadow:0 0 0 3px rgba(217,169,40,.2); }
    .cart-panel { border-top:5px solid #d9a928; box-shadow:0 14px 30px rgba(184,134,11,.18); }
    .checkout-btn { background:linear-gradient(135deg,#27477d,#172b4d); box-shadow:0 8px 18px rgba(23,43,77,.3); }

    /* Checkout */
    #coModal { backdrop-filter:blur(5px); }
    #coModal.open form { animation:coPop .25s ease-out; }
    @keyframes coPop { from { opacity:0; transform:translateY(18px) scale(.97); } to { opacity:1; transform:none; } }
    #coModal #coTender { background:#FFFBEF; border:1px solid #EFE0AE; border-radius:12px; padding:14px; }
    #coModal input[name="amount_received"] { font-size:22px; font-weight:800; }
    #coModal .quick button { border-color:#EAD9A5; color:#8a6410; }
    #coModal .quick button:hover { color:#142b4a; }
    #coModal .grid > .card { position:sticky; top:90px; }

    @media (max-width:760px) { #coModal .grid > .card { position:static; } }
    @media (prefers-reduced-motion:reduce) { #coModal.open form { animation:none; } .stat, .product { transition:none; } }
</style>

<style id="coHero">
    .topbar { position:relative; overflow:hidden; padding:26px 28px; border-radius:20px; background:linear-gradient(120deg,#172b4d,#2b4d86); border-bottom:5px solid #d9a928; box-shadow:0 14px 30px rgba(23,43,77,.22); }
    .topbar::after { content:'\f07a'; font-family:'Font Awesome 6 Free'; font-weight:900; position:absolute; right:28px; top:50%; transform:translateY(-50%) rotate(-10deg); font-size:76px; color:rgba(240,193,75,.3); }
    .topbar .eyebrow { color:#f0c14b; }
    .topbar .page-title { color:#fff; }
    .topbar .page-subtitle { color:#D6DDE8; }

    .stat { background:linear-gradient(150deg,#fff 55%,#FFF5D6); }
    .stat.warn { background:linear-gradient(150deg,#fff 55%,#FDEDEC); }
    .stat .stat-value { font-size:32px; }

    .product { border-left:4px solid #d9a928; }
    .product.in-cart { background:linear-gradient(145deg,#FFF8E1,#FCEBB0); box-shadow:0 0 0 2px #d9a928; }
    .p-price { display:inline-block; background:#FFF4D0; color:#8a6410; padding:3px 9px; border-radius:99px; }
    .stepper button:not(.trash) { background:#172b4d; border-color:#172b4d; color:#f0c14b; }
    .panel-title::before, .cart-title::before { font-family:'Font Awesome 6 Free'; font-weight:900; color:#d9a928; margin-right:8px; }
    .panel-title::before { content:'\f468'; }
    .cart-title::before { content:'\f07a'; }
</style>

<div id="coRcpt" style="display:none; position:fixed; inset:0; z-index:280; background:rgba(20,43,74,.6); align-items:center; justify-content:center; padding:16px;">
    <div style="width:100%; max-width:520px; height:92vh; background:#fff; border-radius:18px; overflow:hidden; display:flex; flex-direction:column;">
        <div style="background:#172b4d; border-bottom:4px solid #d9a928; color:#fff; padding:12px 18px; display:flex; justify-content:space-between; align-items:center;">
            <b>Receipt</b>
            <button type="button" id="coRcptClose" aria-label="Close" style="border:0; background:none; color:#fff; font-size:24px; cursor:pointer;">&times;</button>
        </div>
        <iframe name="coFrame" id="coFrame" title="Receipt" style="flex:1; width:100%; border:0;"></iframe>
    </div>
</div>

<script id="coReceipt">
(function () {
    var modal = document.getElementById('coModal');
    var form  = modal.querySelector('form');
    var box   = document.getElementById('coRcpt');
    var frame = document.getElementById('coFrame');
    var sell  = "{{ url('/sell') }}";
    var sent  = false;
    function back() { window.location.replace(sell); }

    // Ang resulta sa Complete Transaction moadto sa sulod sa modal
    form.target = 'coFrame';
    form.addEventListener('submit', function () { sent = true; });
    document.getElementById('coRcptClose').addEventListener('click', back);

    frame.addEventListener('load', function () {
        if (!sent) return;
        var doc = frame.contentDocument;

        // Kung Sell page ang mibalik, naay error o human na
        if (doc.querySelector('.product')) {
            var err = doc.getElementById('coErrors');
            if (!err) { back(); return; }
            sent = false;
            box.style.display = 'none';
            var old = document.getElementById('coErrors');
            if (old) { old.remove(); }
            form.querySelector('.grid > div').prepend(document.importNode(err, true));
            form.querySelector('.done').disabled = false;
            return;
        }

        modal.classList.remove('open');
        box.style.display = 'flex';
        doc.querySelectorAll('a').forEach(function (a) {
            if (a.textContent.indexOf('Back to Sell') > -1) {
                a.addEventListener('click', function (e) { e.preventDefault(); back(); });
            }
        });
    });
})();
</script>
<!--/coReceipt-->