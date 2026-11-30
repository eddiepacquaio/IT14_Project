<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DebtorTransactionsController extends Controller
{
    public function index(Request $request)
    {
        // Get the currently logged-in debtor.
        $debtorId = session('debtor_id');

        if (!$debtorId) {
            return redirect()->route('debtor.login')
                ->withErrors(['login' => 'Please log in first.']);
        }

        // Verify that the debtor account exists.
        $debtor = DB::table('debtors')
            ->where('id', $debtorId)
            ->whereNull('deleted_at')
            ->first();

        if (!$debtor) {
            session()->forget([
                'debtor_id',
                'debtor_name',
                'debtor_contact',
            ]);

            return redirect()->route('debtor.login')
                ->withErrors(['login' => 'Debtor account not found.']);
        }

        // Check whether the transactions table is available.
        if (
            !Schema::hasTable('transactions') ||
            !Schema::hasColumn('transactions', 'debtor_id')
        ) {
            return view('debtor.transactions', [
                'debtor' => $debtor,
                'transactions' => collect(),
                'transactionTypes' => collect(),
                'totalTransactions' => 0,
                'totalAmount' => 0,
                'allTransactionsCount' => 0,
                'allTransactionsAmount' => 0,
                'tableUnavailable' => true,
            ]);
        }

        $availableColumns = [
            'id',
            'debtor_id',
            'type',
            'amount',
            'description',
            'product_id',
            'quantity',
            'payment_method',
            'payment_provider',
            'payment_reference',
            'created_at',
        ];

        $selectColumns = array_values(array_filter(
            $availableColumns,
            fn ($column) => Schema::hasColumn('transactions', $column)
        ));

        $query = DB::table('transactions')
            ->where('debtor_id', $debtorId);

        // Search transactions.
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $searchableColumns = [
                'description',
                'type',
                'payment_method',
                'payment_provider',
                'payment_reference',
            ];

            $searchableColumns = array_filter(
                $searchableColumns,
                fn ($column) => Schema::hasColumn('transactions', $column)
            );

            if (!empty($searchableColumns)) {
                $query->where(function ($q) use (
                    $search,
                    $searchableColumns
                ) {
                    foreach ($searchableColumns as $column) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                });
            }
        }

        // Filter by transaction type.
        if (
            $request->filled('type') &&
            Schema::hasColumn('transactions', 'type')
        ) {
            $query->where('type', $request->input('type'));
        }

        $totalTransactions = (clone $query)->count();

        $totalAmount = Schema::hasColumn('transactions', 'amount')
            ? (float) (clone $query)->sum('amount')
            : 0;

        // Retrieve only this debtor's transactions.
        $transactions = (clone $query)
            ->when(
                Schema::hasColumn('transactions', 'created_at'),
                fn ($q) => $q->orderByDesc('created_at')
            )
            ->when(
                Schema::hasColumn('transactions', 'id'),
                fn ($q) => $q->orderByDesc('id')
            )
            ->select($selectColumns)
            ->paginate(10)
            ->withQueryString();

        $transactionTypes = Schema::hasColumn('transactions', 'type')
            ? DB::table('transactions')
                ->where('debtor_id', $debtorId)
                ->whereNotNull('type')
                ->distinct()
                ->orderBy('type')
                ->pluck('type')
            : collect();

        // Overall totals for this debtor, without search filters.
        $allTransactionsCount = DB::table('transactions')
            ->where('debtor_id', $debtorId)
            ->count();

        $allTransactionsAmount = Schema::hasColumn('transactions', 'amount')
            ? (float) DB::table('transactions')
                ->where('debtor_id', $debtorId)
                ->sum('amount')
            : 0;

        return view('debtor.transactions', [
            'debtor' => $debtor,
            'transactions' => $transactions,
            'transactionTypes' => $transactionTypes,
            'totalTransactions' => $totalTransactions,
            'totalAmount' => $totalAmount,
            'allTransactionsCount' => $allTransactionsCount,
            'allTransactionsAmount' => $allTransactionsAmount,
            'tableUnavailable' => false,
        ]);
    }
}
