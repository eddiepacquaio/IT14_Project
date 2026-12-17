# Run from the Laravel project folder (where "artisan" is)
$ErrorActionPreference = 'Stop'
$root = (Get-Location).Path
$ctrl = Join-Path $root 'app\Http\Controllers\InventoryImportController.php'
$view = Join-Path $root 'resources\views\inventory\import.blade.php'
$review = Join-Path $root 'resources\views\inventory\import-review.blade.php'
$web = Join-Path $root 'routes\web.php'
foreach ($p in @((Join-Path $root 'artisan'), $ctrl, $view, $web)) {
    if (-not (Test-Path $p)) { throw "Not found: $p  (run this inside your Laravel project folder)" }
}
$stamp = Get-Date -Format 'yyyyMMddHHmmss'
foreach ($p in @($ctrl, $view, $web)) { Copy-Item $p "$p.$stamp.bak" }
$utf8 = New-Object System.Text.UTF8Encoding($false)

# ---------- check routes first ----------
$routes = [IO.File]::ReadAllText($web)
if ($routes -notmatch 'import\.confirm') {
    $m = [regex]::Match($routes, "(?m)^([ \t]*)Route::post\([^\r\n]*InventoryImportController[^\r\n]*'store'[^\r\n]*;")
    if (-not $m.Success) { throw "Could not find the import 'store' route in routes\web.php. Send me that file." }
    $i = $m.Groups[1].Value
    $new = "`r`n${i}Route::get('/inventory/import/review', [\App\Http\Controllers\InventoryImportController::class, 'review'])->name('import.review');" +
           "`r`n${i}Route::post('/inventory/import/confirm', [\App\Http\Controllers\InventoryImportController::class, 'confirm'])->name('import.confirm');"
    $routes = $routes.Insert($m.Index + $m.Length, $new)
}

# ---------- controller ----------
$php = @'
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

    private const KEY = 'inventory_import';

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
            'Content-Disposition' => 'attachment; filename="inventory-import-template.csv"',
        ]);
    }

    /** Step 1: read and check the file. Nothing is saved here. */
    public function store(Request $request)
    {
        $request->validate(['file' => 'required|file|max:5120|mimes:csv,txt,xlsx,xls']);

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

        $aliases = [
            'product' => 'name', 'product_name' => 'name', 'item_name' => 'name',
            'initial_stock' => 'stock_quantity', 'stock' => 'stock_quantity', 'quantity' => 'stock_quantity', 'qty' => 'stock_quantity',
            'price' => 'item_price', 'selling_price' => 'item_price',
        ];
        $header = array_map(function ($h) use ($aliases) {
            $h = preg_replace('/^\xEF\xBB\xBF/', '', (string) $h);
            $h = strtolower(preg_replace('/[\s\-]+/', '_', trim($h)));
            return $aliases[$h] ?? $h;
        }, array_shift($rows));

        if (! in_array('name', $header)) {
            return back()->with('error', 'The first row must contain a "name" column.');
        }

        $data = [];
        foreach ($rows as $i => $line) {
            $line = array_slice(array_pad($line, count($header), null), 0, count($header));
            if (trim(implode('', $line)) === '') {
                continue;
            }
            $data[$i + 2] = array_map(fn ($v) => trim((string) $v), array_combine($header, $line));
        }

        if (! $data) {
            return back()->with('error', 'The file has no data rows.');
        }

        session([self::KEY => ['file' => $file->getClientOriginalName(), 'rows' => $data]]);

        return redirect()->route('import.review');
    }

    /** Step 2: show the review page. */
    public function review()
    {
        if ($done = session('import_done')) {
            return view('inventory.import-review', ['done' => $done]);
        }

        $import = session(self::KEY);
        if (! $import) {
            return redirect()->route('import.index');
        }

        return view('inventory.import-review', [
            'done'  => null,
            'file'  => $import['file'],
            'items' => $this->analyze($import['rows']),
        ]);
    }

    /** Step 3: save only after every price change has a decision. */
    public function confirm(Request $request)
    {
        $import = session(self::KEY);
        if (! $import) {
            return redirect()->route('import.index')->with('error', 'Please upload the file again.');
        }

        $decisions = (array) $request->input('decisions', []);

        $result = DB::transaction(function () use ($import, $decisions) {
            $items = $this->analyze($import['rows']);

            foreach ($items as $n => $item) {
                if ($item['status'] === 'approval' && ! in_array($decisions[$n] ?? '', ['approve', 'reject'])) {
                    return null;
                }
            }

            $saved = [];
            $skipped = 0;
            foreach ($items as $n => $item) {
                if ($item['status'] === 'error') {
                    $skipped++;
                    continue;
                }

                $row = $item['row'];
                $note = 'Imported from ' . $import['file'];
                $priceNote = 'No price change';

                if (! $item['id']) {
                    $product = $this->createProduct($item);
                    $before = 0;
                    $priceNote = 'New product';
                } else {
                    $product = $this->products()->lockForUpdate()->findOrFail($item['id']);
                    $before = (float) $product->stock_quantity;
                    $changes = ['stock_quantity' => $before + $item['qty']];

                    if ($item['status'] === 'approval') {
                        if ($decisions[$n] === 'approve') {
                            $changes += $item['prices'];
                            $priceNote = 'Price updated';
                        } else {
                            $priceNote = 'Old price kept';
                        }
                    }
                    $product->update($changes);
                }

                if ($item['qty'] > 0) {
                    $this->logMovement($product, 'import', $item['qty'], $before, $before + $item['qty'], mb_substr($note, 0, 190));
                }

                $saved[] = [
                    'name' => $row['name'], 'added' => $item['qty'], 'before' => $before,
                    'after' => $before + $item['qty'], 'price' => (float) $product->item_price, 'note' => $priceNote,
                ];
            }

            return ['file' => $import['file'], 'rows' => $saved, 'skipped' => $skipped];
        });

        if (! $result) {
            return redirect()->route('import.review')->with('error', 'Approve or reject every price change first.');
        }

        session()->forget(self::KEY);

        return redirect()->route('import.review')->with('import_done', $result);
    }

    private function analyze(array $rows): array
    {
        $items = [];
        $seen = [];

        foreach ($rows as $n => $row) {
            $errors = [];
            $name = $row['name'] ?? '';
            $key = mb_strtolower($name);

            if ($name === '') {
                $errors[] = 'Missing product name';
            } elseif (isset($seen[$key])) {
                $errors[] = 'Same product as row ' . $seen[$key];
            } else {
                $seen[$key] = $n;
            }

            $nums = [];
            foreach (['stock_quantity' => 'quantity', 'item_price' => 'price', 'unit_price' => 'unit price', 'low_stock_threshold' => 'low stock level'] as $col => $label) {
                $v = str_replace([',', "\xE2\x82\xB1", ' '], '', $row[$col] ?? '');
                if ($v !== '' && (! is_numeric($v) || $v < 0)) {
                    $errors[] = "Invalid $label";
                    $v = '';
                }
                $nums[$col] = $v === '' ? null : (float) $v;
            }

            $existing = $name === '' ? null : $this->products()->whereRaw('LOWER(name) = ?', [$key])->first();

            if (! $existing) {
                if (($row['category'] ?? '') === '') {
                    $errors[] = 'Missing category';
                }
                if (! $nums['item_price']) {
                    $errors[] = 'Missing price';
                }
            }

            // Only prices that are filled in (above 0) and different count as a change
            $prices = [];
            if ($existing) {
                foreach (['item_price', 'unit_price'] as $col) {
                    if ($nums[$col] > 0 && abs($nums[$col] - (float) $existing->$col) >= 0.005) {
                        $prices[$col] = $nums[$col];
                    }
                }
            }

            $items[$n] = [
                'row'     => $row + ['name' => '', 'category' => ''],
                'nums'    => $nums,
                'qty'     => $nums['stock_quantity'] ?? 0,
                'id'      => $existing?->getKey(),
                'stock'   => $existing ? (float) $existing->stock_quantity : 0,
                'current' => $existing ? ['item_price' => (float) $existing->item_price, 'unit_price' => (float) $existing->unit_price] : [],
                'prices'  => $prices,
                'errors'  => $errors,
                'status'  => $errors ? 'error' : ($prices ? 'approval' : 'ready'),
            ];
        }

        return $items;
    }

    private function createProduct(array $item): Product
    {
        $row = $item['row'];
        $nums = $item['nums'];

        $data = [
            'name'                => $row['name'],
            'category'            => $row['category'],
            'unit'                => ($row['unit'] ?? '') ?: 'piece',
            'measurement_value'   => ($row['measurement_value'] ?? '') ?: null,
            'item_price'          => $nums['item_price'] ?? 0,
            'unit_price'          => $nums['unit_price'] ?? 0,
            'stock_quantity'      => $item['qty'],
            'low_stock_threshold' => $nums['low_stock_threshold'] ?? 5,
        ];

        if ($col = $this->ownerColumn()) {
            $data[$col] = $this->ownerValue($col);
        }

        return Product::create($data);
    }

    private function readCsv(string $path): array
    {
        $rows = [];
        $h = fopen($path, 'r');

        if (fread($h, 3) !== "\xEF\xBB\xBF") {
            rewind($h);
        }

        while (($data = fgetcsv($h)) !== false) {
            if ($data !== [null]) {
                $rows[] = $data;
            }
        }

        fclose($h);

        return $rows;
    }

    private function readSpreadsheet(string $path): array
    {
        if (! class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            throw new \RuntimeException('Excel import needs: composer require phpoffice/phpspreadsheet, or save your file as CSV.');
        }

        return \PhpOffice\PhpSpreadsheet\IOFactory::load($path)->getActiveSheet()->toArray(null, true, true, false);
    }
}
'@

# ---------- review page ----------
$blade = @'
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Review Imported Products - Track&amp;Tally</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:#e9eef6;color:#16294f;font-size:13px}
.page{max-width:1000px;margin:0 auto;padding:22px}
a{color:#16294f;font-weight:700;text-decoration:none}
.hero{background:#1f3b73;color:#fff;border-radius:16px;padding:22px 26px;margin:14px 0}
.hero p{margin-top:6px;opacity:.85}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:14px}
.box{background:#f5f8fc;border:1px solid #dbe3ee;border-radius:12px;padding:14px}
.box b{display:block;font-size:24px;margin-top:6px}
.wrap{background:#f5f8fc;border:1px solid #dbe3ee;border-radius:14px;overflow-x:auto}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:12px;border-bottom:1px solid #dbe3ee;vertical-align:top}
small{display:block;color:#66758c;margin-top:3px}
.tag{display:inline-block;padding:4px 9px;border-radius:7px;font-weight:800;font-size:11px;background:#e8f6ee;color:#1e8e5a}
.tag.approval{background:#fbf3de;color:#8a6410}.tag.error{background:#fdecea;color:#c0392b}
.btn{border:0;border-radius:10px;padding:11px 18px;font:800 12.5px inherit;font-family:inherit;cursor:pointer;background:#e0a919;color:#2b2000}
.btn:disabled{opacity:.5;cursor:not-allowed}
.btn.no{background:#fff;color:#c0392b;border:1px solid #f5c6c1}
.link{background:none;border:0;font:700 12px inherit;color:#16294f;text-decoration:underline;cursor:pointer;margin-top:6px}
.actions{display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-top:16px}
.alert{background:#fdecea;color:#c0392b;padding:12px;border-radius:10px;margin-bottom:12px}
dialog{border:0;border-radius:16px;padding:24px;width:min(340px,92vw);margin:auto;text-align:center;color:#16294f}
dialog::backdrop{background:rgba(10,20,40,.55)}
.two{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:14px 0}
.two b{display:block;font-size:19px;margin-top:4px}
</style>
</head>
<body>
<div class="page">
<a href="{{ route('import.index') }}">&larr; Upload another file</a>

@if($done)
    <div class="hero"><h1>Import saved</h1><p>File: {{ $done['file'] }} &middot; {{ count($done['rows']) }} saved, {{ $done['skipped'] }} skipped</p></div>
    <div class="wrap"><table>
        <tr><th>Product</th><th>Quantity added</th><th>Stock</th><th>Selling price</th><th>Result</th></tr>
        @foreach($done['rows'] as $r)
        <tr><td>{{ $r['name'] }}</td><td>+{{ $r['added'] + 0 }}</td><td>{{ $r['before'] + 0 }} &rarr; {{ $r['after'] + 0 }}</td>
            <td>&#8369;{{ number_format($r['price'], 2) }}</td><td>{{ $r['note'] }}</td></tr>
        @endforeach
    </table></div>
    <div class="actions"><a href="{{ url('/inventory') }}">Go to Inventory</a></div>
@else
    @php($count = array_count_values(array_column($items, 'status')))
    <div class="hero"><h1>Review Imported Products</h1><p>File: {{ $file }}. Nothing is saved until you press Confirm Import. Rows that need correction are skipped.</p></div>
    @if(session('error'))<div class="alert">{{ session('error') }}</div>@endif
    <div class="stats">
        <div class="box">Total rows<b>{{ count($items) }}</b></div>
        <div class="box">Ready<b>{{ $count['ready'] ?? 0 }}</b></div>
        <div class="box">Needs price approval<b>{{ $count['approval'] ?? 0 }}</b></div>
        <div class="box">Needs correction<b>{{ $count['error'] ?? 0 }}</b></div>
    </div>

    <form method="POST" action="{{ route('import.confirm') }}" id="form">
        @csrf
        <div class="wrap"><table>
            <tr><th>Row</th><th>Product</th><th>Category</th><th>Price</th><th>Quantity</th><th>Check</th></tr>
            @foreach($items as $n => $i)
            <tr>
                <td>{{ $n }}</td>
                <td>{{ $i['row']['name'] }}</td>
                <td>{{ $i['row']['category'] }}</td>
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
                    @if($i['status'] === 'approval')
                        <input type="hidden" name="decisions[{{ $n }}]" id="d{{ $n }}" class="decision">
                        <button type="button" class="link review" data-row="{{ $n }}" data-name="{{ $i['row']['name'] }}"
                            data-old="{{ number_format($i['current']['item_price'], 2) }}"
                            data-new="{{ number_format($i['prices']['item_price'] ?? $i['current']['item_price'], 2) }}"
                            data-unit="{{ isset($i['prices']['unit_price']) ? 'Unit price: ' . number_format($i['current']['unit_price'], 2) . ' to ' . number_format($i['prices']['unit_price'], 2) : '' }}">Review price</button>
                    @endif
                </td>
            </tr>
            @endforeach
        </table></div>
        <div class="actions">
            <button class="btn" id="confirm">Confirm Import</button>
            <a href="{{ route('import.index') }}">Cancel</a>
            <span id="left"></span>
        </div>
    </form>

    <dialog id="modal">
        <h3>Price Change Confirmation</h3>
        <p id="mName"></p>
        <div class="two"><div class="box">Current price<b id="mOld"></b></div><div class="box">Imported price<b id="mNew"></b></div></div>
        <small id="mUnit"></small>
        <p>Do you want to update the existing product price?</p>
        <div class="two"><button type="button" class="btn no" data-v="reject">Reject</button><button type="button" class="btn" data-v="approve">Approve</button></div>
        <small>Approve: price is updated and stock is added. Reject: old price is kept and stock is still added.</small>
    </dialog>

    <script>
    const modal = document.getElementById('modal');
    const $ = id => document.getElementById(id);
    let row;
    function refresh() {
        const left = [...document.querySelectorAll('.decision')].filter(e => !e.value).length;
        const usable = {{ count($items) - ($count['error'] ?? 0) }};
        $('confirm').disabled = left > 0 || usable === 0;
        $('left').textContent = left ? left + ' price change(s) still need your decision.' : '';
    }
    document.querySelectorAll('.review').forEach(b => b.onclick = () => {
        row = b.dataset.row;
        $('mName').textContent = b.dataset.name;
        $('mOld').textContent = '\u20B1' + b.dataset.old;
        $('mNew').textContent = '\u20B1' + b.dataset.new;
        $('mUnit').textContent = b.dataset.unit;
        modal.showModal();
    });
    modal.querySelectorAll('[data-v]').forEach(b => b.onclick = () => {
        $('d' + row).value = b.dataset.v;
        $('tag' + row).textContent = b.dataset.v === 'approve' ? 'Approved' : 'Rejected';
        modal.close();
        refresh();
    });
    $('form').onsubmit = () => { $('confirm').disabled = true; };
    refresh();
    </script>
@endif
</div>
</body>
</html>
'@

# ---------- write files ----------
[IO.File]::WriteAllText($ctrl, $php, $utf8)
[IO.File]::WriteAllText($review, $blade, $utf8)
[IO.File]::WriteAllText($web, $routes, $utf8)

# Upload page: "Check File" button, remove the old duplicate dropdown
$page = [IO.File]::ReadAllText($view)
$page = [regex]::Replace($page, '(?s)<div class="opt">.*?</div>', '')
$page = $page.Replace('Import File', 'Check File').Replace('Importing', 'Checking')
[IO.File]::WriteAllText($view, $page, $utf8)

php artisan route:clear
php artisan view:clear
Write-Host "DONE. Open /inventory/import and test. Backups: *.$stamp.bak" -ForegroundColor Green