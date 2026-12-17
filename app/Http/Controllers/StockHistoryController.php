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
