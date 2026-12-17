<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#172943">

<title>Inventory Tools | Track&Tally</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --navy:#172943;
    --navy2:#233d5d;
    --gold:#d5aa48;
    --gold-light:#fff5d9;
    --bg:#f4f6fa;
    --white:#fff;
    --text:#27364b;
    --muted:#8490a2;
    --border:#e7eaf0;
    --green:#238653;
    --red:#d94b4b;
}

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body {
    font-family:'Inter',sans-serif;
    background:var(--bg);
    color:var(--text);
    min-height:100vh;
}

button,input {
    font-family:inherit;
}

.app-content {
    width:100%;
    max-width:1250px;
    margin:auto;
    padding:35px 28px;
}

/* HERO */

.hero {
    position:relative;
    overflow:hidden;
    background:linear-gradient(135deg,#172943,#29466c);
    color:white;
    padding:30px;
    border-radius:20px;
    border-bottom:5px solid var(--gold);
    margin-bottom:25px;
    box-shadow:0 12px 30px rgba(23,41,67,.13);
}

.hero:after {
    content:"";
    position:absolute;
    width:230px;
    height:230px;
    right:-55px;
    top:-100px;
    border:35px solid rgba(255,255,255,.045);
    border-radius:50%;
}

.back-link {
    display:inline-flex;
    align-items:center;
    gap:9px;
    padding:10px 17px;
    color:#f0c14b;
    font-size:12px;
    font-weight:800;
    text-decoration:none;
    background:rgba(240,193,75,.12);
    border:1px solid rgba(240,193,75,.5);
    border-radius:50px;
    transition:.25s;
}

.back-link:hover {
    color:var(--navy);
    background:var(--gold);
    transform:translateY(-2px);
}

.hero-content {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-top:24px;
    position:relative;
    z-index:1;
}

.hero h1 {
    font-size:27px;
    font-weight:800;
    letter-spacing:-.8px;
    margin-bottom:9px;
}

.hero p {
    color:#d6dfed;
    font-size:13px;
    line-height:1.7;
}

.hero-icon {
    width:75px;
    height:75px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    font-size:29px;
    color:var(--gold);
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.15);
    border-radius:20px;
}

/* INFORMATION */

.section-label {
    display:flex;
    align-items:center;
    gap:9px;
    font-size:12px;
    font-weight:800;
    letter-spacing:1px;
    color:var(--navy);
    margin-bottom:14px;
}

.section-label i {
    color:var(--gold);
}

.card {
    background:var(--white);
    border:1px solid var(--border);
    border-radius:17px;
    padding:25px;
    box-shadow:0 5px 20px rgba(23,41,67,.045);
    overflow:hidden;
}

.card-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:22px;
    padding-bottom:17px;
    border-bottom:1px solid var(--border);
}

.card-header h2 {
    color:var(--navy);
    font-size:16px;
    font-weight:800;
}

.card-header p {
    color:var(--muted);
    font-size:11px;
    margin-top:5px;
}

.header-icon {
    width:45px;
    height:45px;
    border-radius:13px;
    background:var(--gold-light);
    color:#ae801b;
    display:grid;
    place-items:center;
    font-size:18px;
}

/* TABLE */

.table-wrap {
    width:100%;
    overflow-x:auto;
    border:1px solid var(--border);
    border-radius:12px;
}

table {
    width:100%;
    border-collapse:collapse;
    min-width:570px;
    font-size:12px;
}

thead {
    background:#f5f7fa;
}

th {
    color:#59677c;
    font-size:10px;
    text-transform:uppercase;
    letter-spacing:.7px;
    font-weight:800;
}

th,td {
    padding:15px 13px;
    text-align:left;
    border-bottom:1px solid #edf0f4;
}

tbody tr:last-child td {
    border-bottom:0;
}

tbody tr {
    transition:.2s;
}

tbody tr:hover {
    background:#fffaf0;
}

/* INPUTS */

input {
    width:100%;
    min-width:85px;
    padding:11px 12px;
    border:1px solid #dce2eb;
    border-radius:9px;
    outline:none;
    color:var(--text);
    background:#fff;
    font-size:12px;
    transition:.2s;
}

input:focus {
    border-color:var(--gold);
    box-shadow:0 0 0 3px rgba(213,170,72,.16);
}

input[type=file] {
    padding:15px;
    background:#f8f9fb;
    cursor:pointer;
}

/* BUTTONS */

.actions {
    display:flex;
    flex-wrap:wrap;
    gap:11px;
    margin-top:22px;
}

button {
    display:inline-flex;
    justify-content:center;
    align-items:center;
    gap:9px;
    padding:12px 20px;
    border:0;
    border-radius:10px;
    cursor:pointer;
    font-size:12px;
    font-weight:800;
    transition:.2s;
}

.btn-primary {
    background:linear-gradient(135deg,#f4c957,#d5aa48);
    color:#172943;
    box-shadow:0 4px 10px rgba(213,170,72,.2);
}

.btn-primary:hover {
    transform:translateY(-2px);
    box-shadow:0 7px 16px rgba(213,170,72,.3);
}

.btn-light {
    color:var(--navy);
    background:#fff;
    border:1px solid #e5d4a9;
}

.btn-light:hover {
    background:var(--gold-light);
    transform:translateY(-2px);
}

/* ALERTS */

.alert {
    display:flex;
    align-items:center;
    gap:12px;
    padding:15px 17px;
    border-radius:11px;
    margin-bottom:17px;
    font-size:12px;
    font-weight:600;
}

.ok {
    background:#eaf7ef;
    border:1px solid #c8ead5;
    color:#21804c;
}

.error {
    background:#fff0f0;
    border:1px solid #f3cccc;
    color:#c13f3f;
}

/* IMPORT */

.info-box {
    display:flex;
    align-items:flex-start;
    gap:13px;
    padding:17px;
    border:1px solid #eadba9;
    background:#fffaf0;
    border-radius:12px;
    margin-bottom:20px;
    font-size:12px;
    line-height:1.8;
    color:#665629;
}

.info-box i {
    color:#b88c28;
    font-size:19px;
    margin-top:2px;
}

/* CATEGORY */

.category-form {
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px;
    margin-bottom:10px;
    border:1px solid var(--border);
    border-radius:11px;
    background:#fff;
}

.category-form input {
    flex:1;
}

/* EMPTY STATE */

.empty {
    padding:35px 15px;
    text-align:center;
    color:var(--muted);
    font-size:12px;
}

.empty i {
    display:block;
    font-size:30px;
    color:#c4ccd7;
    margin-bottom:12px;
}

.empty strong {
    display:block;
    color:var(--navy);
    font-size:14px;
    margin-bottom:5px;
}

/* FOOTER */

.page-footer {
    text-align:center;
    color:#9aa4b2;
    font-size:10px;
    margin-top:25px;
}

/* RESPONSIVE */

@media(max-width:768px) {
    .app-content {
        padding:20px 15px;
    }

    .hero {
        padding:22px;
        border-radius:15px;
    }

    .hero h1 {
        font-size:22px;
    }

    .hero-icon {
        width:58px;
        height:58px;
        font-size:23px;
    }

    .card {
        padding:17px;
    }

    .card-header h2 {
        font-size:14px;
    }

    th,td {
        padding:12px 10px;
    }
}

@media(max-width:480px) {
    .app-content {
        padding:15px 11px;
    }

    .hero-content {
        align-items:flex-start;
    }

    .hero h1 {
        font-size:19px;
    }

    .hero p {
        font-size:11px;
    }

    .hero-icon {
        width:45px;
        height:45px;
        font-size:18px;
        border-radius:12px;
    }

    .card {
        padding:14px;
    }

    .card-header {
        align-items:flex-start;
    }

    .actions {
        flex-direction:column;
    }

    .actions button {
        width:100%;
    }

    .category-form {
        flex-wrap:wrap;
    }

    .category-form input {
        min-width:100%;
    }

    .category-form button {
        width:100%;
    }
}
</style>
</head>

<body>

<main class="app-content">

@php
$titles = [
    'bulk-add' => 'Bulk Add Products',
    'restock' => 'Bulk Restock',
    'import' => 'Import CSV',
    'history' => 'Stock History',
    'categories' => 'Manage Categories'
];

$descriptions = [
    'bulk-add' => 'Add multiple products to your inventory in one convenient form.',
    'restock' => 'Update product stock quantities quickly and efficiently.',
    'import' => 'Upload a CSV file to import multiple inventory records.',
    'history' => 'Review recorded stock additions and inventory updates.',
    'categories' => 'Organize and rename your existing product categories.'
];

$icons = [
    'bulk-add' => 'fa-layer-group',
    'restock' => 'fa-boxes-stacked',
    'import' => 'fa-file-csv',
    'history' => 'fa-clock-rotate-left',
    'categories' => 'fa-tags'
];
@endphp

<!-- HERO -->

<section class="hero">

    <a class="back-link" href="{{ route('inventory.index') }}">
        <i class="fas fa-arrow-left"></i>
        Back to Inventory
    </a>

    <div class="hero-content">
        <div>
            <h1>{{ $titles[$page] ?? 'Inventory Tools' }}</h1>
            <p>{{ $descriptions[$page] ?? 'Manage your inventory efficiently.' }}</p>
        </div>

        <div class="hero-icon">
            <i class="fas {{ $icons[$page] ?? 'fa-toolbox' }}"></i>
        </div>
    </div>

</section>

<!-- ALERTS -->

@if(session('success'))
<div class="alert ok">
    <i class="fas fa-circle-check"></i>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
    @foreach($errors->all() as $e)
    <div class="alert error">
        <i class="fas fa-circle-exclamation"></i>
        {{ $e }}
    </div>
    @endforeach
@endif

<div class="section-label">
    <i class="fas fa-sliders"></i>
    INVENTORY MANAGEMENT
</div>

<!-- MAIN CARD -->

<section class="card">

    <div class="card-header">
        <div>
            <h2>{{ $titles[$page] ?? 'Inventory Tools' }}</h2>
            <p>Track&Tally inventory management workspace</p>
        </div>

        <div class="header-icon">
            <i class="fas {{ $icons[$page] ?? 'fa-toolbox' }}"></i>
        </div>
    </div>

    @if($page === 'bulk-add')

        <form method="POST" action="{{ route('tools.bulk') }}">
            @csrf

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Price (₱)</th>
                        </tr>
                    </thead>

                    <tbody id="rows">
                    @for($i = 0; $i < 5; $i++)
                        <tr>
                            <td><input name="rows[{{ $i }}][name]" placeholder="Product name"></td>
                            <td><input name="rows[{{ $i }}][category]" placeholder="Category"></td>
                            <td><input type="number" step="0.01" min="0" name="rows[{{ $i }}][quantity]" placeholder="0"></td>
                            <td><input type="number" step="0.01" min="0" name="rows[{{ $i }}][price]" placeholder="0.00"></td>
                        </tr>
                    @endfor
                    </tbody>
                </table>
            </div>

            <div class="actions">
                <button type="button" id="more" class="btn-light">
                    <i class="fas fa-plus"></i> Add Another Row
                </button>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Save Products
                </button>
            </div>
        </form>

        <script>
        let n = 5;

        document.getElementById('more').addEventListener('click', function () {
            const body = document.getElementById('rows');
            const row = body.rows[0].cloneNode(true);

            row.querySelectorAll('input').forEach(function (input) {
                input.value = '';
                input.name = input.name.replace(/\[\d+\]/, '[' + n + ']');
            });

            body.appendChild(row);
            n++;
        });
        </script>

    @elseif($page === 'restock')

        <form method="POST" action="{{ route('tools.restock') }}">
            @csrf

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Current Stock</th>
                            <th>Add Quantity</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($products as $p)
                        <tr>
                            <td><strong>{{ $p->name }}</strong></td>
                            <td>{{ $p->stock_quantity + 0 }}</td>
                            <td>
                                <input type="number" step="0.01" min="0"
                                    name="qty[{{ $p->id }}]"
                                    placeholder="Enter quantity">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty">
                                    <i class="fas fa-box-open"></i>
                                    <strong>No Products Found</strong>
                                    Add products to your inventory before restocking.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-boxes-stacked"></i> Save Restock
                </button>
            </div>
        </form>

    @elseif($page === 'import')

        <div class="info-box">
            <i class="fas fa-circle-info"></i>
            <div>
                <strong>CSV File Requirements</strong><br>
                Your first row must contain these column headers:
                <strong>name, category, quantity, price</strong>.<br>
                In Excel, select Save As and choose CSV format.
            </div>
        </div>

        <form method="POST" action="{{ route('tools.import') }}" enctype="multipart/form-data">
            @csrf

            <label style="display:block;font-size:12px;font-weight:800;margin-bottom:10px;color:#27364b;">
                SELECT CSV FILE
            </label>

            <input type="file" name="csv" accept=".csv" required>

            <div class="actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-file-import"></i> Import Products
                </button>
            </div>
        </form>

    @elseif($page === 'categories')

        @forelse($products->pluck('category')->filter()->unique() as $c)

            <form method="POST" action="{{ route('tools.category') }}" class="category-form">
                @csrf

                <div style="color:#d5aa48;font-size:17px;">
                    <i class="fas fa-tag"></i>
                </div>

                <input type="hidden" name="old" value="{{ $c }}">

                <input name="new" value="{{ $c }}" required>

                <button type="submit" class="btn-primary" style="margin:0;">
                    <i class="fas fa-pen"></i> Rename
                </button>
            </form>

        @empty

            <div class="empty">
                <i class="fas fa-tags"></i>
                <strong>No Categories Yet</strong>
                Product categories will appear here once products are added.
            </div>

        @endforelse

    @else

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Added Quantity</th>
                        <th>Source</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($history as $h)
                    <tr>
                        <td>{{ $h->created_at }}</td>
                        <td><strong>{{ $h->product_name }}</strong></td>
                        <td style="color:#238653;font-weight:800;">
                            +{{ $h->quantity + 0 }}
                        </td>
                        <td>{{ $h->source }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty">
                                <i class="fas fa-clock"></i>
                                <strong>No Stock History</strong>
                                Your inventory updates will appear here.
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    @endif

</section>

<footer class="page-footer">
    Track&Tally Inventory Management &bull; Manage your stock efficiently.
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