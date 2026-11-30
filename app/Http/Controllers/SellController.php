<?php

namespace App\Http\Controllers;





use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SellController extends Controller
{
    public function index(Request $request)
    {
        $userId = session('user_id');

        if (!$userId) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        $search = trim($request->query('search', ''));

        // GET PRODUCTS
        $products = DB::table('products')
            ->where('user_id', $userId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('category', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('name', 'asc')
            ->get();

        // GET CART
        $cart = session()->get('sell_cart', []);

        // COMPUTE TOTAL
        $total = collect($cart)->sum(function ($item) {
            return (float) ($item['price'] ?? 0)
                * (float) ($item['quantity'] ?? 0);
        });

        // COMPUTE CART QUANTITY
        $cartQuantity = collect($cart)->sum(function ($item) {
            return (float) ($item['quantity'] ?? 0);
        });

        // GET DEBTORS FOR CHECKOUT MODAL
        $debtorsQuery = DB::table('debtors')
            ->where('user_id', $userId);

        if (Schema::hasColumn('debtors', 'deleted_at')) {
            $debtorsQuery->whereNull('deleted_at');
        }

        $debtors = $debtorsQuery
            ->orderBy('full_name', 'asc')
            ->get();

        return view('sell.index', compact(
            'products',
            'search',
            'cart',
            'total',
            'cartQuantity',
            'debtors'
        ));
    }
}
