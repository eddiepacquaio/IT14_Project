<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DebtorDebtsController extends Controller
{
    public function index()
    {
        // CHECK DEBTOR LOGIN
        $debtorId = session('debtor_id');

        if (!$debtorId) {
            return redirect()->route('debtor.login');
        }

        // GET LOGGED-IN DEBTOR
        $debtor = DB::table('debtors')
            ->where('id', $debtorId)
            ->whereNull('deleted_at')
            ->first();

        if (!$debtor) {
            session()->forget([
                'debtor_id',
                'debtor_name',
                'debtor_contact'
            ]);

            return redirect()->route('debtor.login');
        }

        // INITIAL VALUES
        $borrowedTotal = 0;
        $paymentsTotal = 0;
        $activeDebts = 0;

        /*
        |--------------------------------------------------------------------------
        | GET CREDIT RECORDS
        |--------------------------------------------------------------------------
        |
        | Use transactions as the primary source because the Transaction
        | History contains both product credit purchases and manual credits.
        |
        | This prevents counting the same product purchase twice by adding
        | the sales table and transaction table together.
        |
        */

        $hasTransactionLedger =
            Schema::hasTable('transactions') &&
            Schema::hasColumn('transactions', 'debtor_id') &&
            Schema::hasColumn('transactions', 'type') &&
            Schema::hasColumn('transactions', 'amount');

        if ($hasTransactionLedger) {

            $creditTypes = [
                'credit',
                'utang',
                'debt',
                'credit sale',
                'credit_sale',
                'credit / utang'
            ];

            $creditQuery = DB::table('transactions')
                ->where('debtor_id', $debtorId)
                ->whereIn(
                    DB::raw('LOWER(TRIM(type))'),
                    $creditTypes
                );

            // Exclude deleted records if this column exists.
            if (Schema::hasColumn('transactions', 'deleted_at')) {
                $creditQuery->whereNull('deleted_at');
            }

            $activeDebts = (clone $creditQuery)->count();

            $borrowedTotal = (float) (clone $creditQuery)
                ->sum(DB::raw('ABS(amount)'));

            /*
            |--------------------------------------------------------------------------
            | FALLBACK TO SALES TABLE
            |--------------------------------------------------------------------------
            |
            | Use sales only if there are no credit entries in transactions.
            | Do not add both sources together because that can duplicate sales.
            |
            */

            if ($activeDebts == 0) {

                if (
                    Schema::hasTable('sales') &&
                    Schema::hasColumn('sales', 'debtor_id') &&
                    Schema::hasColumn('sales', 'sale_type') &&
                    Schema::hasColumn('sales', 'total_amount')
                ) {
                    $salesQuery = DB::table('sales')
                        ->where('debtor_id', $debtorId)
                        ->whereRaw(
                            'LOWER(TRIM(sale_type)) = ?',
                            ['credit']
                        );

                    if (Schema::hasColumn('sales', 'deleted_at')) {
                        $salesQuery->whereNull('deleted_at');
                    }

                    $borrowedTotal = (float) (clone $salesQuery)
                        ->sum('total_amount');

                    $activeDebts = (clone $salesQuery)->count();
                }
            }

            /*
            |--------------------------------------------------------------------------
            | GET CUSTOMER PAYMENTS
            |--------------------------------------------------------------------------
            */

            $paymentQuery = DB::table('transactions')
                ->where('debtor_id', $debtorId)
                ->whereRaw(
                    'LOWER(TRIM(type)) = ?',
                    ['payment']
                );

            if (Schema::hasColumn('transactions', 'deleted_at')) {
                $paymentQuery->whereNull('deleted_at');
            }

            $paymentsTotal = (float) $paymentQuery
                ->sum(DB::raw('ABS(amount)'));
        }

        /*
        |--------------------------------------------------------------------------
        | FINAL CALCULATIONS
        |--------------------------------------------------------------------------
        */

        $borrowedTotal = round($borrowedTotal, 2);
        $paymentsTotal = round($paymentsTotal, 2);

        // Actual remaining balance.
        $outstandingBalance = round(
            max(0, $borrowedTotal - $paymentsTotal),
            2
        );

        // Payments applied to the borrowed amount.
        $paidBalance = round(
            min($borrowedTotal, $paymentsTotal),
            2
        );

        // Excess payment, if any.
        $overpayment = round(
            max(0, $paymentsTotal - $borrowedTotal),
            2
        );

        /*
        |--------------------------------------------------------------------------
        | PAYMENT STATUS
        |--------------------------------------------------------------------------
        */

        if ($borrowedTotal <= 0) {
            $paymentStatus = 'No Debt';
        } elseif ($outstandingBalance <= 0) {
            $paymentStatus = 'Fully Paid';
        } elseif ($paymentsTotal > 0) {
            $paymentStatus = 'Partially Paid';
        } else {
            $paymentStatus = 'Unpaid';
        }

        /*
        |--------------------------------------------------------------------------
        | PAYMENT PROGRESS
        |--------------------------------------------------------------------------
        */

        $paymentProgress = $borrowedTotal > 0
            ? round(
                min(100, ($paidBalance / $borrowedTotal) * 100),
                2
            )
            : 0;

        /*
        |--------------------------------------------------------------------------
        | RETURN DEBTOR DEBTS PAGE
        |--------------------------------------------------------------------------
        */

        return view('debtor.debts', compact(
            'debtor',
            'borrowedTotal',
            'paymentsTotal',
            'outstandingBalance',
            'activeDebts',
            'paidBalance',
            'overpayment',
            'paymentStatus',
            'paymentProgress'
        ));
    }
}
