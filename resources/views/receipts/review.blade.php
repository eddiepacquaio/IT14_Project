<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Scanned Items | Track&Tally</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:Inter,Arial,sans-serif; background:#F7F5EF; color:#27364B; }
    </style>
    @include('partials.sidebar-styles')
    <style>
        .hero { background:#172b4d; color:#fff; padding:22px; border-radius:18px; border-bottom:5px solid #d9a928; margin-bottom:18px; }
        .item { background:#fff; border:1px solid #EAD9A5; border-left:5px solid #d9a928; border-radius:14px; padding:14px; margin-bottom:12px; }
        .fields { display:grid; grid-template-columns:repeat(auto-fit,minmax(130px,1fr)); gap:10px; }
        label { display:block; font-size:11px; font-weight:700; }
        input, select { width:100%; padding:9px; margin-top:4px; border:1px solid #dce1e8; border-radius:8px; }
        .foot { display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-top:10px; font-size:12px; }
        .del { border:0; background:#FDEDEC; color:#b42318; padding:8px 14px; border-radius:8px; font-weight:700; cursor:pointer; }
        .ask { max-width:340px; display:none; }
        .btn { display:inline-block; border:0; background:#d9a928; color:#172b4d; font-weight:800; padding:13px 22px; border-radius:11px; cursor:pointer; text-decoration:none; margin-right:8px; }
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="app-content">
    @php
        $existing = \Illuminate\Support\Facades\DB::table('products')
            ->where('user_id', auth()->id() ?? session('user_id'))
            ->get(['name', 'category', 'unit_price', 'stock_quantity']);
    @endphp

    <div class="hero"><h1>Review Scanned Items</h1><p>Check every line before saving. OCR can make mistakes.</p></div>

    <datalist id="cats">
        @foreach($existing->pluck('category')->filter()->unique() as $c)<option value="{{ $c }}">@endforeach
    </datalist>

    <form method="POST" action="{{ action([\App\Http\Controllers\ReceiptScannerController::class, 'import']) }}">
        @csrf
        <div id="list">
            @foreach($items as $i => $item)
                <div class="item">
                    <div class="fields">
                        <label>Product<input data-k="name" name="items[{{ $i }}][name]" value="{{ $item['name'] }}" required></label>
                        <label>Category<input data-k="category" name="items[{{ $i }}][category]" list="cats" value="Uncategorized" required></label>
                        <label>Quantity<input type="number" step="0.01" min="0.01" name="items[{{ $i }}][quantity]" value="{{ $item['quantity'] }}" required></label>
                        <label>Selling Price<input data-k="price" type="number" step="0.01" min="0" name="items[{{ $i }}][price]" value="{{ $item['price'] }}" required></label>
                        <label>Package Price<input type="number" step="0.01" min="0" name="items[{{ $i }}][package_price]" value="{{ $item['price'] }}" required></label>
                        <label>Pcs per Package<input type="number" step="0.01" min="0.01" name="items[{{ $i }}][per_pack]" value="1" required></label>
                    </div>
                    <div class="foot">
                        <span class="status"></span>
                        <select class="ask" name="items[{{ $i }}][action]">
                            <option value="">-- Choose what to do --</option>
                            <option value="update">Add stock and use the NEW price</option>
                            <option value="keep">Add stock and keep the OLD price</option>
                            <option value="new">Save as a new product</option>
                        </select>
                        <button type="button" class="del">Delete</button>
                    </div>
                </div>
            @endforeach
        </div>
        <p id="none" style="display:none; margin-bottom:12px;">No items. Scan a clearer photo.</p>
        <button type="submit" class="btn" id="save">Save to Inventory</button>
        <a class="btn" href="{{ route('receipt.index') }}">Scan Again</a>
    </form>
</main>
<script>
(function () {
    var existing = {!! json_encode($existing) !!};
    var list = document.getElementById('list');
    var norm = function (s) { return String(s || '').trim().toLowerCase(); };

    function check(row) {
        var get = function (k) { return row.querySelector('[data-k="' + k + '"]').value; };
        var found = existing.filter(function (p) { return norm(p.name) === norm(get('name')) && norm(p.category) === norm(get('category')); });
        var same = found.some(function (p) { return Math.abs(p.unit_price - get('price')) < 0.005; });
        var ask = row.querySelector('.ask');
        var differs = found.length > 0 && !same;
        ask.style.display = differs ? 'block' : 'none';
        ask.required = differs;
        ask.disabled = !differs;
        row.querySelector('.status').textContent = !found.length ? 'New product' :
            same ? 'Same product and price: quantity will be added' :
            'Price differs. Current price: ' + Number(found[0].unit_price).toFixed(2);
    }
    function empty() {
        var n = list.children.length;
        document.getElementById('none').style.display = n ? 'none' : 'block';
        document.getElementById('save').disabled = !n;
    }

    [].forEach.call(list.children, function (row) {
        var name = row.querySelector('[data-k="name"]').value;
        var hit = existing.filter(function (p) { return norm(p.name) === norm(name); })[0];
        if (hit && hit.category) { row.querySelector('[data-k="category"]').value = hit.category; }
        row.addEventListener('input', function (e) {
            if (e.target.dataset.k) { row.querySelector('.ask').value = ''; check(row); }
        });
        row.querySelector('.del').addEventListener('click', function () { row.remove(); empty(); });
        check(row);
    });
    empty();
})();
</script>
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