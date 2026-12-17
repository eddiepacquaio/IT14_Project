<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Review Imported Products - Track&amp;Tally</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:#e9eef6;color:#16294f;font-size:13px}
.page{max-width:1100px;margin:0 auto;padding:22px}
a{color:#16294f;font-weight:700;text-decoration:none}
.hero{display:flex;justify-content:space-between;align-items:center;gap:16px;background:linear-gradient(120deg,#16294f,#2c5096);color:#fff;border-radius:18px;padding:26px 30px;margin:14px 0;box-shadow:0 10px 24px rgba(22,41,79,.22)}
.hero p{margin-top:6px;opacity:.85}.hero>i{font-size:34px;color:#e0a919}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin-bottom:14px}
.box{background:#fff;border:1px solid #dbe3ee;border-top:4px solid #2c5096;border-radius:12px;padding:14px;text-align:left;font:inherit;color:inherit}
.box b{display:block;font-size:26px;margin-top:4px}
button.box{cursor:pointer}button.box.on{background:#fbf3de}
.g{border-top-color:#1e8e5a}.y{border-top-color:#e0a919}.d{border-top-color:#c0392b}
.tools{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
input{font:inherit;padding:10px 12px;border:1.5px solid #dbe3ee;border-radius:10px;background:#fff;color:#16294f;min-width:0}
input:focus,button:focus-visible{outline:3px solid #e0a919;outline-offset:1px}
.grow{flex:1;min-width:180px}
.wrap{background:#fff;border:1px solid #dbe3ee;border-radius:14px;overflow-x:auto}
table{width:100%;border-collapse:collapse}
th{background:#16294f;color:#fff}
th,td{text-align:left;padding:12px;border-bottom:1px solid #e4eaf3;vertical-align:middle}
tbody tr:hover{background:#f4f7fc}
tr.error td:first-child{box-shadow:inset 4px 0 #c0392b}
tr.approval td:first-child{box-shadow:inset 4px 0 #e0a919}
tr.ready td:first-child{box-shadow:inset 4px 0 #1e8e5a}
small{display:block;color:#66758c;margin-top:3px}
.tag{display:inline-block;padding:4px 10px;border-radius:20px;font-weight:800;font-size:11px;background:#e8f6ee;color:#1e8e5a}
.tag.approval{background:#fbf3de;color:#8a6410}.tag.error,.tag.no{background:#fdecea;color:#c0392b}
.btn{border:0;border-radius:10px;padding:10px 16px;font:800 12px 'Plus Jakarta Sans',sans-serif;cursor:pointer;background:#e0a919;color:#2b2000}
.btn:disabled{opacity:.5;cursor:not-allowed}
.btn.alt{background:#fff;color:#16294f;border:1.5px solid #dbe3ee}
.actions{position:sticky;bottom:0;display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-top:14px;padding:14px;background:#fff;border-radius:14px;box-shadow:0 -4px 18px rgba(22,41,79,.12)}
.alert{background:#fdecea;color:#c0392b;padding:12px;border-radius:10px;margin-bottom:12px}
dialog{border:0;border-radius:18px;padding:24px;width:min(360px,92vw);margin:auto;color:#16294f}
dialog::backdrop{background:rgba(10,20,40,.55)}
dialog label{display:block;margin-top:10px;font-weight:700}dialog label input{width:100%;margin-top:4px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:16px}
/* extra design */
body{background:radial-gradient(circle at top right,#dfe8fb,#eef2f8 45%,#f7f5ee);min-height:100vh}
.hero{position:relative;overflow:hidden}
.hero::after{content:"";position:absolute;right:-50px;top:-90px;width:260px;height:260px;border-radius:50%;border:34px solid rgba(255,255,255,.07)}
.box{box-shadow:0 4px 14px rgba(22,41,79,.07);transition:.18s}
button.box:hover{transform:translateY(-3px);box-shadow:0 10px 22px rgba(22,41,79,.14)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;border-radius:12px;background:linear-gradient(135deg,#f5c542,#d99a0b);box-shadow:0 5px 14px rgba(217,154,11,.35);transition:.18s}
.btn:hover:not(:disabled){transform:translateY(-2px);filter:brightness(1.07);box-shadow:0 9px 20px rgba(22,41,79,.2)}
.btn:active:not(:disabled){transform:translateY(0)}
.btn.alt{background:#fff;box-shadow:0 3px 10px rgba(22,41,79,.08)}
.btn.alt:hover{border-color:#e0a919;background:#fffaeb}
.btn.review{background:linear-gradient(135deg,#1f3b73,#3763b5);color:#fff;box-shadow:0 5px 14px rgba(31,59,115,.3)}
td .btn{margin:2px}
#confirm{padding:14px 26px;font-size:13px}
dialog{width:min(420px,94vw);text-align:center;box-shadow:0 24px 60px rgba(10,20,40,.35)}
dialog[open]{animation:pop .18s ease-out}
@keyframes pop{from{opacity:0;transform:scale(.94)}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
.icon{width:52px;height:52px;margin:0 auto 10px;border-radius:16px;display:grid;place-items:center;background:#fbf3de;color:#b98712;font-size:20px}
.cmp{margin-top:14px;border:1px solid #dbe3ee}
.cmp th,.cmp td{padding:10px;text-align:center}
.cmp .diff{background:#fbf3de;font-weight:800;color:#8a6410}
</style>
</head>
<body>
<div class="page">
<a href="{{ route('import.index') }}"><i class="fas fa-arrow-left"></i> Upload another file</a>

@if($done)
    <div class="hero"><div><h1>Import saved</h1><p>File: {{ $done['file'] }}. {{ count($done['rows']) }} saved, {{ $done['skipped'] }} skipped.</p></div><i class="fas fa-circle-check"></i></div>
    <div class="wrap"><table>
        <thead><tr><th>Product</th><th>Quantity added</th><th>Stock</th><th>Selling price</th><th>Result</th></tr></thead>
        <tbody>@foreach($done['rows'] as $r)
        <tr><td>{{ $r['name'] }}</td><td>+{{ $r['added'] + 0 }}</td><td>{{ $r['before'] + 0 }} &rarr; {{ $r['after'] + 0 }}</td>
            <td>&#8369;{{ number_format($r['price'], 2) }}</td><td><span class="tag">{{ $r['note'] }}</span></td></tr>
        @endforeach</tbody>
    </table></div>
    <div class="actions"><a href="{{ url('/inventory') }}">Go to Inventory</a></div>
@else
    @php($count = array_count_values(array_column($items, 'status')))
    <div class="hero"><div><h1>Review Imported Products</h1><p>{{ $file }}. Nothing is saved until you press Confirm Import.</p></div><i class="fas fa-clipboard-check"></i></div>
    @if(session('error'))<div class="alert">{{ session('error') }}</div>@endif

    <div class="stats">
        <button type="button" class="box on" data-f="">All rows<b>{{ count($items) }}</b></button>
        <button type="button" class="box g" data-f="ready">Ready<b>{{ $count['ready'] ?? 0 }}</b></button>
        <button type="button" class="box y" data-f="approval">Needs approval<b>{{ $count['approval'] ?? 0 }}</b></button>
        <button type="button" class="box d" data-f="error">Needs correction<b>{{ $count['error'] ?? 0 }}</b></button>
    </div>

    <div class="tools">
        <input id="search" class="grow" placeholder="Search product">
        <input id="cat" placeholder="Category for blank rows">
        <button type="button" class="btn alt" id="fill">Apply category</button>
        <button type="button" class="btn alt" data-all="approve">Apply all changes</button>
        <button type="button" class="btn alt" data-all="reject">Keep all original</button>
    </div>

    <form method="POST" action="{{ route('import.confirm') }}" id="form">
        @csrf
        <input type="hidden" name="fill_category" id="fillValue">
        <div class="wrap"><table>
            <thead><tr><th>Row</th><th>Product</th><th>Category</th><th>Price</th><th>Quantity</th><th>Check</th><th>Action</th></tr></thead>
            <tbody>
            @foreach($items as $n => $i)
            @php($d = $decisions[$n] ?? '')
            <tr class="{{ $i['status'] }}">
                <td>{{ $n }}</td>
                <td class="pname"><b>{{ $i['row']['name'] ?: '(no name)' }}</b></td>
                <td>{{ $i['row']['category'] ?: '-' }}@if(isset($i['prices']['category']))<small>Original: {{ $i['current']['category'] }}</small>@endif</td>
                <td>&#8369;{{ number_format($i['nums']['item_price'] ?? $i['current']['item_price'] ?? 0, 2) }}
                    @if($i['current'])<small>Current: &#8369;{{ number_format($i['current']['item_price'], 2) }}</small>@endif</td>
                <td>{{ $i['qty'] + 0 }}</td>
                <td>
                    @if($i['status'] === 'error')
                        <span class="tag error">Needs correction</span><small>{{ implode(', ', $i['errors']) }}</small>
                    @else
                        <span class="tag {{ $i['status'] }}" id="tag{{ $n }}">{{ $i['status'] === 'ready' ? 'Ready' : 'Needs approval' }}</span>
                        <small>Stock: {{ $i['stock'] + 0 }} + {{ $i['qty'] + 0 }} = {{ $i['stock'] + $i['qty'] }}</small>
                    @endif
                </td>
                <td>
                    <button type="button" class="btn alt edit" data-row="{{ $n }}" data-name="{{ $i['row']['name'] }}" data-category="{{ $i['row']['category'] }}"
                        data-price="{{ $i['row']['item_price'] ?? '' }}" data-qty="{{ $i['row']['stock_quantity'] ?? '' }}"><i class="fas fa-pen"></i> Edit</button>
                    <button type="button" class="btn del" data-row="{{ $n }}" data-name="{{ $i['row']['name'] }}" style="background:linear-gradient(135deg,#e5574a,#b32d22);color:#fff"><i class="fas fa-trash"></i> Delete</button>
                    @if($i['status'] === 'approval')
                        <input type="hidden" name="decisions[{{ $n }}]" id="d{{ $n }}" class="decision" data-row="{{ $n }}" value="{{ $d }}">
                        <button type="button" class="btn review" data-row="{{ $n }}" data-name="{{ $i['row']['name'] }}"
                            data-op="{{ number_format($i['current']['item_price'], 2) }}"
                            data-np="{{ number_format($i['prices']['item_price'] ?? $i['current']['item_price'], 2) }}"
                            data-oc="{{ $i['current']['category'] ?: '-' }}"
                            data-nc="{{ $i['prices']['category'] ?? ($i['current']['category'] ?: '-') }}"><i class="fas fa-code-compare"></i> Review change</button>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table></div>
        <div class="actions">
            <button class="btn" id="confirm"><i class="fas fa-check"></i> Confirm Import</button>
            <a href="{{ route('import.index') }}">Cancel</a>
            <span id="left"></span>
        </div>
    </form>

    <dialog id="priceBox">
        <div class="icon"><i class="fas fa-code-compare"></i></div>
        <h3>This product already exists</h3>
        <p id="pName"></p>
        <table class="cmp">
            <tr><th></th><th>Original</th><th>From file</th></tr>
            <tr><td>Price</td><td id="cmpOld"></td><td id="cmpNew"></td></tr>
            <tr><td>Category</td><td id="catOld"></td><td id="catNew"></td></tr>
        </table>
        <div class="two">
            <button type="button" class="btn alt" data-v="reject"><i class="fas fa-shield-halved"></i> Keep original</button>
            <button type="button" class="btn" data-v="approve"><i class="fas fa-check"></i> Apply change</button>
        </div>
        <small>The quantity is added to stock either way.</small>
    </dialog>

    <dialog id="editBox">
        <h3>Edit product</h3>
        <label>Name<input id="eName"></label>
        <label>Category<input id="eCat"></label>
        <label>Price<input id="ePrice" type="number" step="0.01" min="0"></label>
        <label>Quantity<input id="eQty" type="number" step="any" min="0"></label>
        <div class="two"><button type="button" class="btn alt" id="eCancel">Cancel</button><button type="button" class="btn" id="eSave">Save changes</button></div>
    </dialog>

    <script>
    const $ = id => document.getElementById(id);
    const all = s => [...document.querySelectorAll(s)];
    const form = $('form');
    let row, filter = '';
    function setDecision(n, v) {
        $('d' + n).value = v;
        const t = $('tag' + n);
        t.textContent = v === 'approve' ? 'Change applied' : v === 'reject' ? 'Original kept' : 'Needs approval';
        t.className = 'tag ' + (v === 'approve' ? '' : v === 'reject' ? 'no' : 'approval');
    }
    function refresh() {
        const left = all('.decision').filter(e => !e.value).length;
        $('confirm').disabled = left > 0 || {{ count($items) - ($count['error'] ?? 0) }} === 0;
        $('left').textContent = left ? left + ' change(s) still need your decision.' : 'All changes decided. Rows needing correction will be skipped.';
    }
    function show() {
        const q = $('search').value.toLowerCase();
        all('tbody tr').forEach(tr => tr.hidden = (filter && !tr.classList.contains(filter)) || !tr.querySelector('.pname').textContent.toLowerCase().includes(q));
    }
    function sendEdit(extra) {
        for (const [k, v] of Object.entries(extra)) {
            const i = document.createElement('input');
            i.type = 'hidden'; i.name = k; i.value = v; form.appendChild(i);
        }
        form.action = @json(route('import.update'));
        form.submit();
    }
    all('.decision').forEach(e => setDecision(e.dataset.row, e.value));
    all('button.box').forEach(b => b.onclick = () => {
        filter = b.dataset.f;
        all('button.box').forEach(x => x.classList.toggle('on', x === b));
        show();
    });
    $('search').oninput = show;
    all('[data-all]').forEach(b => b.onclick = () => { all('.decision').forEach(e => setDecision(e.dataset.row, b.dataset.all)); refresh(); });
    $('fill').onclick = () => { if ($('cat').value.trim()) { $('fillValue').value = $('cat').value; sendEdit({}); } };
    all('.review').forEach(b => b.onclick = () => {
        row = b.dataset.row; $('pName').textContent = b.dataset.name; const d = b.dataset;
        $('cmpOld').textContent = '\u20B1' + d.op; $('cmpNew').textContent = '\u20B1' + d.np;
        $('catOld').textContent = d.oc; $('catNew').textContent = d.nc;
        $('cmpNew').className = d.op !== d.np ? 'diff' : '';
        $('catNew').className = d.oc !== d.nc ? 'diff' : ''; $('priceBox').showModal();
    });
    all('[data-v]').forEach(b => b.onclick = () => { setDecision(row, b.dataset.v); $('priceBox').close(); refresh(); });
    all('.edit').forEach(b => b.onclick = () => {
        row = b.dataset.row; $('eName').value = b.dataset.name; $('eCat').value = b.dataset.category;
        $('ePrice').value = b.dataset.price; $('eQty').value = b.dataset.qty; $('editBox').showModal();
    });
    all('.del').forEach(b => b.onclick = () => {
        if (confirm('Remove "' + b.dataset.name + '" from this import?')) sendEdit({ delete_row: b.dataset.row });
    });
    $('eCancel').onclick = () => $('editBox').close();
    $('eSave').onclick = () => sendEdit({ row, name: $('eName').value, category: $('eCat').value, item_price: $('ePrice').value, stock_quantity: $('eQty').value });
    refresh();
    </script>
@endif
</div>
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