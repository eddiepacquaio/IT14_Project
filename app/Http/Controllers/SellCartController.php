<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellCartController extends Controller
{
    private function getUserId()
    {
        return session('user_id');
    }

    public function add(Request $request, $id)
    {
        $userId = $this->getUserId();

        if (!$userId) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        $product = DB::table('products')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$product) {
            return redirect()->route('sell.index')
                ->with('error', 'Product not found.');
        }

        $quantity = max(1, (float) $request->input('quantity', 1));
        $stock = (float) $product->stock_quantity;

        if ($stock <= 0) {
            return redirect()->route('sell.index')
                ->with('error', 'This product is out of stock.');
        }

        $cart = session()->get('sell_cart', []);

        $currentQuantity = isset($cart[$id])
            ? (float) $cart[$id]['quantity']
            : 0;

        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > $stock) {
            return redirect()->route('sell.index')
                ->with('error', 'Not enough stock available for ' . $product->name . '.');
        }

        $cart[$id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->item_price,
            'quantity' => $newQuantity,
            'unit' => $product->unit ?? 'Piece',
            'mode' => 'item',
        ];

        session()->put('sell_cart', $cart);

        return redirect()->route('sell.index')
            ->with('success', $product->name . ' added to cart.');
    }

    public function update(Request $request, $id)
    {
        $userId = $this->getUserId();

        if (!$userId) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        $request->validate([
            'quantity' => 'required|numeric|min:1',
        ]);

        $cart = session()->get('sell_cart', []);

        if (!isset($cart[$id])) {
            return redirect()->route('sell.index')
                ->with('error', 'Product is not in your cart.');
        }

        $product = DB::table('products')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$product) {
            unset($cart[$id]);
            session()->put('sell_cart', $cart);

            return redirect()->route('sell.index')
                ->with('error', 'Product not found. It was removed from your cart.');
        }

        $quantity = (float) $request->input('quantity');
        $stock = (float) $product->stock_quantity;

        if ($quantity > $stock) {
            return redirect()->route('sell.index')
                ->with('error', 'Only ' . number_format($stock, 2) . ' ' . ($product->unit ?? 'Piece') . ' available for ' . $product->name . '.');
        }

        $cart[$id]['quantity'] = $quantity;
        $cart[$id]['price'] = (float) $product->item_price;
        $cart[$id]['name'] = $product->name;
        $cart[$id]['unit'] = $product->unit ?? 'Piece';

        session()->put('sell_cart', $cart);

        return redirect()->route('sell.index')
            ->with('success', 'Cart quantity updated.');
    }

    public function remove($id)
    {
        $cart = session()->get('sell_cart', []);

        unset($cart[$id]);

        session()->put('sell_cart', $cart);

        return redirect()->route('sell.index')
            ->with('success', 'Product removed from cart.');
    }

    public function clear()
    {
        session()->forget('sell_cart');

        return redirect()->route('sell.index')
            ->with('success', 'Cart cleared successfully.');
    }

    // Legacy route compatibility.
    // The cart is now displayed on the Sell page.
    public function index()
    {
        return redirect()->route('sell.index');
    }
}
