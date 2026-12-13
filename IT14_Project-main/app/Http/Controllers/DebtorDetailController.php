<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DebtorDetailController extends Controller
{
    /**
     * Get the currently logged-in user ID.
     */
    private function getUserId()
    {
        return Auth::id() ?? session('user_id');
    }

    /**
     * Get a debtor belonging to the logged-in user.
     * Add safe defaults for optional database columns.
     */
    private function getDebtor($id, $userId)
    {
        if (!Schema::hasTable('debtors')) {
            return null;
        }

        $query = DB::table('debtors')->where('id', $id);

        if (Schema::hasColumn('debtors', 'user_id')) {
            $query->where('user_id', $userId);
        }

        if (Schema::hasColumn('debtors', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        $debtor = $query->first();

        if (!$debtor) {
            return null;
        }

        // Prevent undefined property errors in Blade.
        $optionalFields = [
            'id_number',
            'address',
            'credit_limit',
            'notes',
            'profile_photo_uri',
            'id_photo_uri',
            'contact_number',
            'full_name',
        ];

        foreach ($optionalFields as $field) {
            if (!property_exists($debtor, $field)) {
                $debtor->{$field} = null;
            }
        }

        return $debtor;
    }

    /**
     * Delete a previously uploaded public-disk file.
     */
    private function deleteStoredFile($fileUri)
    {
        if (!$fileUri) {
            return;
        }

        $path = preg_replace('#^storage/#', '', $fileUri);

        if (
            $path &&
            !filter_var($path, FILTER_VALIDATE_URL)
        ) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Check whether a transaction represents a payment.
     */
    private function isPayment($transaction)
    {
        $type = strtolower($transaction->type ?? '');

        return in_array($type, ['payment', 'paid'], true);
    }

    /**
     * Calculate the debtor's outstanding balance.
     */
    private function calculateBalance($transactions)
    {
        $balance = 0;

        foreach ($transactions as $transaction) {
            $amount = (float) ($transaction->amount ?? 0);

            if ($this->isPayment($transaction)) {
                $balance -= $amount;
            } else {
                $balance += $amount;
            }
        }

        return max($balance, 0);
    }

    /**
     * EDIT CUSTOMER
     * GET /debtors/{id}/edit
     */
    public function edit($id)
    {
        $userId = $this->getUserId();

        if (!$userId) {
            return redirect('/login')
                ->with('error', 'Please log in first.');
        }

        $debtor = $this->getDebtor($id, $userId);

        if (!$debtor) {
            abort(404, 'Customer not found.');
        }

        return view('debtors.edit', compact('debtor'));
    }

    /**
     * UPDATE CUSTOMER
     * PUT /debtors/{id}
     */
    public function update(Request $request, $id)
    {
        $userId = $this->getUserId();

        if (!$userId) {
            return redirect('/login')
                ->with('error', 'Please log in first.');
        }

        $debtor = $this->getDebtor($id, $userId);

        if (!$debtor) {
            abort(404, 'Customer not found.');
        }

        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:255'
            ],

            'contact_number' => [
                'nullable',
                'string',
                'max:30'
            ],

            'id_number' => [
                'nullable',
                'string',
                'max:100'
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000'
            ],

            'credit_limit' => [
                'nullable',
                'numeric',
                'min:0'
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000'
            ],

            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'id_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'remove_profile_photo' => [
                'nullable',
                'boolean'
            ],

            'remove_id_photo' => [
                'nullable',
                'boolean'
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed'
            ],
        ]);

        if (
            !empty($validated['password']) &&
            !Schema::hasColumn('debtors', 'password')
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'password' => 'The debtors table does not have a password column. Please add one first.'
                ]);
        }

        /*
         * Prepare customer information.
         */
        $updates = [];

        $fields = [
            'full_name',
            'contact_number',
            'id_number',
            'address',
            'credit_limit',
            'notes'
        ];

        foreach ($fields as $field) {
            if (
                Schema::hasColumn('debtors', $field) &&
                array_key_exists($field, $validated)
            ) {
                $updates[$field] = $validated[$field];
            }
        }

        /*
         * Update password only when provided.
         */
        if (!empty($validated['password'])) {
            $updates['password'] = Hash::make(
                $validated['password']
            );
        }

        /*
         * Keep track of old and new uploaded files.
         */
        $oldProfilePhoto = $debtor->profile_photo_uri ?? null;
        $oldIdPhoto = $debtor->id_photo_uri ?? null;

        $newFiles = [];
        $filesToDelete = [];

        /*
         * Upload profile photo.
         */
        if ($request->hasFile('profile_photo')) {
            if (!Schema::hasColumn('debtors', 'profile_photo_uri')) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'profile_photo' => 'The profile_photo_uri column does not exist in your debtors table.'
                    ]);
            }

            $path = $request->file('profile_photo')
                ->store('debtors/profiles', 'public');

            $newFiles[] = $path;

            $updates['profile_photo_uri'] = 'storage/' . $path;

            if ($oldProfilePhoto) {
                $filesToDelete[] = $oldProfilePhoto;
            }
        } elseif ($request->boolean('remove_profile_photo')) {
            if (Schema::hasColumn('debtors', 'profile_photo_uri')) {
                $updates['profile_photo_uri'] = null;

                if ($oldProfilePhoto) {
                    $filesToDelete[] = $oldProfilePhoto;
                }
            }
        }

        /*
         * Upload ID photo.
         */
        if ($request->hasFile('id_photo')) {
            if (!Schema::hasColumn('debtors', 'id_photo_uri')) {
                foreach ($newFiles as $file) {
                    Storage::disk('public')->delete($file);
                }

                return back()
                    ->withInput()
                    ->withErrors([
                        'id_photo' => 'The id_photo_uri column does not exist in your debtors table.'
                    ]);
            }

            $path = $request->file('id_photo')
                ->store('debtors/ids', 'public');

            $newFiles[] = $path;

            $updates['id_photo_uri'] = 'storage/' . $path;

            if ($oldIdPhoto) {
                $filesToDelete[] = $oldIdPhoto;
            }
        } elseif ($request->boolean('remove_id_photo')) {
            if (Schema::hasColumn('debtors', 'id_photo_uri')) {
                $updates['id_photo_uri'] = null;

                if ($oldIdPhoto) {
                    $filesToDelete[] = $oldIdPhoto;
                }
            }
        }

        /*
         * Add updated_at if available.
         */
        if (Schema::hasColumn('debtors', 'updated_at')) {
            $updates['updated_at'] = now();
        }

        /*
         * Update only this user's customer record.
         */
        try {
            $query = DB::table('debtors')
                ->where('id', $id);

            if (Schema::hasColumn('debtors', 'user_id')) {
                $query->where('user_id', $userId);
            }

            if (Schema::hasColumn('debtors', 'deleted_at')) {
                $query->whereNull('deleted_at');
            }

            if (!empty($updates)) {
                $query->update($updates);
            }

            /*
             * Delete old photos after successful update.
             */
            foreach (array_unique($filesToDelete) as $fileUri) {
                $this->deleteStoredFile($fileUri);
            }
        } catch (\Throwable $e) {
            foreach ($newFiles as $file) {
                Storage::disk('public')->delete($file);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to update customer. Please try again.');
        }

        return redirect()
            ->route('debtors.show', $id)
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * DISPLAY CUSTOMER DETAILS
     * GET /debtors/{id}
     */
    public function show($id)
    {
        $userId = $this->getUserId();

        if (!$userId) {
            return redirect('/login')
                ->with('error', 'Please log in first.');
        }

        if (!Schema::hasTable('debtors')) {
            return back()->with(
                'error',
                'The debtors table does not exist.'
            );
        }

        $debtor = $this->getDebtor($id, $userId);

        if (!$debtor) {
            abort(404, 'Customer not found.');
        }

        $transactions = collect();

        if (
            Schema::hasTable('transactions') &&
            Schema::hasColumn('transactions', 'debtor_id') &&
            Schema::hasColumn('transactions', 'amount')
        ) {
            $query = DB::table('transactions')
                ->where('debtor_id', $id);

            if (Schema::hasColumn('transactions', 'user_id')) {
                $query->where('user_id', $userId);
            }

            if (Schema::hasColumn('transactions', 'created_at')) {
                $query->orderBy('created_at', 'asc');
            }

            if (Schema::hasColumn('transactions', 'id')) {
                $query->orderBy('id', 'asc');
            }

            $transactions = $query->get();
        }

        /*
         * Calculate running balance.
         */
        $runningBalance = 0;

        foreach ($transactions as $transaction) {
            $amount = (float) ($transaction->amount ?? 0);

            if ($this->isPayment($transaction)) {
                $runningBalance -= $amount;
            } else {
                $runningBalance += $amount;
            }

            $transaction->running_balance = max(
                $runningBalance,
                0
            );
        }

        $balance = max($runningBalance, 0);

        $payments = $transactions->filter(
            fn ($transaction): bool => $this->isPayment($transaction)
        );
        $credits = $transactions->reject(
            fn ($transaction): bool => $this->isPayment($transaction)
        );
        $transactions = $payments->concat($credits)->values();

        return view('debtors.show', compact(
            'debtor',
            'transactions',
            'balance'
        ));
    }

    /**
     * DELETE A TRANSACTION
     * DELETE /debtors/{id}/transactions/{transactionId}
     */
    public function destroyTransaction($id, $transactionId)
    {
        $userId = $this->getUserId();

        if (!$userId) {
            return redirect('/login')
                ->with('error', 'Please log in first.');
        }

        if (!Schema::hasTable('transactions')) {
            return back()->with(
                'error',
                'The transactions table does not exist.'
            );
        }

        $debtor = $this->getDebtor($id, $userId);

        if (!$debtor) {
            abort(404, 'Customer not found.');
        }

        $query = DB::table('transactions')
            ->where('id', $transactionId)
            ->where('debtor_id', $id);

        if (Schema::hasColumn('transactions', 'user_id')) {
            $query->where('user_id', $userId);
        }

        $transaction = $query->first();

        if (!$transaction) {
            return redirect()
                ->route('debtors.show', $id)
                ->with('error', 'Transaction not found.');
        }

        $query->delete();

        return redirect()
            ->route('debtors.show', $id)
            ->with('success', 'Transaction deleted successfully.');
    }

    /**
     * DELETE CUSTOMER
     * DELETE /debtors/{id}
     */
    public function destroy($id)
    {
        $userId = $this->getUserId();

        if (!$userId) {
            return redirect('/login')
                ->with('error', 'Please log in first.');
        }

        $debtor = $this->getDebtor($id, $userId);

        if (!$debtor) {
            abort(404, 'Customer not found.');
        }

        $transactions = collect();

        if (
            Schema::hasTable('transactions') &&
            Schema::hasColumn('transactions', 'debtor_id') &&
            Schema::hasColumn('transactions', 'amount')
        ) {
            $query = DB::table('transactions')
                ->where('debtor_id', $id);

            if (Schema::hasColumn('transactions', 'user_id')) {
                $query->where('user_id', $userId);
            }

            $transactions = $query->get();
        }

        $balance = $this->calculateBalance($transactions);

        /*
         * Prevent deleting customers who still owe money.
         */
        if ($balance > 0) {
            return redirect()
                ->route('debtors.show', $id)
                ->with(
                    'error',
                    'You cannot delete this customer because they still have an outstanding balance of ₱' .
                    number_format($balance, 2) . '.'
                );
        }

        $query = DB::table('debtors')
            ->where('id', $id);

        if (Schema::hasColumn('debtors', 'user_id')) {
            $query->where('user_id', $userId);
        }

        /*
         * Soft delete if supported.
         */
        if (Schema::hasColumn('debtors', 'deleted_at')) {
            $update = [
                'deleted_at' => now()
            ];

            if (Schema::hasColumn('debtors', 'updated_at')) {
                $update['updated_at'] = now();
            }

            $query->update($update);
        } else {
            $query->delete();
        }

        return redirect()
            ->route('debtors.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
