<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Tools | Track&Tally</title>
    <style>* { margin:0; padding:0; box-sizing:border-box; } body { font-family:Inter,Arial,sans-serif; background:#F7F5EF; color:#27364B; }</style>
    {{-- Sidebar removed: partials.sidebar-styles and partials.sidebar are no longer included --}}
    <style>
        .app-content { max-width:1200px; margin:0 auto; padding:28px 24px; }

        .hero { background:#1f3a68; color:#fff; padding:24px; border-radius:18px; border-bottom:5px solid #d9a928; margin-bottom:18px; }
        .hero h1 { margin-top:12px; }

        /* Back to Inventory button */
        .back-link {
            display:inline-flex; align-items:center; gap:8px;
            padding:8px 18px; color:#f0c14b; font-size:13px; font-weight:700; text-decoration:none;
            background:rgba(240,193,75,.12); border:1.5px solid rgba(240,193,75,.7); border-radius:999px;
            box-shadow:0 4px 12px rgba(0,0,0,.2);
            transition:transform .15s ease, background .2s ease, box-shadow .2s ease, color .2s ease;
        }
        .back-link .arrow { display:inline-block; transition:transform .2s ease; }
        .back-link:hover {
            color:#172b4d; background:linear-gradient(135deg,#f5c542,#d9a31e);
            box-shadow:0 8px 20px rgba(245,197,66,.45); transform:translateY(-2px);
        }
        .back-link:hover .arrow { transform:translateX(-5px); }
        .back-link:active { transform:translateY(1px); }

        .card { background:#fff; border:1px solid #EAD9A5; border-radius:14px; padding:18px; overflow-x:auto; }
        table { width:100%; border-collapse:collapse; font-size:13px; } th, td { padding:8px; text-align:left; border-bottom:1px solid #eee; }
        input { width:100%; padding:9px; border:1px solid #dce1e8; border-radius:8px; transition:border-color .15s ease, box-shadow .15s ease; }
        input:focus { outline:none; border-color:#d9a31e; box-shadow:0 0 0 3px rgba(217,163,30,.25); }

        /* Buttons */
        button {
            display:inline-flex; align-items:center; gap:8px;
            border:0; color:#172b4d; font-weight:800; letter-spacing:.3px;
            padding:12px 24px; border-radius:12px; cursor:pointer; margin-top:12px;
            background:linear-gradient(135deg,#f5c542 0%,#d9a31e 100%);
            box-shadow:0 4px 0 #b3830f, 0 10px 20px rgba(217,163,30,.35);
            transition:transform .15s ease, box-shadow .15s ease, filter .15s ease;
        }
        button:hover { transform:translateY(-2px); filter:brightness(1.06); box-shadow:0 6px 0 #b3830f, 0 14px 26px rgba(217,163,30,.45); }
        button:active { transform:translateY(3px); box-shadow:0 1px 0 #b3830f, 0 3px 8px rgba(217,163,30,.3); }
        button:focus-visible { outline:3px solid #1f3a68; outline-offset:3px; }
        button.btn-light { background:#fff; border:1.5px solid rgba(217,163,30,.6); box-shadow:0 3px 10px rgba(31,58,104,.08); }
        button.btn-light:hover { background:#fff8e1; box-shadow:0 8px 18px rgba(217,163,30,.25); }

        .ok { background:#EAF6EF; color:#1e7a46; padding:12px; border-radius:10px; margin-bottom:12px; }
    </style>
</head>
<body>
<main class="app-content">
    @php $titles = ['bulk-add' => 'Bulk Add Products', 'restock' => 'Bulk Restock', 'import' => 'Import CSV', 'history' => 'Stock History', 'categories' => 'Manage Categories']; @endphp
    <div class="hero"><a class="back-link" href="{{ route('inventory.index') }}"><span class="arrow">&larr;</span> Back to Inventory</a><h1>{{ $titles[$page] }}</h1></div>
    @if(session('success'))<div class="ok">{{ session('success') }}</div>@endif
    @foreach($errors->all() as $e)<div class="ok">{{ $e }}</div>@endforeach
    <div class="card">
    @if($page === 'bulk-add')
        <form method="POST" action="{{ route('tools.bulk') }}">@csrf
            <table><thead><tr><th>Product</th><th>Category</th><th>Quantity</th><th>Price</th></tr></thead>
            <tbody id="rows">@for($i = 0; $i < 5; $i++)<tr>
                <td><input name="rows[{{ $i }}][name]"></td><td><input name="rows[{{ $i }}][category]"></td>
                <td><input type="number" step="0.01" min="0" name="rows[{{ $i }}][quantity]"></td>
                <td><input type="number" step="0.01" min="0" name="rows[{{ $i }}][price]"></td></tr>@endfor</tbody></table>
            <button type="button" id="more" class="btn-light">+ Add Row</button> <button>Save Products</button>
        </form>
        <script>
            var n = 5;
            document.getElementById('more').onclick = function () {
                var body = document.getElementById('rows');
                var row = body.rows[0].cloneNode(true);
                row.querySelectorAll('input').forEach(function (i) { i.value = ''; i.name = i.name.replace(/\[\d+\]/, '[' + n + ']'); });
                body.appendChild(row); n++;
            };
        </script>
    @elseif($page === 'restock')
        <form method="POST" action="{{ route('tools.restock') }}">@csrf
            <table><tr><th>Product</th><th>Current Stock</th><th>Add Quantity</th></tr>
            @forelse($products as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->stock_quantity + 0 }}</td>
                <td><input type="number" step="0.01" min="0" name="qty[{{ $p->id }}]"></td></tr>
            @empty<tr><td colspan="3">No products yet.</td></tr>@endforelse</table>
            <button>Save Restock</button>
        </form>
    @elseif($page === 'import')
        <p>CSV columns, first row is the header: <b>name, category, quantity, price</b>. In Excel use Save As &gt; CSV.</p><br>
        <form method="POST" action="{{ route('tools.import') }}" enctype="multipart/form-data">@csrf
            <input type="file" name="csv" accept=".csv" required><button>Import</button>
        </form>
    @elseif($page === 'categories')
        @forelse($products->pluck('category')->filter()->unique() as $c)
            <form method="POST" action="{{ route('tools.category') }}" style="display:flex; gap:10px; margin-bottom:8px;">@csrf
                <input type="hidden" name="old" value="{{ $c }}"><input name="new" value="{{ $c }}" required><button style="margin:0">Rename</button>
            </form>
        @empty<p>No categories yet.</p>@endforelse
    @else
        <table><tr><th>Date</th><th>Product</th><th>Added</th><th>Source</th></tr>
        @forelse($history as $h)<tr><td>{{ $h->created_at }}</td><td>{{ $h->product_name }}</td><td>+{{ $h->quantity + 0 }}</td><td>{{ $h->source }}</td></tr>
        @empty<tr><td colspan="4">No stock history yet.</td></tr>@endforelse</table>
    @endif
    </div>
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
/* table-align */
table th, table td{text-align:left!important;vertical-align:middle!important;padding-left:18px!important;padding-right:18px!important}
table th > *, table td > *{text-align:left!important;justify-content:flex-start!important;margin-left:0!important;margin-right:0!important}
</style>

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
        if (['SCRIPT', 'STYLE', 'I', 'svg'].includes(e.tagName)) return;
        const hasText = [...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim());
        if (hasText && parseFloat(getComputedStyle(e).fontSize) < 14) e.style.setProperty('font-size', '14px', 'important');
    });
    grow();
    setTimeout(grow, 800);
});
</script>
</body>
</html>