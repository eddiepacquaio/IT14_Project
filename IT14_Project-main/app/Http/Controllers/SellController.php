<?php

namespace App\Http\Controllers;





use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SellController extends Controller
{
    public function index(Request $request)
    {
        $userId = session('user_id');

        if (!$userId) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        $search = trim($request->query('search', ''));

        // GET PRODUCTS WITH THEIR ASSIGNED DATABASE CATEGORY
        $products = DB::table('products')
            ->leftJoin('categories', function ($join) use ($userId): void {
                $join->on('products.category_id', '=', 'categories.id')
                    ->where('categories.user_id', '=', $userId);
            })
            ->where('products.user_id', $userId)
            ->select([
                'products.*',
                'categories.id as category_id',
                'categories.name as category_name',
            ])
            ->orderBy('products.name', 'asc')
            ->get();

        $categoryCards = collect();
        $categoryNames = DB::table('categories')
            ->where('user_id', $userId)
            ->orderBy('name')
            ->get();

        foreach ($categoryNames as $category) {
            $count = $products->filter(function ($product) use ($category): bool {
                return (int) ($product->category_id ?? 0) === (int) $category->id
                    || (
                        empty($product->category_id)
                        && strcasecmp(trim((string) ($product->category ?? '')), $category->name) === 0
                    )
                    || (
                        mb_strtolower($category->name) === 'other'
                        && empty($product->category_id)
                        && trim((string) ($product->category ?? '')) === ''
                    );
            })->count();

            $categoryCards->push([
                'key' => 'category-'.$category->id,
                'name' => $category->name,
                'count' => $count,
            ]);
        }

        $knownNames = $categoryCards->pluck('name')
            ->map(fn (string $name): string => mb_strtolower(trim($name)))
            ->all();

        foreach ($products as $product) {
            $legacyName = trim((string) ($product->category_name
                ?: $product->category
                ?: 'Other'));

            if (
                empty($product->category_id)
                && $legacyName !== ''
                && ! in_array(mb_strtolower($legacyName), $knownNames, true)
            ) {
                $categoryCards->push([
                    'key' => 'legacy-'.Str::slug($legacyName, '-'),
                    'name' => $legacyName,
                    'count' => $products->filter(function ($item) use ($legacyName): bool {
                        return empty($item->category_id)
                            && strcasecmp(trim((string) ($item->category ?? '')), $legacyName) === 0;
                    })->count(),
                ]);
                $knownNames[] = mb_strtolower($legacyName);
            }
        }

        $categoryCards = $categoryCards
            ->filter(fn (array $category): bool => $category['count'] > 0)
            ->values();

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
            'debtors',
            'categoryCards'
        ));
    }
}
