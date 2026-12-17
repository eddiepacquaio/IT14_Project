<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class AddCreditController extends Controller
{
    private function userId()
    {
        return Auth::id() ?? session('user_id');
    }

    private function hasColumn(string $table, string $column): bool
    {
        return Schema::hasTable($table)
            && Schema::hasColumn($table, $column);
    }

    private function existingColumns(string $table, array $data): array
    {
        if (!Schema::hasTable($table)) {
            throw new \RuntimeException(
                "The database table '{$table}' does not exist."
            );
        }

        $filtered = [];

        foreach ($data as $column => $value) {
            if (Schema::hasColumn($table, $column)) {
                $filtered[$column] = $value;
            }
        }

        return $filtered;
    }

    private function getDebtor($debtorId, $userId)
    {
        $query = DB::table('debtors')
            ->where('id', $debtorId)
            ->where('user_id', $userId);

        if ($this->hasColumn('debtors', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query->first();
    }

    private function getBalance($debtorId, $userId): float
    {
        $credits = DB::table('transactions')
            ->where('user_id', $userId)
            ->where('debtor_id', $debtorId)
            ->where('type', 'credit')
            ->sum('amount');

        $payments = DB::table('transactions')
            ->where('user_id', $userId)
            ->where('debtor_id', $debtorId)
            ->where('type', 'payment')
            ->sum('amount');

        return max(0, (float) $credits - (float) $payments);
    }

    private function insertTransaction(array $data): void
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();

        $data = $this->existingColumns('transactions', $data);

        foreach (['user_id', 'debtor_id', 'type', 'amount'] as $required) {
            if (!array_key_exists($required, $data)) {
                throw new \RuntimeException(
                    "The transactions table is missing the required '{$required}' column."
                );
            }
        }

        DB::table('transactions')->insert($data);
    }

    public function create(Request $request, $debtor)
    {
        $userId = $this->userId();

        if (!$userId) {
            return redirect('/login')
                ->with('error', 'Please log in first.');
        }

        $debtorRecord = $this->getDebtor($debtor, $userId);

        if (!$debtorRecord) {
            return redirect()->route('debtors.index')
                ->with('error', 'Debtor not found.');
        }

        $query = trim($request->query('search', ''));

        $products = DB::table('products')
            ->where('user_id', $userId)
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%');
            })
            ->orderBy('name')
            ->get();

        $currentBalance = $this->getBalance($debtor, $userId);

        return view('debtors.add-credit', compact(
            'debtorRecord',
            'products',
            'currentBalance',
            'query'
        ));
    }

    public function store(Request $request, $debtor)
    {
        $userId = $this->userId();

        if (!$userId) {
            return redirect('/login')
                ->with('error', 'Please log in first.');
        }

        $debtorRecord = $this->getDebtor($debtor, $userId);

        if (!$debtorRecord) {
            return redirect()->route('debtors.index')
                ->with('error', 'Debtor not found.');
        }

        /*
         * VALIDATE FORM INPUT
         */
        $validated = $request->validate([
            'transaction_type' => [
                'nullable',
                'in:credit_purchase,cash_loan',
            ],
            'amount' => [
                'nullable',
                'numeric',
                'min:0.01',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'items' => [
                'nullable',
                'array',
            ],
            'items.*.product_id' => [
                'required',
                'integer',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.sale_mode' => [
                'nullable',
                'in:package,item',
            ],
        ]);

        $items = $validated['items'] ?? [];
        $amount = (float) ($validated['amount'] ?? 0);
        $description = trim($validated['description'] ?? '');

        /*
         * DETERMINE TRANSACTION TYPE
         *
         * This also supports older forms that do not yet
         * submit transaction_type.
         */
        $transactionType = $validated['transaction_type']
            ?? (count($items) > 0 ? 'credit_purchase' : 'cash_loan');

        /*
         * VALIDATE CREDIT PURCHASE
         */
        if ($transactionType === 'credit_purchase' && count($items) === 0) {
            throw ValidationException::withMessages([
                'items' => 'Please select at least one product for a Credit Purchase.',
            ]);
        }

        /*
         * VALIDATE CASH LOAN
         */
        if ($transactionType === 'cash_loan') {
            if ($amount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Please enter a Cash Loan amount greater than zero.',
                ]);
            }

            if (count($items) > 0) {
                throw ValidationException::withMessages([
                    'items' => 'Products are not required for a Cash Loan.',
                ]);
            }
        }

        try {
            DB::transaction(function () use (
                $items,
                $amount,
                $description,
                $debtor,
                $userId,
                $debtorRecord,
                $transactionType
            ) {
                $currentBalance = $this->getBalance($debtor, $userId);

                $creditLimit = (float) ($debtorRecord->credit_limit ?? 0);

                $saleItems = [];
                $totalAmount = 0;
                $saleId = null;

                /*
                 * CREDIT PURCHASE:
                 * PROCESS PRODUCTS AND DEDUCT STOCK
                 */
                if ($transactionType === 'credit_purchase') {
                    foreach ($items as $cartItem) {
                        $product = DB::table('products')
                            ->where('id', $cartItem['product_id'])
                            ->where('user_id', $userId)
                            ->lockForUpdate()
                            ->first();

                        if (!$product) {
                            throw ValidationException::withMessages([
                                'items' => 'One of the selected products could not be found.',
                            ]);
                        }

                        if (!$this->hasColumn('products', 'stock_quantity')) {
                            throw new \RuntimeException(
                                'The products table is missing the stock_quantity column.'
                            );
                        }

                        $quantity = (int) $cartItem['quantity'];
                        $saleMode = $cartItem['sale_mode'] ?? 'package';

                        $measurementValue = (int) (
                            $product->measurement_value ?? 1
                        );

                        $canSellByItem =
                            (float) ($product->item_price ?? 0) > 0
                            && $measurementValue > 0;

                        if ($saleMode === 'item' && !$canSellByItem) {
                            throw ValidationException::withMessages([
                                'items' => ($product->name ?? 'Product')
                                    . ' cannot be sold as a single item.',
                            ]);
                        }

                        $unitPrice = $saleMode === 'item'
                            ? (float) $product->item_price
                            : (float) ($product->unit_price ?? 0);

                        if ($unitPrice <= 0) {
                            throw ValidationException::withMessages([
                                'items' => ($product->name ?? 'Product')
                                    . ' has an invalid selling price.',
                            ]);
                        }

                        $stockPerSale = $saleMode === 'item'
                            ? 1
                            : max(1, $measurementValue);

                        $stockToDeduct = $quantity * $stockPerSale;

                        if ((float) $product->stock_quantity < $stockToDeduct) {
                            throw ValidationException::withMessages([
                                'items' => ($product->name ?? 'Product')
                                    . ' does not have enough stock.',
                            ]);
                        }

                        $lineTotal = $quantity * $unitPrice;

                        $totalAmount += $lineTotal;

                        $saleItems[] = [
                            'product' => $product,
                            'quantity' => $quantity,
                            'unit_price' => $unitPrice,
                        ];

                        DB::table('products')
                            ->where('id', $product->id)
                            ->where('user_id', $userId)
                            ->decrement('stock_quantity', $stockToDeduct);
                    }
                }

                /*
                 * CASH LOAN:
                 * USE THE ENTERED AMOUNT.
                 * NO PRODUCT AND NO STOCK DEDUCTION.
                 */
                if ($transactionType === 'cash_loan') {
                    $totalAmount = $amount;
                }

                if ($totalAmount <= 0) {
                    throw ValidationException::withMessages([
                        'amount' => 'The credit amount must be greater than zero.',
                    ]);
                }

                /*
                 * CHECK CREDIT LIMIT
                 */
                if (
                    $creditLimit > 0
                    && ($currentBalance + $totalAmount) > $creditLimit
                ) {
                    $remaining = max(
                        0,
                        $creditLimit - $currentBalance
                    );

                    throw ValidationException::withMessages([
                        'credit_limit' =>
                            'This transaction exceeds the debtor\'s credit limit. Remaining credit: ₱'
                            . number_format($remaining, 2),
                    ]);
                }

                /*
                 * SAVE SALE AND SALE ITEMS
                 * ONLY FOR CREDIT PURCHASE.
                 */
                if ($transactionType === 'credit_purchase') {
                    $saleData = [
                        'user_id' => $userId,
                        'debtor_id' => $debtor,
                        'sale_type' => 'credit',
                        'total_amount' => $totalAmount,
                        'customer_name' => $debtorRecord->full_name ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $saleData = $this->existingColumns(
                        'sales',
                        $saleData
                    );

                    foreach (
                        ['user_id', 'debtor_id', 'total_amount'] as $required
                    ) {
                        if (!array_key_exists($required, $saleData)) {
                            throw new \RuntimeException(
                                "The sales table is missing the required '{$required}' column."
                            );
                        }
                    }

                    $saleId = DB::table('sales')->insertGetId($saleData);

                    foreach ($saleItems as $saleItem) {
                        $product = $saleItem['product'];

                        $saleItemData = [
                            'sale_id' => $saleId,
                            'product_id' => $product->id,
                            'product_name' => $product->name ?? null,
                            'unit_price' => $saleItem['unit_price'],
                            'quantity' => $saleItem['quantity'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $saleItemData = $this->existingColumns(
                            'sale_items',
                            $saleItemData
                        );

                        foreach (
                            ['sale_id', 'product_id', 'quantity'] as $required
                        ) {
                            if (!array_key_exists($required, $saleItemData)) {
                                throw new \RuntimeException(
                                    "The sale_items table is missing the required '{$required}' column."
                                );
                            }
                        }

                        DB::table('sale_items')->insert($saleItemData);
                    }
                }

                /*
                 * SAVE CREDIT TRANSACTION
                 *
                 * Both Credit Purchase and Cash Loan use
                 * type = credit, so both count toward the
                 * debtor's outstanding balance.
                 */
                if ($transactionType === 'cash_loan') {
                    $defaultDescription = 'Cash Loan';
                } else {
                    $defaultDescription = 'Credit Purchase #' . $saleId;
                }

                $this->insertTransaction([
                    'user_id' => $userId,
                    'debtor_id' => $debtor,
                    'type' => 'credit',
                    'amount' => $totalAmount,
                    'description' => $description !== ''
                        ? $description
                        : $defaultDescription,
                    'product_id' => null,
                    'quantity' => null,
                ]);
            });

            $successMessage = $transactionType === 'cash_loan'
                ? 'Cash Loan successfully added to the debtor account.'
                : 'Credit Purchase successfully added.';

            return redirect()
                ->route('debtors.show', $debtor)
                ->with('success', $successMessage);

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Unable to save the credit transaction. Error: '
                    . $e->getMessage()
                );
        }
    }
}
