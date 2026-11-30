<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DebtorPaymentHistoryController extends Controller
{
    public function index(Request $request)
    {
        // Your debtor portal uses custom session authentication.
        $debtorId = session('debtor_id');

        if (!$debtorId) {
            return redirect()->route('debtor.login')
                ->with('error', 'Please log in to continue.');
        }

        $payments = collect();
        $totalPaid = 0;
        $paymentCount = 0;
        $nextDue = null;
        $tableUnavailable = false;

        if (!Schema::hasTable('transactions')) {
            $tableUnavailable = true;
        } else {
            $columns = Schema::getColumnListing('transactions');

            // Find the amount column.
            $amountColumn = collect([
                'amount',
                'payment_amount',
                'total_amount'
            ])->first(fn ($column) => in_array($column, $columns));

            // Find the date column.
            $dateColumn = collect([
                'payment_date',
                'transaction_date',
                'created_at'
            ])->first(fn ($column) => in_array($column, $columns));

            // Find the debtor ID column.
            $debtorColumn = collect([
                'debtor_id'
            ])->first(fn ($column) => in_array($column, $columns));

            // Find the transaction type column.
            $typeColumn = collect([
                'type',
                'transaction_type'
            ])->first(fn ($column) => in_array($column, $columns));

            if (!$amountColumn || !$debtorColumn) {
                $tableUnavailable = true;
            } else {
                $query = DB::table('transactions')
                    ->where($debtorColumn, $debtorId);

                // Include only payment transactions when a type column exists.
                if ($typeColumn) {
                    $query->where($typeColumn, 'payment');
                }

                $payments = $query
                    ->orderBy(
                        $dateColumn ?: $amountColumn,
                        'desc'
                    )
                    ->get();

                $totalPaid = (float) $payments->sum($amountColumn);
                $paymentCount = $payments->count();

                // Prepare display values.
                $payments = $payments->map(function ($payment) use (
                    $amountColumn,
                    $dateColumn,
                    $columns
                ) {
                    $payment->display_amount = (float) ($payment->{$amountColumn} ?? 0);

                    $payment->display_date = $dateColumn && $payment->{$dateColumn}
                        ? Carbon::parse($payment->{$dateColumn})->format('M d, Y')
                        : 'Not available';

                    $payment->display_reference =
                        $payment->reference_number
                        ?? $payment->reference
                        ?? $payment->transaction_reference
                        ?? ('PAY-' . $payment->id);

                    $payment->display_method =
                        $payment->payment_method
                        ?? $payment->method
                        ?? 'In-store';

                    $payment->display_status =
                        $payment->status
                        ?? 'Received';

                    return $payment;
                });
            }
        }

        return view('debtor.payment-history', compact(
            'payments',
            'totalPaid',
            'paymentCount',
            'nextDue',
            'tableUnavailable'
        ));
    }
}
