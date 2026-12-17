<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryToolsController extends Controller
{
    private function uid()
    {
        $id = auth()->id() ?? session('user_id');
        abort_unless($id, 403);
        return $id;
    }

    private function products()
    {
        return DB::table('products')->where('user_id', $this->uid());
    }

    private function log($name, $qty, $source)
    {
        DB::table('stock_history')->insert(['user_id' => $this->uid(), 'product_name' => $name,
            'quantity' => $qty, 'source' => $source, 'created_at' => now(), 'updated_at' => now()]);
    }

    public function show($page)
    {
        return view('inventory.tools', [
            'page' => $page,
            'products' => $this->products()->orderBy('name')->get(),
            'history' => $page === 'history'
                ? DB::table('stock_history')->where('user_id', $this->uid())->latest('id')->limit(200)->get()
                : collect(),
        ]);
    }

    private function addRows(array $rows, $source)
    {
        $count = 0;
        DB::transaction(function () use ($rows, $source, &$count) {
            foreach ($rows as $r) {
                $name = trim($r['name'] ?? '');
                $cat = trim($r['category'] ?? '') ?: 'Uncategorized';
                $qty = (float) ($r['quantity'] ?? 0);
                $price = (float) ($r['price'] ?? 0);
                if ($name === '' || $qty <= 0 || $price < 0) continue;

                $p = $this->products()->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                    ->whereRaw('LOWER(category) = ?', [mb_strtolower($cat)])->first();

                if ($p) {
                    $this->products()->where('id', $p->id)->increment('stock_quantity', $qty);
                } else {
                    DB::table('products')->insert(['user_id' => $this->uid(), 'name' => $name, 'category' => $cat,
                        'unit' => 'pcs', 'measurement_value' => 1, 'item_price' => $price, 'unit_price' => $price,
                        'stock_quantity' => $qty, 'low_stock_threshold' => 5, 'created_at' => now(), 'updated_at' => now()]);
                }
                $this->log($name, $qty, $source);
                $count++;
            }
        });
        return back()->with('success', $count . ' product(s) saved.');
    }

    public function bulkAdd(Request $request)
    {
        return $this->addRows((array) $request->input('rows', []), 'Bulk Add');
    }

    public function import(Request $request)
    {
        $request->validate(['csv' => 'required|file|mimes:csv,txt|max:2048']);
        $lines = array_map('str_getcsv', file($request->file('csv')->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
        array_shift($lines);
        $rows = array_map(fn ($l) => ['name' => $l[0] ?? '', 'category' => $l[1] ?? '',
            'quantity' => $l[2] ?? 0, 'price' => $l[3] ?? 0], $lines);
        return $this->addRows($rows, 'CSV Import');
    }

    public function restock(Request $request)
    {
        $count = 0;
        foreach ((array) $request->input('qty', []) as $id => $qty) {
            if ((float) $qty <= 0) continue;
            $p = $this->products()->where('id', $id)->first();
            if (!$p) continue;
            $this->products()->where('id', $id)->increment('stock_quantity', (float) $qty);
            $this->log($p->name, (float) $qty, 'Restock');
            $count++;
        }
        return back()->with('success', $count . ' product(s) restocked.');
    }

    public function renameCategory(Request $request)
    {
        $data = $request->validate(['old' => 'required|string', 'new' => 'required|string|max:255']);
        $this->products()->where('category', $data['old'])->update(['category' => trim($data['new'])]);
        return back()->with('success', 'Category updated.');
    }
}