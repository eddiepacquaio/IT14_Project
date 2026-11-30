<?php

namespace App\Http\Controllers;



use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DebtorDebtsController extends Controller
{
    public function index()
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

        $borrowedTotal = 0;
        $paymentsTotal = 0;
        $activeDebts = 0;

        /*
         * Assumption:
         * sales.sale_type = 'credit' identifies credit sales.
         * Change 'credit' if your database uses another value.
         */
        if (
            Schema::hasTable('sales') &&
            Schema::hasColumn('sales', 'debtor_id') &&
            Schema::hasColumn('sales', 'total_amount') &&
            Schema::hasColumn('sales', 'sale_type')
        ) {
            $creditSales = DB::table('sales')
                ->where('debtor_id', $debtorId)
                ->whereRaw('LOWER(sale_type) = ?', ['credit']);

            $borrowedTotal = (float) (clone $creditSales)->sum('total_amount');
            $activeDebts = (clone $creditSales)->count();
        }

        /*
         * Assumption:
         * transactions.type = 'payment' identifies payments.
         * Change 'payment' if your database uses another value.
         */
        if (
            Schema::hasTable('transactions') &&
            Schema::hasColumn('transactions', 'debtor_id') &&
            Schema::hasColumn('transactions', 'amount') &&
            Schema::hasColumn('transactions', 'type')
        ) {
            $paymentsTotal = (float) DB::table('transactions')
                ->where('debtor_id', $debtorId)
                ->whereRaw('LOWER(type) = ?', ['payment'])
                ->sum('amount');
        }

        $outstandingBalance = max(0, $borrowedTotal - $paymentsTotal);

        return view('debtor.debts', compact(
            'debtor',
            'borrowedTotal',
            'paymentsTotal',
            'outstandingBalance',
            'activeDebts'
        ));
    }
}
