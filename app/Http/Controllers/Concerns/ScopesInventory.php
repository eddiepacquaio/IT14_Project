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
