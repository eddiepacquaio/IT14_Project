<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellApiController extends Controller
{
    private function userId()
    {
        return Auth::id() ?? session('user_id');
    }

    private function product($id)
    {
        return DB::table('products')
            ->where('id', $id)
            ->where('user_id', $this->userId())
            ->first();
    }

    private function state(string $message = '', bool $ok = true, int $status = 200): JsonResponse
    {
        $cart  = session()->get('sell_cart', []);
        $items = [];
        $qty   = 0;
        $total = 0;

        foreach ($cart as $key => $item) {
            $q = (int) ($item['quantity'] ?? 0);
            $p = (float) ($item['unit_price'] ?? 0);

            $items[] = [
                'id'    => (int) ($item['product_id'] ?? $key),
                'name'  => $item['name'] ?? $item['product_name'] ?? 'Product',
                'price' => $p,
                'qty'   => $q,
            ];

            $qty   += $q;
            $total += $p * $q;
        }

        return response()->json([
            'ok'       => $ok,
            'message'  => $message,
            'items'    => $items,
            'totalQty' => $qty,
            'total'    => round($total, 2),
        ], $status);
    }

    public function add(Request $request, $id)
    {
        if (!$this->userId()) {
            return $this->state('Please log in again.', false, 401);
        }

        $product = $this->product($id);

        if (!$product) {
            return $this->state('Product not found.', false, 404);
        }

        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart     = session()->get('sell_cart', []);
        $key      = (string) $product->id;
        $existing = (int) ($cart[$key]['quantity'] ?? 0);

        if ($existing + $quantity > (float) $product->stock_quantity) {
            return $this->state('Not enough stock available.', false, 422);
        }

        $cart[$key] = [
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'name'         => $product->name,
            'unit_price'   => (float) $product->unit_price,
            'quantity'     => $existing + $quantity,
        ];

        session()->put('sell_cart', $cart);

        return $this->state('Added to cart.');
    }

    public function update(Request $request, $id)
    {
        if (!$this->userId()) {
            return $this->state('Please log in again.', false, 401);
        }

        $quantity = (int) $request->input('quantity', 0);
        $cart     = session()->get('sell_cart', []);
        $key      = (string) $id;

        if ($quantity <= 0) {
            unset($cart[$key]);
            session()->put('sell_cart', $cart);
            return $this->state('');
        }

        $product = $this->product($id);

        if (!$product) {
            unset($cart[$key]);
            session()->put('sell_cart', $cart);
            return $this->state('Product not found.', false, 404);
        }

        if ($quantity > (float) $product->stock_quantity) {
            return $this->state('Quantity exceeds available stock.', false, 422);
        }

        $cart[$key] = [
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'name'         => $product->name,
            'unit_price'   => (float) $product->unit_price,
            'quantity'     => $quantity,
        ];

        session()->put('sell_cart', $cart);

        return $this->state('');
    }

    public function remove($id)
    {
        $cart = session()->get('sell_cart', []);
        unset($cart[(string) $id]);
        session()->put('sell_cart', $cart);

        return $this->state('');
    }

    public function clear()
    {
        session()->forget('sell_cart');

        return $this->state('Cart cleared.');
    }
}