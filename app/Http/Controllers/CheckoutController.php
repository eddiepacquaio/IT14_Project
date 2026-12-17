<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('sell_cart', []);

        if (empty($cart)) {
            return redirect()->route('sell.index')
                ->with('error', 'Your cart is empty.');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['unit_price'] * $item['quantity'];
        });

        $debtors = DB::table('debtors')
            ->where('user_id', (Auth::id() ?? session('user_id')))
            ->whereNull('deleted_at')
            ->orderBy('full_name')
            ->get();

        return view('sell.checkout', compact('cart', 'total', 'debtors'));
    }

    public function complete(Request $request)
    {
        $request->validate([
            'sale_type' => 'required|in:cash,credit',
            'customer_name' => 'nullable|string|max:255',
            'debtor_id' => 'nullable|integer',
            'payment_method' => 'nullable|string|max:50',
            'payment_provider' => 'nullable|string|max:100',
            'payment_reference' => 'nullable|string|max:255',
        ]);

        $cart = session()->get('sell_cart', []);

        if (empty($cart)) {
            return redirect()->route('sell.index')
                ->with('error', 'Your cart is empty.');
        }

        if ($request->sale_type === 'credit' && !$request->debtor_id) {
            return back()->withErrors([
                'debtor_id' => 'Please select a debtor for a credit sale.'
            ])->withInput();
        }

        $saleId = DB::transaction(function () use ($request, $cart) {
            $userId = Auth::id() ?? session('user_id');
            $total = 0;

            foreach ($cart as $item) {
                $total += $item['unit_price'] * $item['quantity'];
            }

            $debtor = null;
            $currentBalance = 0;

            if ($request->sale_type === 'credit') {
                $debtor = DB::table('debtors')
                    ->where('id', $request->debtor_id)
                    ->where('user_id', $userId)
                    ->whereNull('deleted_at')
                    ->first();

                if (!$debtor) {
                    throw new \RuntimeException('Selected debtor does not exist.');
                }

                $currentBalance = $this->getBalance($debtor->id, $userId);

                // Check the existing balance plus this sale against the limit
                if (
                    $debtor->credit_limit > 0 &&
                    $currentBalance + $total > (float) $debtor->credit_limit
                ) {
                    throw new \RuntimeException('Sale exceeds the debtor credit limit.');
                }
            }

            $saleId = DB::table('sales')->insertGetId([
                'user_id' => $userId,
                'debtor_id' => $debtor->id ?? null,
                'sale_type' => $request->sale_type,
                'total_amount' => $total,
                'customer_name' => $debtor->full_name ?? $request->customer_name,
                'payment_method' => $request->sale_type === 'cash'
                    ? ($request->payment_method ?: 'cash')
                    : 'credit',
                'payment_provider' => $request->payment_provider,
                'payment_reference' => $request->payment_reference,
                'created_at' => now(),
            ]);

            $soldItems = [];

            foreach ($cart as $item) {
                $product = DB::table('products')
                    ->where('id', $item['product_id'])
                    ->where('user_id', $userId)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw new \RuntimeException('A product in your cart no longer exists.');
                }

                if ((int) $product->stock_quantity < (int) $item['quantity']) {
                    throw new \RuntimeException('Insufficient stock for ' . $product->name);
                }

                DB::table('products')
                    ->where('id', $product->id)
                    ->decrement('stock_quantity', $item['quantity']);

                DB::table('sale_items')->insert([
                    'sale_id' => $saleId,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                ]);

                $soldItems[] = $product->name . ' x' . $item['quantity'];
            }

            // Record the utang in the debtor's transaction history
            if ($debtor) {
                $data = [
                    'user_id' => $userId,
                    'debtor_id' => $debtor->id,
                    'sale_id' => $saleId,
                    'type' => 'credit',
                    'transaction_type' => 'credit_purchase',
                    'amount' => $total,
                    'balance' => $currentBalance + $total,
                    'balance_after' => $currentBalance + $total,
                    'description' => implode(', ', $soldItems),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Keep only the columns that the table actually has
                $columns = Schema::getColumnListing('transactions');

                DB::table('transactions')->insert(
                    array_intersect_key($data, array_flip($columns))
                );
            }

            return $saleId;
        });

        session()->forget('sell_cart');

        return redirect()->route('sell.receipt', $saleId)
            ->with('success', 'Sale completed successfully!');
    }

    public function receipt($id)
    {
        $sale = DB::table('sales')
            ->where('id', $id)
            ->where('user_id', (Auth::id() ?? session('user_id')))
            ->first();

        abort_if(!$sale, 404);

        $items = DB::table('sale_items')
            ->where('sale_id', $sale->id)
            ->get();

        $total = $items->sum(function ($item) {
            return $item->unit_price * $item->quantity;
        });

        return view('sell.receipt', compact('sale', 'items', 'total'));
    }

    private function getBalance($debtorId, $userId): float
    {
        $sum = fn (string $type) => (float) DB::table('transactions')
            ->where('user_id', $userId)
            ->where('debtor_id', $debtorId)
            ->where('type', $type)
            ->sum('amount');

        return max(0, $sum('credit') - $sum('payment'));
    }
}