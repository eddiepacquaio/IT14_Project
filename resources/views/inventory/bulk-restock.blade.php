@extends('inventory.layout')

@section('title', 'Bulk Restock')

@section('content')
<style>
    .btn {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 11px 22px; border: 0; border-radius: 12px;
        font-weight: 700; letter-spacing: .3px; cursor: pointer;
        transition: transform .15s ease, box-shadow .15s ease, filter .15s ease, background .15s ease;
    }
    .btn i { transition: transform .2s ease; }
    .btn:hover { transform: translateY(-2px); }
    .btn:hover i { transform: scale(1.2) rotate(-8deg); }
    .btn:active { transform: translateY(2px); }
    .btn:focus-visible { outline: 3px solid var(--navy); outline-offset: 3px; }

    /* Apply Restock */
    .btn-primary {
        color: var(--navy);
        background: linear-gradient(135deg, #f5c542 0%, #d9a31e 100%);
        box-shadow: 0 4px 0 #b3830f, 0 10px 20px rgba(217, 163, 30, .35);
    }
    .btn-primary:hover { filter: brightness(1.06); box-shadow: 0 6px 0 #b3830f, 0 14px 26px rgba(217, 163, 30, .45); }
    .btn-primary:active { box-shadow: 0 1px 0 #b3830f, 0 3px 8px rgba(217, 163, 30, .3); }

    /* Fill Low / Out */
    .btn-light {
        color: var(--navy); background: #fff;
        border: 1.5px solid rgba(217, 163, 30, .55);
        box-shadow: 0 3px 10px rgba(30, 58, 110, .08);
    }
    .btn-light:hover { background: #fff8e1; border-color: #d9a31e; box-shadow: 0 8px 18px rgba(217, 163, 30, .25); }

    /* Quantity inputs to match */
    .qty { border-radius: 10px; transition: box-shadow .15s ease, border-color .15s ease; }
    .qty:focus { outline: none; border-color: #d9a31e; box-shadow: 0 0 0 3px rgba(217, 163, 30, .25); }
</style>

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

<style>
/* table-align */
table th, table td{text-align:left!important;vertical-align:middle!important;padding-left:18px!important;padding-right:18px!important}
table th > *, table td > *{text-align:left!important;justify-content:flex-start!important;margin-left:0!important;margin-right:0!important}
</style>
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