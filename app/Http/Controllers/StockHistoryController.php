<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockHistoryController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id() ?? session('user_id');
        abort_unless($userId, 403);

        $movements = StockMovement::with('product')
            ->whereHas('product', fn ($q) => $q->where('user_id', $userId))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->whereHas('product', fn ($p) =>
                    $p->where('name', 'like', '%' . $request->search . '%'));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('inventory.stock-history', compact('movements'));
    }
}