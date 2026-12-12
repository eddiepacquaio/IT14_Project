<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DebtorTransactionsController extends Controller
{
    public function index(Request $request)
    {
        $debtorId = session('debtor_id');

        if (!$debtorId) {
            return redirect()->route('debtor.login')
                ->withErrors(['login' => 'Please log in first.']);
        }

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

        $tableUnavailable = !Schema::hasTable('transactions')
            || !Schema::hasColumn('transactions', 'debtor_id');

        if ($tableUnavailable) {
            return view('debtor.transactions', [
                'debtor' => $debtor,
                'transactions' => collect(),
                'transactionTypes' => collect(),
                'allTransactionsCount' => 0,
                'allTransactionsAmount' => 0,
                'totalTransactions' => 0,
                'totalAmount' => 0,
                'tableUnavailable' => true,
            ]);
        }

        $hasType = Schema::hasColumn('transactions', 'type');
        $hasAmount = Schema::hasColumn('transactions', 'amount');
        $hasCreatedAt = Schema::hasColumn('transactions', 'created_at');
        $hasId = Schema::hasColumn('transactions', 'id');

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

        // Only the logged-in debtor's transactions.
        $baseQuery = DB::table('transactions')
            ->where('debtor_id', $debtorId);

        // Overall totals for All Types.
        $allTransactionsCount = (clone $baseQuery)->count();

        $allTransactionsAmount = $hasAmount
            ? (float) (clone $baseQuery)->sum('amount')
            : 0;

        // Apply search.
        $query = clone $baseQuery;

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $searchableColumns = [
                'description',
                'type',
                'payment_method',
                'payment_provider',
                'payment_reference',
            ];

            $searchableColumns = array_values(array_filter(
                $searchableColumns,
                fn ($column) => Schema::hasColumn('transactions', $column)
            ));

            if (count($searchableColumns)) {
                $query->where(function ($q) use ($search, $searchableColumns) {
                    foreach ($searchableColumns as $column) {
                        $q->orWhere($column, 'like', '%' . $search . '%');
                    }
                });
            }
        }

        // Apply Credit or Payment filter.
        $selectedType = strtolower(trim(
            (string) $request->input('type', '')
        ));

        if ($hasType && $selectedType === 'credit') {
            $query->where(function ($q) {
                $q->whereRaw('LOWER(type) LIKE ?', ['%credit%'])
                  ->orWhereRaw('LOWER(type) LIKE ?', ['%borrow%']);
            });
        } elseif ($hasType && $selectedType === 'payment') {
            $query->where(function ($q) {
                $q->whereRaw('LOWER(type) LIKE ?', ['%payment%'])
                  ->orWhereRaw('LOWER(type) LIKE ?', ['%paid%']);
            });
        }

        // These summary values follow the selected filter AND search.
        $totalTransactions = (clone $query)->count();

        $totalAmount = $hasAmount
            ? (float) (clone $query)->sum('amount')
            : 0;

        // Sort records.
        if ($hasCreatedAt) {
            $query->orderByDesc('created_at');
        }

        if ($hasId) {
            $query->orderByDesc('id');
        }

        // Paginate records.
        $transactions = $query
            ->select($selectColumns)
            ->paginate(10)
            ->withQueryString();

        $transactionTypes = $hasType
            ? (clone $baseQuery)
                ->whereNotNull('type')
                ->distinct()
                ->orderBy('type')
                ->pluck('type')
            : collect();

        return view('debtor.transactions', [
            'debtor' => $debtor,
            'transactions' => $transactions,
            'transactionTypes' => $transactionTypes,
            'allTransactionsCount' => $allTransactionsCount,
            'allTransactionsAmount' => $allTransactionsAmount,
            'totalTransactions' => $totalTransactions,
            'totalAmount' => $totalAmount,
            'tableUnavailable' => false,
        ]);
    }
}
