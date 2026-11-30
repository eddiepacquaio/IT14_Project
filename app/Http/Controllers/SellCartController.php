<?php

namespace App\Http\Controllers;



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellCartController extends Controller
{
    private function getUserId()
    {
        return session('user_id');
    }

    /**
     * Compute cart totals.
     */
    private function totals(array $cart): array
    {
        $total = 0;
        $quantity = 0;

        foreach ($cart as $item) {
            $q = (float) ($item['quantity'] ?? 0);
            $total += (float) ($item['price'] ?? 0) * $q;
            $quantity += $q;
        }

        return [
            'total'        => $total,
            'cartQuantity' => $quantity,
            'cartCount'    => count($cart),
        ];
    }

    /**
     * Error response: JSON for fetch/AJAX requests, redirect for normal requests.
     */
    private function fail(Request $request, string $message, int $status = 422)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        return redirect()->route('sell.index')->with('error', $message);
    }

    /**
     * Success response: JSON for fetch/AJAX requests, redirect for normal requests.
     */
    private function done(Request $request, string $message, array $cart, array $extra = [])
    {
        if ($request->expectsJson()) {
            return response()->json(array_merge([
                'success' => true,
                'message' => $message,
            ], $this->totals($cart), $extra));
        }

        return redirect()->route('sell.index')->with('success', $message);
    }

    private function unauthenticated(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Please log in first.',
            ], 401);
        }

        return redirect('/login')->with('error', 'Please log in first.');
    }

    public function add(Request $request, $id)
    {
        $userId = $this->getUserId();

        if (!$userId) {
            return $this->unauthenticated($request);
        }

        $product = DB::table('products')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$product) {
            return $this->fail($request, 'Product not found.', 404);
        }

        $quantity = max(1, (float) $request->input('quantity', 1));
        $stock = (float) $product->stock_quantity;

        if ($stock <= 0) {
            return $this->fail($request, 'This product is out of stock.');
        }

        $cart = session()->get('sell_cart', []);

        $currentQuantity = isset($cart[$id])
            ? (float) $cart[$id]['quantity']
            : 0;

        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > $stock) {
            return $this->fail($request, 'Not enough stock available for ' . $product->name . '.');
        }

        $cart[$id] = [
            'product_id' => $product->id,
            'name'       => $product->name,
            'price'      => (float) $product->item_price,
            'quantity'   => $newQuantity,
            'unit'       => $product->unit ?? 'Piece',
            'mode'       => 'item',
        ];

        session()->put('sell_cart', $cart);

        return $this->done($request, $product->name . ' added to cart.', $cart, [
            'quantity' => $newQuantity,
        ]);
    }

    public function update(Request $request, $id)
    {
        $userId = $this->getUserId();

        if (!$userId) {
            return $this->unauthenticated($request);
        }

        $request->validate([
            'quantity' => 'required|numeric|min:1',
        ]);

        $cart = session()->get('sell_cart', []);

        if (!isset($cart[$id])) {
            return $this->fail($request, 'Product is not in your cart.', 404);
        }

        $product = DB::table('products')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$product) {
            unset($cart[$id]);
            session()->put('sell_cart', $cart);

            return $this->fail($request, 'Product not found. It was removed from your cart.', 404);
        }

        $quantity = (float) $request->input('quantity');
        $stock = (float) $product->stock_quantity;

        if ($quantity > $stock) {
            return $this->fail(
                $request,
                'Only ' . rtrim(rtrim(number_format($stock, 2, '.', ''), '0'), '.') . ' ' . ($product->unit ?? 'Piece') . ' available for ' . $product->name . '.'
            );
        }

        $cart[$id]['quantity'] = $quantity;
        $cart[$id]['price'] = (float) $product->item_price;
        $cart[$id]['name'] = $product->name;
        $cart[$id]['unit'] = $product->unit ?? 'Piece';

        session()->put('sell_cart', $cart);

        return $this->done($request, 'Cart quantity updated.', $cart, [
            'quantity' => $quantity,
        ]);
    }

    public function remove(Request $request, $id)
    {
        $cart = session()->get('sell_cart', []);

        unset($cart[$id]);

        session()->put('sell_cart', $cart);

        return $this->done($request, 'Product removed from cart.', $cart, [
            'quantity' => 0,
        ]);
    }

    public function clear(Request $request)
    {
        session()->forget('sell_cart');

        return $this->done($request, 'Cart cleared successfully.', []);
    }

    // Legacy route compatibility.
    // The cart is now displayed on the Sell page.
    public function index()
    {
        return redirect()->route('sell.index');
    }
}