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
            'price' => 'item_price', 'selling_price' => 'item_price', 'product_category' => 'category', 'category_name' => 'category',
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
            'done'      => null,
            'file'      => $import['file'],
            'items'     => $this->analyze($import['rows']),
            'decisions' => $import['decisions'] ?? [],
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
                    if (empty($product->category) && ($row['category'] ?? '') !== '') { $changes['category'] = $row['category']; }

                    if ($item['status'] === 'approval') {
                        if ($decisions[$n] === 'approve') {
                            $changes += $item['prices'];
                            if ((float) $product->unit_price <= 0 && isset($changes['item_price'])) { $changes['unit_price'] = $changes['item_price']; }
                            $priceNote = 'Change applied';
                        } else {
                            $priceNote = 'Original kept';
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

    public function update(Request $request)
    {
        $import = session(self::KEY);
        if (! $import) {
            return redirect()->route('import.index');
        }

        $import['decisions'] = (array) $request->input('decisions', []);

        if ($request->filled('fill_category')) {
            foreach ($import['rows'] as $n => $row) {
                if (($row['category'] ?? '') === '') {
                    $import['rows'][$n]['category'] = trim($request->input('fill_category'));
                }
            }
        }

        $del = $request->input('delete_row');
        if ($del !== null) {
            unset($import['rows'][$del], $import['decisions'][$del]);
            if (! $import['rows']) {
                session()->forget(self::KEY);
                return redirect()->route('import.index');
            }
        }

        $n = $request->input('row');
        if ($n !== null && isset($import['rows'][$n])) {
            foreach (['name', 'category', 'item_price', 'stock_quantity'] as $field) {
                $import['rows'][$n][$field] = trim((string) $request->input($field));
            }
            unset($import['decisions'][$n]);
        }

        session([self::KEY => $import]);

        return redirect()->route('import.review');
    }

    private function analyze(array $rows): array
    {
        $items = [];
        $seen  = []; // name => ['row' => first row number, 'category' => its category]

        foreach ($rows as $n => $row) {
            $name     = $row['name'] ?? '';
            $category = mb_strtolower($row['category'] ?? '');
            $key      = mb_strtolower($name);
            $errors   = [];

            // Same name AND same category as an earlier row: leave it out of the review.
            // Only the first one is kept.
            if ($name !== '' && isset($seen[$key]) && $seen[$key]['category'] === $category) {
                continue;
            }

            if ($name === '') {
                $errors[] = 'Missing product name';
            } elseif (isset($seen[$key])) {
                // Same name but a different category: still a conflict, so ask for correction
                $errors[] = 'Same product as row ' . $seen[$key]['row'] . ' (different category)';
            } else {
                $seen[$key] = ['row' => $n, 'category' => $category];
            }

            $nums     = $this->parseNumbers($row, $errors);
            $existing = $name === '' ? null : $this->products()->whereRaw('LOWER(name) = ?', [$key])->first();

            if (! $existing) {
                if (($row['category'] ?? '') === '') {
                    $errors[] = 'Missing category';
                }
                if (! $nums['item_price']) {
                    $errors[] = 'Missing price';
                }
            }

            $changes = $existing ? $this->detectChanges($row, $nums, $existing) : [];

            $items[$n] = [
                'row'     => $row + ['name' => '', 'category' => ''],
                'nums'    => $nums,
                'qty'     => $nums['stock_quantity'] ?? 0,
                'id'      => $existing?->getKey(),
                'stock'   => $existing ? (float) $existing->stock_quantity : 0,
                'current' => $existing ? [
                    'category'   => (string) $existing->category,
                    'item_price' => (float) $existing->item_price,
                    'unit_price' => (float) $existing->unit_price,
                ] : [],
                'prices'  => $changes,
                'errors'  => $errors,
                'status'  => $errors ? 'error' : ($changes ? 'approval' : 'ready'),
            ];
        }

        return $items;
    }

    /** Clean and validate the numeric columns. Adds to $errors by reference. */
    private function parseNumbers(array $row, array &$errors): array
    {
        $columns = [
            'stock_quantity'      => 'quantity',
            'item_price'          => 'price',
            'unit_price'          => 'unit price',
            'low_stock_threshold' => 'low stock level',
        ];

        $nums = [];
        foreach ($columns as $col => $label) {
            $v = str_replace([',', "\xE2\x82\xB1", ' '], '', $row[$col] ?? '');

            if ($v !== '' && (! is_numeric($v) || $v < 0)) {
                $errors[] = "Invalid $label";
                $v = '';
            }

            $nums[$col] = $v === '' ? null : (float) $v;
        }

        return $nums;
    }

    /** Only prices that are filled in (above 0) and different, or a different category, count as a change. */
    private function detectChanges(array $row, array $nums, $existing): array
    {
        $changes = [];

        foreach (['item_price', 'unit_price'] as $col) {
            if ($nums[$col] > 0 && abs($nums[$col] - (float) $existing->$col) >= 0.005) {
                $changes[$col] = $nums[$col];
            }
        }

        $newCategory = $row['category'] ?? '';
        if (! empty($existing->category) && $newCategory !== ''
            && mb_strtolower($newCategory) !== mb_strtolower($existing->category)) {
            $changes['category'] = $newCategory;
        }

        return $changes;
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
            'unit_price'          => $nums['unit_price'] ?: ($nums['item_price'] ?? 0),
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