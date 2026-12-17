<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->where('user_id', (Auth::id() ?? session('user_id')))
            ->orderBy('name')
            ->get();

        $cart = session()->get('sell_cart', []);

        $cartCount = collect($cart)->sum('quantity');

        return view('sell.index', compact(
            'products',
            'cartCount'
        ));
    }
}
