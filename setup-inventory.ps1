<#
 TRACK&TALLY - INVENTORY SETUP (usa ka script para sa tanan)

 UNSA ANG HIMUON:
   1. Maghimo sa 4 ka bag-ong page: Bulk Restock, Import CSV/Excel, Stock History, Manage Categories
      (+ layout, 4 ka controller, helper, StockMovement model ug migration).
   2. I-patch ang resources/views/inventory/index.blade.php aron mura na sa photo:
        - Bulk Add Products button sa taas
        - "Inventory Browser" + Manage Categories button
        - Bulk Restock / Import CSV-Excel / Stock History nga mga card
        - "All Products (N)" dropdown nga puli sa filter buttons
        - "Products" panel title
      Walay gitangtang nga code. Ang daan nga filter buttons gitagoan lang (CSS), dili na-delete.
   3. Idugang ang routes sa routes/web.php.

 UNSAA I-RUN:
   Abri ang PowerShell sa ROOT folder sa imong Laravel project (diin naa ang "artisan"):

       powershell -ExecutionPolicy Bypass -File .\setup-inventory.ps1

   Kung naa sa lain nga folder ang script:

       powershell -ExecutionPolicy Bypass -File C:\path\setup-inventory.ps1 -ProjectRoot C:\path\to\project

   Options:
       -SkipRoutes   dili usbon ang routes/web.php
       -Force        i-overwrite ang mga file nga naa na (default: i-skip)

 Naay backup (.bak-petsa) sa matag daan nga file nga usbon. Luwas i-run balik.
#>

param(
    [string]$ProjectRoot = (Get-Location).Path,
    [switch]$SkipRoutes,
    [switch]$Force
)

$ErrorActionPreference = 'Stop'
$utf8NoBom = New-Object System.Text.UTF8Encoding($false)
$ord = [System.StringComparison]::Ordinal

function Read-Text([string]$path)  { [System.IO.File]::ReadAllText($path, [System.Text.Encoding]::UTF8) }
function Write-Text([string]$path, [string]$text) { [System.IO.File]::WriteAllText($path, $text, $utf8NoBom) }

function New-Backup([string]$path) {
    $bak = "$path.bak-" + (Get-Date -Format 'yyyyMMdd-HHmmss')
    Copy-Item -LiteralPath $path -Destination $bak
    Write-Host "  Backup: $bak" -ForegroundColor DarkGray
}

function Put-ProjectFile([string]$relativePath, [string]$content) {
    $full = Join-Path $ProjectRoot $relativePath
    $dir  = Split-Path -Path $full -Parent
    if (-not (Test-Path -LiteralPath $dir)) { New-Item -ItemType Directory -Path $dir -Force | Out-Null }

    if ((Test-Path -LiteralPath $full) -and (-not $Force)) {
        Write-Host "  Naa na, gi-skip: $relativePath" -ForegroundColor Yellow
        return
    }
    if (Test-Path -LiteralPath $full) { New-Backup $full }

    Write-Text $full ($content + "`n")
    Write-Host "  Nahimo: $relativePath" -ForegroundColor Green
}

if (-not (Test-Path -LiteralPath (Join-Path $ProjectRoot 'artisan'))) {
    throw "Wala makita ang 'artisan' sa $ProjectRoot. I-run ang script sa root folder sa Laravel project, o gamita ang -ProjectRoot."
}

# ===========================================================================
# STEP 1 - NEW FILES
# ===========================================================================

Write-Host ""
Write-Host "[1/3] Naghimo sa mga bag-ong files..." -ForegroundColor Cyan

$file0 = @'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventory') | Track&Tally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root{--navy:#172B4D;--navy-light:#29456F;--gold:#D9A928;--gold-light:#F0C75E;--gold-soft:#FBF5E5;--cream:#F5F3ED;--text:#27364B;--muted:#8993A3;--border:#E8E9EC;--green:#218653;--red:#D94B45;--orange:#DC8B28;--shadow:0 8px 30px rgba(23,43,77,.06)}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:Inter,sans-serif;background:var(--cream);color:var(--text);min-height:100vh}
        a{text-decoration:none;color:inherit}
        button,input,select,textarea{font-family:inherit}

        /* sidebar (same as other pages) */
        .sidebar{position:fixed;top:0;left:0;width:245px;height:100vh;padding:25px 14px;background:var(--navy);color:#fff;display:flex;flex-direction:column;z-index:1000;overflow-y:auto;transition:transform .3s ease}
        .brand{display:flex;align-items:center;gap:12px;padding:0 12px 34px}
        .brand img{width:43px;height:43px;object-fit:contain;border-radius:10px;background:#fff;padding:3px}
        .brand-name{font-size:19px;font-weight:900;letter-spacing:-.7px;color:#fff}
        .brand-name span{color:var(--gold-light)}
        .menu-label{color:#9AABC2;font-size:10px;font-weight:800;letter-spacing:1.5px;padding:0 14px;margin:8px 0 13px}
        .nav-menu{display:flex;flex-direction:column;gap:5px}
        .nav-link{display:flex;align-items:center;gap:14px;min-height:47px;padding:12px 14px;color:#D3DCE9;border-radius:11px;border-left:3px solid transparent;font-size:12px;font-weight:600;transition:.2s ease}
        .nav-link i{width:19px;text-align:center;font-size:14px}
        .nav-link:hover{background:rgba(255,255,255,.08);color:#fff}
        .nav-link.active{background:#344A69;border-left-color:var(--gold);color:#fff;font-weight:800}
        .nav-link.active i{color:var(--gold-light)}
        .sidebar-bottom{margin-top:auto}
        .sidebar-profile{display:flex;align-items:center;gap:11px;padding:23px 10px 17px;border-top:1px solid rgba(255,255,255,.1)}
        .avatar{width:38px;height:38px;min-width:38px;display:grid;place-items:center;border-radius:11px;background:var(--gold);color:var(--navy);font-size:15px;font-weight:900}
        .profile-info strong{display:block;color:#fff;font-size:11px;font-weight:800}
        .profile-info small{display:block;color:#A9B8CC;font-size:10px;margin-top:4px}
        .logout-button{width:100%;min-height:42px;display:flex;justify-content:center;align-items:center;gap:10px;border:0;border-radius:11px;background:#2B4161;color:#fff;font-size:11px;font-weight:800;cursor:pointer}
        .mobile-menu-button{display:none;position:fixed;top:15px;left:15px;z-index:1100;width:43px;height:43px;border:0;border-radius:11px;background:var(--navy);color:#fff;font-size:17px;cursor:pointer}
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(10,20,35,.5);z-index:900}
        .sidebar-overlay.show{display:block}

        /* main */
        .main{width:calc(100% - 245px);max-width:1600px;margin-left:245px;padding:34px 40px 55px;min-height:100vh}
        .topbar{display:flex;justify-content:flex-end;align-items:center;gap:12px;margin-bottom:28px;flex-wrap:wrap}
        .date-display{display:flex;align-items:center;gap:9px;background:#fff;border:1px solid var(--border);border-radius:11px;padding:12px 15px;font-size:11px;font-weight:700;color:var(--navy)}
        .date-display i{color:var(--gold)}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:13px 19px;border:none;border-radius:10px;font-size:12px;font-weight:800;cursor:pointer;transition:.25s}
        .btn-primary{background:var(--gold);color:var(--navy);box-shadow:0 5px 15px rgba(217,169,40,.22)}
        .btn-primary:hover{background:#e8b83c;transform:translateY(-3px)}
        .btn-dark{background:var(--navy);color:#fff}
        .btn-dark:hover{background:var(--navy-light);transform:translateY(-2px)}
        .btn-light{background:#fff;border:1px solid var(--border);color:var(--navy)}
        .btn-light:hover{background:#f1f2f5}
        .btn-danger{background:#fff0f0;border:1px solid #f2cece;color:var(--red)}
        .btn-sm{padding:9px 13px;font-size:11px}

        .alert{padding:14px 17px;border-radius:11px;margin-bottom:22px;font-size:12px;font-weight:600;display:flex;align-items:center;gap:10px}
        .alert-success{color:#126b49;background:#e7f7ef;border:1px solid #c8ebd9}
        .alert-error{color:#a92e2e;background:#fff0f0;border:1px solid #f2cece}

        .inventory-intro{position:relative;overflow:hidden;display:flex;justify-content:space-between;align-items:center;gap:20px;padding:25px 28px;margin-bottom:25px;border-radius:16px;background:linear-gradient(115deg,#192e50,#304b70);color:#fff;box-shadow:0 10px 25px rgba(25,46,80,.12)}
        .intro-label{display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,.11);color:#f7d77c;padding:7px 11px;border-radius:20px;font-size:9px;font-weight:800;letter-spacing:1px;margin-bottom:12px}
        .intro-content h2{font-size:21px;font-weight:900;letter-spacing:-.5px;margin-bottom:7px}
        .intro-content p{font-size:11px;color:#c8d4e4;line-height:1.7}
        .intro-decoration{width:75px;height:75px;border-radius:21px;background:rgba(217,169,40,.17);border:1px solid rgba(217,169,40,.35);display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:32px;transform:rotate(5deg)}

        .panel{background:#fff;border:1px solid var(--border);border-radius:17px;box-shadow:var(--shadow);overflow:hidden;margin-bottom:24px}
        .panel-header{padding:22px 26px;display:flex;justify-content:space-between;align-items:center;gap:18px;border-bottom:1px solid var(--border);flex-wrap:wrap}
        .panel-title h2{color:var(--navy);font-size:17px;font-weight:900;display:flex;align-items:center;gap:9px}
        .panel-title h2 i{color:var(--gold)}
        .panel-title p{color:var(--muted);font-size:10px;margin-top:7px}
        .panel-body{padding:22px 26px}
        .panel-footer{padding:16px 24px;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;background:#fcfcfd;border-top:1px solid var(--border)}

        .table-wrapper{width:100%;overflow-x:auto}
        table.data{width:100%;border-collapse:collapse;min-width:700px}
        table.data th{padding:14px 16px;text-align:left;color:#929baa;font-size:9px;font-weight:800;letter-spacing:.7px;text-transform:uppercase;border-bottom:1px solid var(--border);background:#fafbfc;white-space:nowrap}
        table.data td{padding:12px 16px;border-bottom:1px solid #f0f1f4;font-size:11px;vertical-align:middle}
        table.data tbody tr:hover{background:#fffdf7}

        .field label{display:block;font-size:9px;font-weight:800;color:#929baa;letter-spacing:.7px;margin-bottom:6px;text-transform:uppercase}
        .input,.field input,.field select,.field textarea,table.data input,table.data select{width:100%;height:40px;border:1px solid var(--border);border-radius:9px;padding:0 12px;font-size:11px;color:var(--text);background:#fcfcfd;outline:none;transition:.2s}
        .input:focus,.field input:focus,.field select:focus,table.data input:focus,table.data select:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(217,169,40,.1);background:#fff}
        .pill{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:20px;font-size:9px;font-weight:800}
        .pill.green{color:var(--green);background:#e9f7f0}
        .pill.red{color:var(--red);background:#fff0f0}
        .pill.orange{color:var(--orange);background:#fff4e5}
        .pill.gray{color:#647084;background:#f1f3f7}
        .muted{color:var(--muted)}
        .help{font-size:10px;color:var(--muted);line-height:1.7}
        .empty{padding:50px 20px;text-align:center;color:var(--muted);font-size:12px}

        @media(max-width:760px){
            .sidebar{transform:translateX(-100%)}.sidebar.open{transform:translateX(0)}
            .mobile-menu-button{display:flex;justify-content:center;align-items:center}
            .main{width:100%;margin-left:0;padding:75px 15px 35px}
            .date-display{display:none}
        }
        @yield('extra-css')
    </style>
    @include('partials.sidebar-styles')
</head>
<body>
<div class="app">
    <button class="mobile-menu-button" id="mobileMenuButton" type="button" aria-label="Open navigation"><i class="fa-solid fa-bars"></i></button>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @include('partials.sidebar')

    <main class="main">
        @hasSection('topbar')
            <header class="topbar">
                <div class="date-display"><i class="far fa-calendar"></i> {{ now()->format('F d, Y') }}</div>
                @yield('topbar')
            </header>
        @else
            <header class="topbar">
                <a href="{{ route('inventory.index') }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Back to Inventory</a>
                <div class="date-display"><i class="far fa-calendar"></i> {{ now()->format('F d, Y') }}</div>
            </header>
        @endif

        @if(session('success'))<div class="alert alert-success"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> {{ session('error') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i>
                <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    document.getElementById('mobileMenuButton')?.addEventListener('click', () => {
        sidebar?.classList.toggle('open'); overlay.classList.toggle('show');
    });
    overlay?.addEventListener('click', () => { sidebar?.classList.remove('open'); overlay.classList.remove('show'); });
</script>
@stack('scripts')
</body>
</html>
'@
Put-ProjectFile 'resources\views\inventory\layout.blade.php' $file0

$file1 = @'
@extends('inventory.layout')

@section('title', 'Bulk Restock')

@section('content')
<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2><i class="fas fa-boxes-stacked"></i> Bulk Restock</h2>
            <p>Enter the quantity received for each product. Leave blank to skip.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <div class="search-box" style="position:relative">
                <i class="fas fa-search" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#9aa3b1;font-size:12px"></i>
                <input type="text" id="filter" class="input" style="padding-left:36px;width:240px" placeholder="Filter products...">
            </div>
            <button type="button" class="btn btn-light" onclick="fillLow()"><i class="fas fa-wand-magic-sparkles" style="color:var(--gold)"></i> Fill Low / Out</button>
        </div>
    </div>

    <form action="{{ route('restock.store') }}" method="POST">
        @csrf
        <div class="field" style="padding:18px 26px 0;max-width:520px">
            <label>Note (optional)</label>
            <input type="text" name="note" placeholder="e.g. Delivery from supplier, Dec 17">
        </div>

        <div class="table-wrapper" style="margin-top:14px">
            <table class="data">
                <thead>
                    <tr><th>Product</th><th>Category</th><th>Current Stock</th><th>Status</th><th style="width:170px">Add Quantity</th></tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                        @php
                            $stock = (float) $p->stock_quantity;
                            $thr = (float) $p->low_stock_threshold;
                            $st = $stock <= 0 ? 'out' : ($stock <= $thr ? 'low' : 'in');
                        @endphp
                        <tr class="rrow" data-name="{{ strtolower($p->name.' '.$p->category) }}" data-status="{{ $st }}" data-thr="{{ $thr }}" data-stock="{{ $stock }}">
                            <td><strong style="color:var(--navy)">{{ $p->name }}</strong></td>
                            <td><span class="pill gray">{{ $p->category ?: 'Uncategorized' }}</span></td>
                            <td><strong>{{ rtrim(rtrim(number_format($stock, 2), '0'), '.') }}</strong> <span class="muted">{{ $p->unit }}</span></td>
                            <td>
                                @if($st === 'out')<span class="pill red">Out of Stock</span>
                                @elseif($st === 'low')<span class="pill orange">Low Stock</span>
                                @else<span class="pill green">In Stock</span>@endif
                            </td>
                            <td><input type="number" step="0.01" min="0" name="qty[{{ $p->id }}]" class="qty" placeholder="0"></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty">No products yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="panel-footer">
            <span class="help" id="summary">0 products to restock</span>
            <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Apply Restock</button>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const rows = document.querySelectorAll('.rrow');
    const summary = document.getElementById('summary');

    function updateSummary() {
        const n = [...document.querySelectorAll('.qty')].filter(i => parseFloat(i.value) > 0).length;
        summary.textContent = n + ' product' + (n === 1 ? '' : 's') + ' to restock';
    }
    document.querySelectorAll('.qty').forEach(i => i.addEventListener('input', updateSummary));

    document.getElementById('filter').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        rows.forEach(r => r.style.display = r.dataset.name.includes(q) ? '' : 'none');
    });

    function fillLow() {
        const qty = parseFloat(prompt('Quantity to add to each Low / Out of Stock product:', '10'));
        if (!qty || qty <= 0) return;
        rows.forEach(r => { if (r.dataset.status !== 'in') r.querySelector('.qty').value = qty; });
        updateSummary();
    }
</script>
@endpush
'@
Put-ProjectFile 'resources\views\inventory\bulk-restock.blade.php' $file1

$file2 = @'
@extends('inventory.layout')

@section('title', 'Import Products')

@section('extra-css')
    .drop{border:2px dashed #e4d5aa;border-radius:14px;background:var(--gold-soft);padding:34px 20px;text-align:center;cursor:pointer;transition:.2s}
    .drop:hover,.drop.over{background:#fff3d1;border-color:var(--gold)}
    .drop i{font-size:30px;color:#b98712;margin-bottom:10px}
    .drop strong{display:block;color:var(--navy);font-size:13px}
    .drop span{display:block;margin-top:6px;font-size:10px;color:var(--muted)}
    .cols{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px}
    .cols code{background:#f1f3f7;color:#647084;padding:5px 8px;border-radius:6px;font-size:10px;font-weight:700}
@endsection

@section('content')
<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2><i class="fas fa-file-import"></i> Import CSV / Excel</h2>
            <p>Upload a file to add or update many products at once.</p>
        </div>
        <a href="{{ route('import.template') }}" class="btn btn-light"><i class="fas fa-download"></i> Download Template</a>
    </div>

    <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="panel-body">
            <label class="drop" id="drop" for="file">
                <i class="fas fa-cloud-arrow-up"></i>
                <strong id="fileName">Click to choose a file or drag it here</strong>
                <span>.csv, .xlsx or .xls — max 5 MB</span>
                <input type="file" id="file" name="file" accept=".csv,.xlsx,.xls,.txt" style="display:none" required>
            </label>

            <div style="margin-top:22px">
                <div class="field" style="max-width:360px">
                    <label>If a product name already exists</label>
                    <select name="mode">
                        <option value="skip">Skip it</option>
                        <option value="update">Update its details (keep current stock)</option>
                        <option value="add_stock">Add the imported stock to current stock</option>
                    </select>
                </div>
            </div>

            <div style="margin-top:22px">
                <div class="help"><strong style="color:var(--navy)">Expected columns</strong> (first row must be the header; only <code>name</code> is required):</div>
                <div class="cols">
                    <code>name</code><code>category</code><code>unit</code><code>measurement_value</code>
                    <code>item_price</code><code>unit_price</code><code>stock_quantity</code><code>low_stock_threshold</code>
                </div>
            </div>
        </div>

        <div class="panel-footer">
            <span class="help">Excel files need the <code>phpoffice/phpspreadsheet</code> package. CSV works out of the box.</span>
            <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Import Products</button>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const file = document.getElementById('file');
    const drop = document.getElementById('drop');
    const label = document.getElementById('fileName');
    file.addEventListener('change', () => { if (file.files[0]) label.textContent = file.files[0].name; });
    ['dragenter','dragover'].forEach(e => drop.addEventListener(e, ev => { ev.preventDefault(); drop.classList.add('over'); }));
    ['dragleave','drop'].forEach(e => drop.addEventListener(e, ev => { ev.preventDefault(); drop.classList.remove('over'); }));
    drop.addEventListener('drop', ev => { file.files = ev.dataTransfer.files; file.dispatchEvent(new Event('change')); });
</script>
@endpush
'@
Put-ProjectFile 'resources\views\inventory\import.blade.php' $file2

$file3 = @'
@extends('inventory.layout')

@section('title', 'Stock History')

@section('content')
@php
    $types = [
        'add'     => ['Added',    'green',  'fa-plus'],
        'restock' => ['Restock',  'green',  'fa-boxes-stacked'],
        'import'  => ['Import',   'gray',   'fa-file-import'],
        'sale'    => ['Sale',     'orange', 'fa-cart-shopping'],
        'adjust'  => ['Adjusted', 'gray',   'fa-sliders'],
    ];
@endphp

<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2><i class="fas fa-clock-rotate-left"></i> Stock History</h2>
            <p>Every stock change recorded in your inventory.</p>
        </div>

        <form method="GET" action="{{ route('history.index') }}" style="display:flex;gap:10px;flex-wrap:wrap">
            <input type="text" name="search" class="input" style="width:220px" placeholder="Search product..." value="{{ request('search') }}">
            <select name="type" class="input" style="width:150px" onchange="this.form.submit()">
                <option value="">All types</option>
                @foreach($types as $key => $t)
                    <option value="{{ $key }}" @selected(request('type') === $key)>{{ $t[0] }}</option>
                @endforeach
            </select>
            <button class="btn btn-dark btn-sm" type="submit"><i class="fas fa-search"></i> Filter</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table class="data">
            <thead>
                <tr><th>Date</th><th>Product</th><th>Type</th><th>Change</th><th>Before</th><th>After</th><th>Note</th></tr>
            </thead>
            <tbody>
                @forelse($movements as $m)
                    @php $t = $types[$m->type] ?? [ucfirst($m->type), 'gray', 'fa-circle']; $q = (float) $m->quantity; @endphp
                    <tr>
                        <td style="white-space:nowrap">{{ $m->created_at->format('M d, Y') }}<br><span class="muted" style="font-size:9px">{{ $m->created_at->format('h:i A') }}</span></td>
                        <td><strong style="color:var(--navy)">{{ $m->product->name ?? 'Deleted product' }}</strong></td>
                        <td><span class="pill {{ $t[1] }}"><i class="fas {{ $t[2] }}"></i> {{ $t[0] }}</span></td>
                        <td><strong style="color:{{ $q >= 0 ? 'var(--green)' : 'var(--red)' }}">{{ $q >= 0 ? '+' : '' }}{{ rtrim(rtrim(number_format($q, 2), '0'), '.') }}</strong></td>
                        <td>{{ rtrim(rtrim(number_format((float) $m->stock_before, 2), '0'), '.') }}</td>
                        <td><strong>{{ rtrim(rtrim(number_format((float) $m->stock_after, 2), '0'), '.') }}</strong></td>
                        <td class="muted">{{ $m->note ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty"><i class="fas fa-clock-rotate-left" style="font-size:26px;color:#d6c48f;display:block;margin-bottom:10px"></i>No stock movements yet.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($movements->hasPages())
        <div class="panel-footer">{{ $movements->links() }}</div>
    @endif
</section>
@endsection
'@
Put-ProjectFile 'resources\views\inventory\stock-history.blade.php' $file3

$file4 = @'
@extends('inventory.layout')

@section('title', 'Manage Categories')

@section('content')
<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2><i class="fas fa-tags"></i> Manage Categories</h2>
            <p>Rename a category or merge it into another. Changes apply to every product in it.</p>
        </div>
    </div>

    <div class="panel-body" style="border-bottom:1px solid var(--border)">
        <form action="{{ route('categories.assign') }}" method="POST" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
            @csrf
            <div class="field" style="min-width:240px">
                <label>Move all "Uncategorized" products to</label>
                <input type="text" name="to" list="catlist" placeholder="Category name" required>
            </div>
            <button class="btn btn-dark" type="submit"><i class="fas fa-arrow-right"></i> Apply</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table class="data">
            <thead><tr><th>Category</th><th>Products</th><th style="width:360px">Rename / Merge into</th><th style="width:90px">Delete</th></tr></thead>
            <tbody>
                @forelse($categories as $c)
                    <tr>
                        <td><span class="pill gray"><i class="fas fa-tag"></i> {{ $c->category ?: 'Uncategorized' }}</span></td>
                        <td><strong>{{ $c->total }}</strong></td>
                        <td>
                            @if($c->category)
                                <form action="{{ route('categories.rename') }}" method="POST" style="display:flex;gap:8px">
                                    @csrf
                                    <input type="hidden" name="from" value="{{ $c->category }}">
                                    <input type="text" name="to" list="catlist" placeholder="New name" required>
                                    <button class="btn btn-primary btn-sm" type="submit">Save</button>
                                </form>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($c->category)
                                <form action="{{ route('categories.delete') }}" method="POST"
                                      onsubmit="return confirm('Remove this category? Its products become Uncategorized.');">
                                    @csrf
                                    <input type="hidden" name="category" value="{{ $c->category }}">
                                    <button class="btn btn-danger btn-sm" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty">No categories yet. Set a category on your products first.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <datalist id="catlist">
        @foreach($categories as $c)
            @if($c->category)<option value="{{ $c->category }}">@endif
        @endforeach
    </datalist>
</section>
@endsection
'@
Put-ProjectFile 'resources\views\inventory\categories.blade.php' $file4

$file5 = @'
<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Schema;

/**
 * Shared helpers for the inventory tool controllers.
 * Limits queries to the logged-in owner's products.
 * If your products are scoped differently (e.g. by session store id), edit ownerColumn()/ownerValue().
 */
trait ScopesInventory
{
    protected function ownerColumn(): ?string
    {
        $table = (new Product)->getTable();

        foreach (['user_id', 'store_id'] as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }

        return null;
    }

    protected function ownerValue(string $col)
    {
        $user = auth()->user();

        return $col === 'store_id'
            ? ($user->store_id ?? session('store_id'))
            : ($user->id ?? session('user_id'));
    }

    protected function products()
    {
        $q = Product::query();

        if ($col = $this->ownerColumn()) {
            $q->where($col, $this->ownerValue($col));
        }

        return $q;
    }

    protected function logMovement(Product $p, string $type, float $qty, float $before, float $after, ?string $note = null): void
    {
        StockMovement::create([
            'product_id'   => $p->id,
            'user_id'      => auth()->id(),
            'type'         => $type,
            'quantity'     => $qty,
            'stock_before' => $before,
            'stock_after'  => $after,
            'note'         => $note,
        ]);
    }
}
'@
Put-ProjectFile 'app\Http\Controllers\Concerns\ScopesInventory.php' $file5

$file6 = @'
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesInventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BulkRestockController extends Controller
{
    use ScopesInventory;

    public function index()
    {
        $products = $this->products()->orderBy('name')->get();

        return view('inventory.bulk-restock', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'qty'   => 'required|array',
            'qty.*' => 'nullable|numeric|min:0',
            'note'  => 'nullable|string|max:255',
        ]);

        $qtys = collect($request->input('qty'))->filter(fn ($q) => (float) $q > 0);

        if ($qtys->isEmpty()) {
            return back()->with('error', 'Enter a quantity for at least one product.');
        }

        $updated = 0;

        DB::transaction(function () use ($qtys, $request, &$updated) {
            $this->products()->whereIn('id', $qtys->keys())->lockForUpdate()->get()
                ->each(function (Product $p) use ($qtys, $request, &$updated) {
                    $add    = (float) $qtys[$p->id];
                    $before = (float) $p->stock_quantity;
                    $after  = $before + $add;

                    $p->update(['stock_quantity' => $after]);
                    $this->logMovement($p, 'restock', $add, $before, $after, $request->input('note'));
                    $updated++;
                });
        });

        return redirect()->route('inventory.index')->with('success', $updated . ' product(s) restocked.');
    }
}
'@
Put-ProjectFile 'app\Http\Controllers\BulkRestockController.php' $file6

$file7 = @'
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesInventory;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryImportController extends Controller
{
    use ScopesInventory;

    public function index()
    {
        return view('inventory.import');
    }

    public function template()
    {
        $csv = "name,category,unit,measurement_value,item_price,unit_price,stock_quantity,low_stock_threshold\n"
             . "Century Tuna 155g,Canned Goods,piece,1,38.00,0,24,5\n"
             . "Downy Fabric Soft,Household,pcs,1,12.00,0,40,10\n";

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="inventory-template.csv"',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:5120|mimes:csv,txt,xlsx,xls',
            'mode' => 'required|in:skip,update,add_stock',
        ]);

        $file = $request->file('file');
        $ext  = strtolower($file->getClientOriginalExtension());

        try {
            $rows = in_array($ext, ['xlsx', 'xls'])
                ? $this->readSpreadsheet($file->getRealPath())
                : $this->readCsv($file->getRealPath());
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        if (count($rows) < 2) {
            return back()->with('error', 'The file has no data rows.');
        }

        $header = array_map(fn ($h) => strtolower(trim(str_replace(' ', '_', (string) $h))), array_shift($rows));

        if (! in_array('name', $header)) {
            return back()->with('error', 'The first row must contain a "name" column.');
        }

        $mode = $request->input('mode');
        $created = $updated = $skipped = 0;

        DB::transaction(function () use ($rows, $header, $mode, &$created, &$updated, &$skipped) {
            foreach ($rows as $line) {
                $line = array_pad($line, count($header), null);
                $row  = array_combine($header, array_slice($line, 0, count($header)));

                if (! filled($row['name'] ?? null)) {
                    continue;
                }

                $existing = $this->products()->whereRaw('LOWER(name) = ?', [strtolower(trim($row['name']))])->first();

                if (! $existing) {
                    $this->createProduct($row);
                    $created++;
                    continue;
                }

                if ($mode === 'skip') {
                    $skipped++;
                    continue;
                }

                if ($mode === 'update') {
                    $existing->update(array_filter([
                        'category'            => $row['category'] ?? null,
                        'unit'                => $row['unit'] ?? null,
                        'measurement_value'   => $row['measurement_value'] ?? null,
                        'item_price'          => $this->num($row, 'item_price'),
                        'unit_price'          => $this->num($row, 'unit_price'),
                        'low_stock_threshold' => $this->num($row, 'low_stock_threshold'),
                    ], fn ($v) => $v !== null && $v !== ''));
                    $updated++;
                    continue;
                }

                // add_stock
                $add = (float) ($row['stock_quantity'] ?? 0);
                if ($add > 0) {
                    $before = (float) $existing->stock_quantity;
                    $existing->update(['stock_quantity' => $before + $add]);
                    $this->logMovement($existing, 'import', $add, $before, $before + $add, 'Imported from file');
                    $updated++;
                } else {
                    $skipped++;
                }
            }
        });

        return redirect()->route('inventory.index')
            ->with('success', "Import finished: {$created} added, {$updated} updated, {$skipped} skipped.");
    }

    private function num(array $row, string $key): ?float
    {
        return isset($row[$key]) && $row[$key] !== '' ? (float) $row[$key] : null;
    }

    private function createProduct(array $row): Product
    {
        $data = [
            'name'                => trim($row['name']),
            'category'            => ($row['category'] ?? null) ?: null,
            'unit'                => ($row['unit'] ?? null) ?: 'piece',
            'measurement_value'   => ($row['measurement_value'] ?? null) ?: null,
            'item_price'          => (float) ($row['item_price'] ?? 0),
            'unit_price'          => (float) ($row['unit_price'] ?? 0),
            'stock_quantity'      => (float) ($row['stock_quantity'] ?? 0),
            'low_stock_threshold' => (float) ($row['low_stock_threshold'] ?? 5),
        ];

        if ($col = $this->ownerColumn()) {
            $data[$col] = $this->ownerValue($col);
        }

        $product = Product::create($data);

        if ($data['stock_quantity'] > 0) {
            $this->logMovement($product, 'import', $data['stock_quantity'], 0, $data['stock_quantity'], 'Imported from file');
        }

        return $product;
    }

    private function readCsv(string $path): array
    {
        $rows = [];
        $h = fopen($path, 'r');

        if (fread($h, 3) !== "\xEF\xBB\xBF") {
            rewind($h);
        }

        while (($data = fgetcsv($h)) !== false) {
            if ($data === [null]) {
                continue;
            }
            $rows[] = $data;
        }

        fclose($h);

        return $rows;
    }

    private function readSpreadsheet(string $path): array
    {
        if (! class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            throw new \RuntimeException('Excel import needs: composer require phpoffice/phpspreadsheet — or save your file as CSV.');
        }

        return \PhpOffice\PhpSpreadsheet\IOFactory::load($path)->getActiveSheet()->toArray(null, true, true, false);
    }
}
'@
Put-ProjectFile 'app\Http\Controllers\InventoryImportController.php' $file7

$file8 = @'
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesInventory;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockHistoryController extends Controller
{
    use ScopesInventory;

    public function index(Request $request)
    {
        $ids = $this->products()->pluck('id');

        $movements = StockMovement::with('product')
            ->whereIn('product_id', $ids)
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('search'), fn ($q) => $q->whereHas('product', fn ($p) => $p->where('name', 'like', '%' . $request->search . '%')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('inventory.stock-history', compact('movements'));
    }
}
'@
Put-ProjectFile 'app\Http\Controllers\StockHistoryController.php' $file8

$file9 = @'
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    use ScopesInventory;

    public function index()
    {
        $categories = $this->products()
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByRaw('category IS NULL, category')
            ->get();

        return view('inventory.categories', compact('categories'));
    }

    public function rename(Request $request)
    {
        $data = $request->validate(['from' => 'required|string', 'to' => 'required|string|max:100']);

        $count = $this->products()->where('category', $data['from'])->update(['category' => trim($data['to'])]);

        return back()->with('success', "{$count} product(s) moved to \"" . trim($data['to']) . '".');
    }

    public function delete(Request $request)
    {
        $data = $request->validate(['category' => 'required|string']);

        $count = $this->products()->where('category', $data['category'])->update(['category' => null]);

        return back()->with('success', "Category removed. {$count} product(s) are now Uncategorized.");
    }

    public function assign(Request $request)
    {
        $data = $request->validate(['to' => 'required|string|max:100']);

        $count = $this->products()
            ->where(fn ($q) => $q->whereNull('category')->orWhere('category', ''))
            ->update(['category' => trim($data['to'])]);

        return back()->with('success', "{$count} product(s) moved to \"" . trim($data['to']) . '".');
    }
}
'@
Put-ProjectFile 'app\Http\Controllers\CategoryController.php' $file9

$file10 = @'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id', 'user_id', 'type', 'quantity',
        'stock_before', 'stock_after', 'note',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
'@
Put-ProjectFile 'app\Models\StockMovement.php' $file10

$migration = @'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('type', 20)->default('adjust'); // add, restock, import, sale, adjust
            $table->decimal('quantity', 12, 2);            // can be negative
            $table->decimal('stock_before', 12, 2)->default(0);
            $table->decimal('stock_after', 12, 2)->default(0);
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
'@
$existingMigration = Get-ChildItem -Path (Join-Path $ProjectRoot 'database\migrations') -Filter '*create_stock_movements_table*' -ErrorAction SilentlyContinue
if ($existingMigration) {
    Write-Host "  Naa na ang stock_movements migration, gi-skip." -ForegroundColor Yellow
} else {
    Put-ProjectFile 'database\migrations\2026_12_17_000000_create_stock_movements_table.php' $migration
}

# ===========================================================================
# STEP 2 - PATCH index.blade.php
# ===========================================================================

Write-Host ""
Write-Host "[2/3] Gi-patch ang inventory index..." -ForegroundColor Cyan

$cssQuick = @'

/* INVENTORY BROWSER + QUICK ACTIONS */
.browser-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;margin:6px 0 16px;flex-wrap:wrap}
.browser-head h2{font-size:22px;font-weight:900;color:var(--navy);letter-spacing:-.5px}
.browser-head p{font-size:11px;color:var(--muted);margin-top:6px}
.quick-actions{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:24px}
.quick-card{display:flex;align-items:center;gap:12px;padding:18px 20px;background:#fff;border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow);font-size:13px;font-weight:800;color:var(--navy);transition:.25s}
.quick-card i{color:#b98712;font-size:18px}
.quick-card:hover{transform:translateY(-3px);border-color:#e4d5aa;box-shadow:0 12px 26px rgba(23,36,59,.09)}
@media (max-width:760px){.quick-actions{grid-template-columns:1fr}}
'@

$cssDropdown = @'

/* STOCK DROPDOWN */
.stock-filter-group{display:none !important}
.stock-select{height:42px;min-width:175px;border:1px solid var(--border);border-radius:9px;padding:0 12px;font-size:11px;font-weight:700;color:var(--navy);background:#fcfcfd;outline:none;cursor:pointer}
.stock-select:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(217,169,40,.1)}
'@

$topbarButton = @'

                <a href="{{ route('tools.show', 'bulk-add') }}" class="btn btn-primary">
                    <i class="fas fa-layer-group"></i>
                    Bulk Add Products
                </a>
'@

$browserSection = @'
{{-- INVENTORY BROWSER HEADER --}}

        <div class="browser-head">
            <div>
                <h2>Inventory Browser</h2>
                <p>Filter products, search your inventory, and manage selected items.</p>
            </div>

            <a href="{{ route('categories.index') }}" class="btn btn-light">
                <i class="fas fa-tags" style="color:var(--gold);"></i>
                Manage Categories
            </a>
        </div>

        {{-- QUICK ACTIONS --}}

        <section class="quick-actions">
            <a href="{{ route('restock.index') }}" class="quick-card">
                <i class="fas fa-boxes-stacked"></i> Bulk Restock
            </a>

            <a href="{{ route('import.index') }}" class="quick-card">
                <i class="fas fa-file-import"></i> Import CSV / Excel
            </a>

            <a href="{{ route('history.index') }}" class="quick-card">
                <i class="fas fa-clock-rotate-left"></i> Stock History
            </a>
        </section>

        
'@

$stockSelectHtml = @'


                    <select class="stock-select" id="stockSelect" onchange="setStockFilter(this.value)" aria-label="Filter stock">
                        <option value="all">All Products ({{ $totalProducts }})</option>
                        <option value="in">In Stock ({{ $inStockCount }})</option>
                        <option value="low">Low Stock ({{ $lowStockCount }})</option>
                        <option value="out">Out of Stock ({{ $outOfStockCount }})</option>
                    </select>
'@

$subtitleHtml = '<span id="panelSubtitle">Showing {{ $products->count() }} products in your inventory</span>'

$dropdownScript = @'
<script>
    /* Sync the stock dropdown + subtitle with the existing filter function */
    (function () {
        var select = document.getElementById('stockSelect');
        var subtitle = document.getElementById('panelSubtitle');
        if (!select || typeof window.setStockFilter !== 'function') return;

        var original = window.setStockFilter;

        window.setStockFilter = function (value) {
            original(value);
            select.value = value;

            if (subtitle) {
                var n = 0;
                document.querySelectorAll('.product-row').forEach(function (row) {
                    if (row.style.display !== 'none') n++;
                });
                subtitle.textContent = 'Showing ' + n + ' products in your inventory';
            }
        };
    })();
</script>

'@

$indexPath = Join-Path $ProjectRoot 'resources\views\inventory\index.blade.php'
if (-not (Test-Path -LiteralPath $indexPath)) { throw "Wala makita: $indexPath" }

$html = Read-Text $indexPath
$changed = $false

# ---- find anchors first (fail before touching anything) ----
$addProductRx = [regex]'(?s)<a\s+href="\{\{\s*route\(.inventory\.create.\)\s*\}\}"[^>]*>.*?</a>'
$searchFormRx = [regex]'(?s)<form\s+action="\{\{\s*route\(.inventory\.index.\)\s*\}\}"\s+method="GET"\s+class="search-box">.*?</form>'
$titleRx      = [regex]'(?m)^([ \t]*)Product Inventory[ \t]*\r?$'
$subtitleText = 'View and manage all products registered in your store.'
$summaryMarker = '{{-- SUMMARY CARDS --}}'
$toolsMarker   = "@include('inventory.partials.tools')"

# --- 1. CSS for quick actions ---
if (-not $html.Contains('/* INVENTORY BROWSER + QUICK ACTIONS */')) {
    $pos = $html.LastIndexOf('</style>', $ord)
    if ($pos -lt 0) { throw 'Wala makita ang </style> sa index.blade.php' }
    $html = $html.Insert($pos, $cssQuick)
    $changed = $true
    Write-Host "  + CSS (quick actions)" -ForegroundColor Green
}

# --- 2. CSS for dropdown ---
if (-not $html.Contains('/* STOCK DROPDOWN */')) {
    $pos = $html.LastIndexOf('</style>', $ord)
    $html = $html.Insert($pos, $cssDropdown)
    $changed = $true
    Write-Host "  + CSS (dropdown)" -ForegroundColor Green
}

# --- 3. Bulk Add Products button ---
if (-not $html.Contains("route('tools.show', 'bulk-add')")) {
    $m = $addProductRx.Match($html)
    if (-not $m.Success) { throw 'Wala makita ang "Add Product" button (route inventory.create).' }
    $html = $html.Insert($m.Index + $m.Length, $topbarButton)
    $changed = $true
    Write-Host "  + Bulk Add Products button" -ForegroundColor Green
}

# --- 4. Inventory Browser header + quick cards ---
if (-not $html.Contains('class="quick-actions"')) {
    $idx = $html.IndexOf($summaryMarker, $ord)
    if ($idx -lt 0) { throw 'Wala makita ang {{-- SUMMARY CARDS --}} comment.' }
    $html = $html.Insert($idx, $browserSection)
    $changed = $true
    Write-Host "  + Inventory Browser, Manage Categories, Bulk Restock, Import, Stock History" -ForegroundColor Green
}

# --- 5. dropdown next to the search box ---
if (-not $html.Contains('id="stockSelect"')) {
    $m = $searchFormRx.Match($html)
    if (-not $m.Success) { throw 'Wala makita ang search form (route inventory.index, class search-box).' }
    $html = $html.Insert($m.Index + $m.Length, $stockSelectHtml)
    $changed = $true
    Write-Host "  + All Products dropdown" -ForegroundColor Green
}

# --- 6. "Products" title + subtitle ---
if (-not $html.Contains('id="panelSubtitle"')) {
    $t = $titleRx.Match($html)
    if ($t.Success) {
        $html = $html.Remove($t.Index, $t.Length).Insert($t.Index, $t.Groups[1].Value + 'Products')
    }
    $s = $html.IndexOf($subtitleText, $ord)
    if ($s -ge 0) {
        $html = $html.Remove($s, $subtitleText.Length).Insert($s, $subtitleHtml)
    }
    $changed = $true
    Write-Host "  + Products title / subtitle" -ForegroundColor Green
}

# --- 7. JS that syncs the dropdown ---
if (-not $html.Contains('Sync the stock dropdown')) {
    $idx = $html.IndexOf($toolsMarker, $ord)
    if ($idx -lt 0) { $idx = $html.LastIndexOf('</body>', $ord) }
    if ($idx -lt 0) { throw 'Wala makita kung asa ibutang ang script.' }
    $html = $html.Insert($idx, $dropdownScript)
    $changed = $true
    Write-Host "  + dropdown script" -ForegroundColor Green
}

if ($changed) {
    New-Backup $indexPath
    Write-Text $indexPath $html
    Write-Host "  OK - nasulat ang index.blade.php" -ForegroundColor Green
} else {
    Write-Host "  Kompleto na ang index. Walay giusab." -ForegroundColor Yellow
}

# ===========================================================================
# STEP 3 - ROUTES
# ===========================================================================

Write-Host ""
Write-Host "[3/3] Routes..." -ForegroundColor Cyan

$useLines = @'
use App\Http\Controllers\BulkRestockController;
use App\Http\Controllers\InventoryImportController;
use App\Http\Controllers\StockHistoryController;
use App\Http\Controllers\CategoryController;
'@

$routeBlock = @'

// ---- Inventory: Restock / Import / History / Categories ----
Route::get('/inventory/restock',  [BulkRestockController::class, 'index'])->name('restock.index');
Route::post('/inventory/restock', [BulkRestockController::class, 'store'])->name('restock.store');

Route::get('/inventory/import',          [InventoryImportController::class, 'index'])->name('import.index');
Route::post('/inventory/import',         [InventoryImportController::class, 'store'])->name('import.store');
Route::get('/inventory/import/template', [InventoryImportController::class, 'template'])->name('import.template');

Route::get('/inventory/stock-history', [StockHistoryController::class, 'index'])->name('history.index');

Route::get('/inventory/categories',         [CategoryController::class, 'index'])->name('categories.index');
Route::post('/inventory/categories/rename', [CategoryController::class, 'rename'])->name('categories.rename');
Route::post('/inventory/categories/delete', [CategoryController::class, 'delete'])->name('categories.delete');
Route::post('/inventory/categories/assign', [CategoryController::class, 'assign'])->name('categories.assign');
'@

if ($SkipRoutes) {
    Write-Host "  Gi-skip (-SkipRoutes). Kinahanglan i-paste nimo ang routes sa routes/web.php." -ForegroundColor Yellow
}
else {
    $webPath = Join-Path $ProjectRoot 'routes\web.php'
    if (-not (Test-Path -LiteralPath $webPath)) { throw "Wala makita: $webPath" }

    $web = Read-Text $webPath

    if ($web.Contains("'restock.index'")) {
        Write-Host "  Naa na ang routes. Gi-skip." -ForegroundColor Yellow
    }
    else {
        $anchor = 'use Illuminate\Support\Facades\Route;'
        $ai = $web.IndexOf($anchor, $ord)

        if ($ai -lt 0) {
            Write-Host "  Wala makita ang 'use ...Facades\Route;' line. I-paste manual ang routes." -ForegroundColor Red
        }
        else {
            New-Backup $webPath
            $web = $web.Insert($ai + $anchor.Length, "`n" + $useLines)
            $web = $web.TrimEnd() + "`n" + $routeBlock + "`n"
            Write-Text $webPath $web
            Write-Host "  OK - nadugang ang routes." -ForegroundColor Green
        }
    }
}

Write-Host ""
Write-Host "HUMAN NA. Sunod, i-run:" -ForegroundColor Cyan
Write-Host "    php artisan migrate"
Write-Host "    php artisan view:clear"
Write-Host "    php artisan route:clear"
Write-Host ""
Write-Host "Optional (.xlsx import):  composer require phpoffice/phpspreadsheet"
