<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Import Products - Track&amp;Tally</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root{
            --navy:#16294f; --navy-2:#1f3b73; --navy-3:#2c5096;
            --gold:#e0a919; --gold-dark:#b98712; --gold-soft:#fbf3de;
            --bg:#e9eef6; --card:#f5f8fc; --line:#dbe3ee; --muted:#7c8aa0;
            --ok:#1f6f8b; --danger:#c0392b; --success:#1e8e5a;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:var(--bg);color:var(--navy);min-height:100vh}
        .page{max-width:1000px;margin:0 auto;padding:22px 24px 50px}

        /* top row */
        .top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
        .back{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--navy);text-decoration:none}
        .back:hover{color:var(--gold-dark)}
        .date{display:inline-flex;align-items:center;gap:8px;background:#fff;border:1px solid var(--line);border-radius:10px;
              padding:8px 14px;font-size:11px;font-weight:700;color:var(--navy)}
        .date i{color:var(--gold-dark)}

        /* hero banner */
        .hero{position:relative;overflow:hidden;display:flex;align-items:center;justify-content:space-between;gap:20px;
              background:linear-gradient(120deg,var(--navy-2),var(--navy-3));border-radius:18px;padding:24px 30px;
              box-shadow:0 8px 22px rgba(22,41,79,.22);margin-bottom:18px}
        .hero::after{content:"";position:absolute;right:-60px;top:-90px;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.06)}
        .hero .eyebrow{font-size:10.5px;font-weight:800;letter-spacing:1.6px;color:var(--gold);text-transform:uppercase}
        .hero h1{margin-top:6px;font-size:26px;font-weight:800;color:#fff}
        .hero p{margin-top:6px;font-size:12.5px;color:rgba(255,255,255,.8);font-weight:500}
        .hero .tile{position:relative;z-index:1;flex:none;width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,.12);
                    border:1px solid rgba(255,255,255,.18);display:grid;place-items:center;color:var(--gold);font-size:22px}

        /* upload card */
        .card{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:24px 26px;box-shadow:0 4px 14px rgba(22,41,79,.05)}
        .card-head{display:flex;align-items:center;gap:14px;margin-bottom:18px}
        .card-head .tile{width:42px;height:42px;border-radius:12px;background:var(--gold-soft);border:1px solid #efe1b4;
                         display:grid;place-items:center;color:var(--gold-dark);font-size:17px}
        .card-head h2{font-size:15px;font-weight:800}
        .card-head p{margin-top:3px;font-size:11.5px;color:var(--muted);font-weight:500}

        .req-row{display:flex;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px}
        .req-label{font-size:10px;font-weight:800;letter-spacing:1.1px;color:var(--muted);text-transform:uppercase;margin-right:2px}
        .chip{display:inline-flex;align-items:center;gap:7px;background:#f7f0dd;border:1px solid #eadcb0;color:#4d3f17;
              padding:7px 12px;border-radius:9px;font-size:11px;font-weight:700}
        .chip i{color:var(--gold-dark);font-size:10px}

        /* dropzone */
        .dropzone{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;text-align:center;
                  width:100%;min-height:180px;padding:26px 20px;border:1.5px dashed #aebcd2;border-radius:14px;
                  background:#eff3f9;cursor:pointer;transition:.18s}
        .dropzone:hover,.dropzone.over{background:#fdf6e0;border-color:var(--gold)}
        .dropzone .cloud{width:46px;height:46px;border-radius:12px;background:#fff;display:grid;place-items:center;
                         color:var(--gold-dark);font-size:20px;box-shadow:0 2px 8px rgba(22,41,79,.1);margin-bottom:4px}
        .dropzone .t1{font-size:14px;font-weight:800;color:var(--navy)}
        .dropzone .t2{font-size:11px;color:var(--muted);font-weight:500}
        .dropzone input{display:none}

        /* selected file strip */
        .filebar{display:none;align-items:center;gap:12px;margin-top:14px;background:#e1eff2;border:1px solid #c9e0e5;
                 border-radius:10px;padding:12px 14px}
        .filebar.show{display:flex}
        .filebar .ok{color:var(--ok);font-size:15px}
        .filebar .name{font-size:12px;font-weight:800;color:var(--navy);word-break:break-all}
        .filebar .size{font-size:11px;color:var(--muted);font-weight:600}
        .filebar button{margin-left:auto;background:none;border:none;color:var(--muted);cursor:pointer;font-size:14px;padding:4px 6px}
        .filebar button:hover{color:var(--danger)}

        /* duplicate option */
        .opt{margin-top:18px;max-width:420px}
        .opt label{display:block;font-size:10px;font-weight:800;letter-spacing:1.1px;color:var(--muted);text-transform:uppercase;margin-bottom:8px}
        .opt select{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:10px;background:#fff;
                    font:600 12.5px 'Plus Jakarta Sans',sans-serif;color:var(--navy);outline:none;cursor:pointer}
        .opt select:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(224,169,25,.18)}

        /* buttons */
        .actions{display:flex;align-items:center;flex-wrap:wrap;gap:12px;margin-top:20px}
        .btn{display:inline-flex;align-items:center;gap:9px;border:none;border-radius:10px;padding:12px 20px;
             font:800 12.5px 'Plus Jakarta Sans',sans-serif;text-decoration:none;cursor:pointer;transition:.15s}
        .btn-gold{background:var(--gold);color:#2b2000;box-shadow:0 4px 12px rgba(224,169,25,.35)}
        .btn-gold:hover{background:#eab72c;transform:translateY(-1px)}
        .btn-gold:disabled{opacity:.55;cursor:not-allowed;transform:none;box-shadow:none}
        .btn-navy{background:var(--navy-2);color:#fff;box-shadow:0 4px 12px rgba(31,59,115,.28)}
        .btn-navy:hover{background:var(--navy-3);transform:translateY(-1px)}
        .btn-text{background:none;color:var(--navy);padding:12px 10px}
        .btn-text:hover{color:var(--danger)}

        .tip{display:flex;align-items:center;gap:9px;margin-top:18px;font-size:11px;color:var(--muted);font-weight:600}
        .tip i{color:var(--gold-dark)}

        /* alerts */
        .alert{padding:12px 16px;border-radius:12px;font-size:12.5px;font-weight:600;margin-bottom:16px}
        .alert-err{background:#fdecea;color:var(--danger);border:1px solid #f5c6c1}
        .alert-ok{background:#e8f6ee;color:var(--success);border:1px solid #bfe5cf}
        .alert ul{margin:6px 0 0 18px;font-weight:500}

        @media(max-width:640px){
            .hero{padding:20px}.hero h1{font-size:22px}.card{padding:18px}
            .actions .btn{flex:1;justify-content:center}
        }
    </style>
</head>
<body>
<div class="page">

    <div class="top">
        <a href="{{ url('/inventory') }}" class="back"><i class="fas fa-arrow-left"></i> Back to Inventory</a>
        <span class="date"><i class="far fa-calendar"></i> {{ now()->format('F j, Y') }}</span>
    </div>

    <header class="hero">
        <div>
            <div class="eyebrow">Inventory Tools</div>
            <h1>Import Products</h1>
            <p>Upload a CSV or Excel file of your products to add or update many at once.</p>
        </div>
        <div class="tile"><i class="fas fa-file-import"></i></div>
    </header>

    <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" id="importForm" class="card">
        @csrf

        @if(session('success'))
            <div class="alert alert-ok"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-err"><i class="fas fa-circle-exclamation"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-err">
                <i class="fas fa-circle-exclamation"></i> Please fix the following:
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="card-head">
            <div class="tile"><i class="fas fa-file-csv"></i></div>
            <div>
                <h2>Upload your file</h2>
                <p>CSV or Excel, up to 5 MB</p>
            </div>
        </div>

        <div class="req-row">
            <span class="req-label">Required columns</span>
            <span class="chip" title="column: name"><i class="fas fa-tag"></i> Product</span>
            <span class="chip" title="column: category"><i class="fas fa-layer-group"></i> Category</span>
            <span class="chip" title="columns: item_price / unit_price"><i class="fas fa-peso-sign"></i> Price</span>
            <span class="chip" title="column: stock_quantity"><i class="fas fa-boxes-stacked"></i> Initial Stock</span>
        </div>

        <label class="dropzone" id="zone" for="file">
            <span class="cloud"><i class="fas fa-cloud-arrow-up"></i></span>
            <span class="t1">Click to choose a file, or drag and drop it here</span>
            <span class="t2">CSV or Excel (.xlsx, .xls)</span>
            <input type="file" id="file" name="file" accept=".csv,.xlsx,.xls,.txt" required>
        </label>

        <div class="filebar" id="filebar">
            <i class="fas fa-circle-check ok"></i>
            <div>
                <div class="name" id="fileName"></div>
                <div class="size" id="fileSize"></div>
            </div>
            <button type="button" id="clearBtn" title="Remove file"><i class="fas fa-xmark"></i></button>
        </div>

        

        <div class="actions">
            <button type="submit" class="btn btn-gold" id="submitBtn" disabled>
                <i class="fas fa-upload"></i> Check File
            </button>
            <a href="{{ route('import.template') }}" class="btn btn-navy"><i class="fas fa-download"></i> Download Template</a>
            <a href="{{ url('/inventory') }}" class="btn btn-text">Cancel</a>
        </div>

        <div class="tip">
            <i class="fas fa-circle-info"></i>
            Using Excel? Open the file, then File &gt; Save As &gt; CSV (Comma delimited).
        </div>
    </form>
</div>

<script>
    const file = document.getElementById('file');
    const zone = document.getElementById('zone');
    const bar = document.getElementById('filebar');
    const nameEl = document.getElementById('fileName');
    const sizeEl = document.getElementById('fileSize');
    const btn = document.getElementById('submitBtn');

    function refresh() {
        const f = file.files[0];
        if (!f) { bar.classList.remove('show'); btn.disabled = true; return; }
        nameEl.textContent = f.name;
        sizeEl.textContent = (f.size / 1024).toFixed(1) + ' KB';
        bar.classList.add('show');
        btn.disabled = false;
    }

    file.addEventListener('change', refresh);
    document.getElementById('clearBtn').addEventListener('click', () => { file.value = ''; refresh(); });
    ['dragenter','dragover'].forEach(e => zone.addEventListener(e, ev => { ev.preventDefault(); zone.classList.add('over'); }));
    ['dragleave','drop'].forEach(e => zone.addEventListener(e, ev => { ev.preventDefault(); zone.classList.remove('over'); }));
    zone.addEventListener('drop', ev => {
        if (ev.dataTransfer.files.length) { file.files = ev.dataTransfer.files; refresh(); }
    });
    document.getElementById('importForm').addEventListener('submit', () => {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking…';
    });
    refresh();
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