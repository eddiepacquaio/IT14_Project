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

        try {
            if (!Schema::hasTable('transactions')) {
                $tableUnavailable = true;
            } else {
                $columns = Schema::getColumnListing('transactions');

                $amountColumn = collect([
                    'amount',
                    'payment_amount',
                    'total_amount'
                ])->first(fn ($column) => in_array($column, $columns));

                $dateColumn = collect([
                    'created_at',
                    'payment_date',
                    'transaction_date'
                ])->first(fn ($column) => in_array($column, $columns));

                $debtorColumn = in_array('debtor_id', $columns)
                    ? 'debtor_id'
                    : null;

                $typeColumn = collect([
                    'type',
                    'transaction_type'
                ])->first(fn ($column) => in_array($column, $columns));

                if (!$amountColumn || !$debtorColumn || !$typeColumn) {
                    $tableUnavailable = true;
                } else {

                    // Get payment transactions only.
                    $paymentQuery = DB::table('transactions')
                        ->where($debtorColumn, $debtorId)
                        ->where($typeColumn, 'payment');

                    $payments = (clone $paymentQuery)
                        ->orderByDesc($dateColumn ?: $amountColumn)
                        ->get();

                    $totalPaid = (float) $payments->sum($amountColumn);
                    $paymentCount = $payments->count();

                    // Prepare payment display values.
                    $payments = $payments->map(function ($payment) use (
                        $amountColumn,
                        $dateColumn,
                        $columns
                    ) {
                        $payment->display_amount =
                            (float) ($payment->{$amountColumn} ?? 0);

                        $payment->display_date =
                            $dateColumn && !empty($payment->{$dateColumn})
                                ? Carbon::parse($payment->{$dateColumn})
                                    ->format('M d, Y')
                                : 'Not available';

                        $payment->display_reference =
                            $payment->payment_reference
                            ?? $payment->reference_number
                            ?? $payment->reference
                            ?? $payment->transaction_reference
                            ?? (
                                isset($payment->id)
                                    ? 'PAY-' . $payment->id
                                    : 'N/A'
                            );

                        $method = $payment->payment_method
                            ?? $payment->method
                            ?? 'In-store';

                        $provider = $payment->payment_provider ?? null;

                        $payment->display_method = $provider
                            ? ucfirst(str_replace('_', ' ', $method))
                                . ' - ' . $provider
                            : ucfirst(str_replace('_', ' ', $method));

                        $payment->display_status =
                            $payment->status ?? 'Received';

                        return $payment;
                    });

                    /*
                     * NEXT DUE DATE
                     * Original credit date + 14 days.
                     * Partial payments do not reset the due date.
                     */

                    $credits = DB::table('transactions')
                        ->where($debtorColumn, $debtorId)
                        ->where($typeColumn, 'credit')
                        ->orderBy($dateColumn ?: 'id', 'asc')
                        ->get();

                    $totalCredits = (float) $credits->sum($amountColumn);

                    $remainingBalance = max(
                        0,
                        $totalCredits - $totalPaid
                    );

                    if ($remainingBalance > 0) {
                        $remainingToCover = $remainingBalance;

                        foreach ($credits as $credit) {
                            $creditAmount = (float) $credit->{$amountColumn};

                            if ($creditAmount <= 0) {
                                continue;
                            }

                            // Find the first credit that remains unpaid.
                            if ($remainingToCover > 0) {
                                $creditDate = $dateColumn
                                    ? $credit->{$dateColumn}
                                    : null;

                                if ($creditDate) {
                                    $nextDue = Carbon::parse($creditDate)
                                        ->addDays(14)
                                        ->toDateString();
                                }

                                break;
                            }

                            $remainingToCover -= $creditAmount;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            report($e);
            $tableUnavailable = true;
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
