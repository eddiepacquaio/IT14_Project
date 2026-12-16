<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Make sure the user is logged in.
        $userId = session('user_id');

        if (!$userId) {
            return redirect('/login');
        }

        $today = now()->toDateString();

        // Get today's sales.
        $todaySales = DB::table('sales')
            ->where('user_id', $userId)
            ->whereDate('created_at', $today)
            ->get();

        $cashSales = $todaySales
            ->where('sale_type', 'cash')
            ->sum('total_amount');

        $utangSales = $todaySales
            ->where('sale_type', 'credit')
            ->sum('total_amount');

        $totalSales = $cashSales + $utangSales;

        // Get the number of items sold today.
        $itemsSold = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.user_id', $userId)
            ->whereDate('sales.created_at', $today)
            ->sum('sale_items.quantity');

        // Calculate outstanding utang:
        // Credit transactions increase the balance.
        // Payment transactions decrease the balance.
        $outstanding = DB::table('transactions')
            ->where('user_id', $userId)
            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN type = 'credit' THEN amount
                            WHEN type = 'payment' THEN -amount
                            ELSE 0
                        END
                    ), 0
                ) as balance
            ")
            ->value('balance');

        // Get products that are low in stock but not out of stock.
        $lowStockProducts = DB::table('products')
            ->where('user_id', $userId)
            ->where('stock_quantity', '>', 0)
            ->whereRaw('stock_quantity <= COALESCE(low_stock_threshold, 5)')
            ->get();

        // Get products with zero or negative stock.
        $outOfStockProducts = DB::table('products')
            ->where('user_id', $userId)
            ->where('stock_quantity', '<=', 0)
            ->get();

        $stats = [
            'todaySales' => $totalSales,
            'cashSales' => $cashSales,
            'utangSales' => $utangSales,
            'outstanding' => $outstanding ?? 0,
            'itemsSold' => $itemsSold,
            'lowStockCount' => $lowStockProducts->count(),
            'outOfStockCount' => $outOfStockProducts->count(),
        ];

        return view('dashboard.index', [
            'stats' => $stats,
            'storeName' => session('store_name', 'My Store'),
            'ownerName' => session('owner_name', ''),
            'todayLabel' => now()->format('l, F j'),
        ]);
    }
}
