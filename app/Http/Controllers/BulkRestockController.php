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
