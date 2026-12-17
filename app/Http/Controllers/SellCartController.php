<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellCartController extends Controller
{
    public function index()
    {
        $cart = collect(session()->get('sell_cart', []))->map(function ($item) {
            $item['name']         = $item['name'] ?? $item['product_name'] ?? 'Product';
            $item['product_name'] = $item['product_name'] ?? $item['name'];
            $item['id']           = $item['id'] ?? $item['product_id'] ?? null;
            $item['price']        = $item['price'] ?? $item['unit_price'] ?? 0;
            return $item;
        })->all();

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['unit_price'] * $item['quantity'];
        });

        return view('sell.cart', compact('cart', 'subtotal') + [
            'total' => $subtotal,
            'cartCount' => collect($cart)->sum('quantity'),
        ]);
    }

    public function add(Request $request, $id)
    {
        $product = DB::table('products')
            ->where('id', $id)
            ->where('user_id', (Auth::id() ?? session('user_id')))
            ->first();

        if (!$product) {
            return back()->with('error', 'Product not found.');
        }

        $quantity = max(1, (int) $request->input('quantity', 1));

        $cart = session()->get('sell_cart', []);

        $key = (string) $product->id;

        $existingQuantity = $cart[$key]['quantity'] ?? 0;

        $stock = (int) $product->stock_quantity;

        if ($existingQuantity + $quantity > $stock) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart[$key] = [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'name' => $product->name,
            'unit_price' => (float) $product->unit_price,
            'quantity' => $existingQuantity + $quantity,
        ];

        session()->put('sell_cart', $cart);

        return back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('sell_cart', []);

        if (!isset($cart[$id])) {
            return back()->with('error', 'Product not found in cart.');
        }

        $product = DB::table('products')
            ->where('id', $id)
            ->where('user_id', (Auth::id() ?? session('user_id')))
            ->first();

        if (!$product) {
            unset($cart[$id]);
            session()->put('sell_cart', $cart);

            return back()->with('error', 'Product not found.');
        }

        if ($request->quantity > $product->stock_quantity) {
            return back()->with('error', 'Quantity exceeds available stock.');
        }

        $cart[$id]['quantity'] = (int) $request->quantity;

        session()->put('sell_cart', $cart);

        return back()->with('success', 'Cart updated.');
    }

    public function remove($id)
    {
        $cart = session()->get('sell_cart', []);

        unset($cart[$id]);

        session()->put('sell_cart', $cart);

        return back()->with('success', 'Product removed from cart.');
    }

    public function clear()
    {
        session()->forget('sell_cart');

        return back()->with('success', 'Cart cleared.');
    }
}
