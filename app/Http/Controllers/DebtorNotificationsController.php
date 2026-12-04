<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Throwable;

class DebtorNotificationsController extends Controller
{
    /**
     * Get the currently logged-in debtor.
     */
    private function getDebtor()
    {
        $debtorId = session('debtor_id');

        if (!$debtorId) {
            return null;
        }

        return DB::table('debtors')
            ->where('id', $debtorId)
            ->whereNull('deleted_at')
            ->first();
    }

    /**
     * Calculate the debtor's outstanding balance
     * using the existing transactions table.
     */
    private function getOutstandingBalance($userId, $debtorId)
    {
        $transactions = DB::table('transactions')
            ->where('user_id', $userId)
            ->where('debtor_id', $debtorId);

        if (Schema::hasColumn('transactions', 'deleted_at')) {
            $transactions->whereNull('deleted_at');
        }

        $credits = (clone $transactions)
            ->where('type', 'credit')
            ->sum('amount');

        $payments = (clone $transactions)
            ->where('type', 'payment')
            ->sum('amount');

        return max(0, (float) $credits - (float) $payments);
    }

    /**
     * Insert a notification only if its event_key
     * does not already exist for this debtor.
     */
    private function createNotification(array $data)
    {
        $exists = DB::table('debtor_notifications')
            ->where('user_id', $data['user_id'])
            ->where('debtor_id', $data['debtor_id'])
            ->where('event_key', $data['event_key'])
            ->exists();

        if ($exists) {
            return;
        }

        $now = now();

        DB::table('debtor_notifications')->insert([
            'user_id'       => $data['user_id'],
            'debtor_id'     => $data['debtor_id'],
            'transaction_id'=> $data['transaction_id'],
            'event_key'     => $data['event_key'],
            'title'         => $data['title'],
            'message'       => $data['message'],
            'category'      => $data['category'],
            'icon'          => $data['icon'],
            'icon_class'    => $data['icon_class'],
            'action_route'  => $data['action_route'] ?? null,
            'action_label'  => $data['action_label'] ?? null,
            'is_read'       => 0,
            'is_flagged'    => 0,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
    }

    /**
     * Generate notifications using actual transaction records.
     */
    private function generateNotifications($debtor)
    {
        $userId = $debtor->user_id;
        $debtorId = $debtor->id;

        $query = DB::table('transactions')
            ->where('user_id', $userId)
            ->where('debtor_id', $debtorId);

        if (Schema::hasColumn('transactions', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        $transactions = $query
            ->orderBy('created_at', 'asc')
            ->get();

        $balance = $this->getOutstandingBalance($userId, $debtorId);

        /*
        |--------------------------------------------------------------------------
        | CREDIT ADDED AND DUE DATE REMINDER
        |--------------------------------------------------------------------------
        */

        foreach ($transactions->where('type', 'credit') as $transaction) {
            $creditDate = Carbon::parse($transaction->created_at);

            // Credit Added
            $this->createNotification([
                'user_id'        => $userId,
                'debtor_id'      => $debtorId,
                'transaction_id' => $transaction->id,
                'event_key'      => 'credit_added_' . $transaction->id,
                'title'          => 'Credit Added',
                'message'        => 'A new credit transaction worth ₱'
                    . number_format((float) $transaction->amount, 2)
                    . ' was added to your account.',
                'category'       => 'transaction',
                'icon'           => 'fa-cart-shopping',
                'icon_class'     => 'credit-icon',
                'action_route'   => 'debtor.transactions',
                'action_label'   => 'View Transaction',
            ]);

            // Due Date Reminder: 14 days after credit
            if (
                $balance > 0 &&
                $creditDate->copy()->addDays(14)->lte(now())
            ) {
                $this->createNotification([
                    'user_id'        => $userId,
                    'debtor_id'      => $debtorId,
                    'transaction_id' => $transaction->id,
                    'event_key'      => 'due_reminder_' . $transaction->id,
                    'title'          => 'Due Date Reminder',
                    'message'        => 'It has been 14 days since your credit transaction of ₱'
                        . number_format((float) $transaction->amount, 2)
                        . '. Please check your remaining balance.',
                    'category'       => 'reminder',
                    'icon'           => 'fa-calendar-days',
                    'icon_class'     => 'reminder-icon',
                    'action_route'   => 'debtor.debts',
                    'action_label'   => 'View My Debts',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PAYMENT RECEIVED
        |--------------------------------------------------------------------------
        */

        foreach ($transactions->where('type', 'payment') as $transaction) {
            $this->createNotification([
                'user_id'        => $userId,
                'debtor_id'      => $debtorId,
                'transaction_id' => $transaction->id,
                'event_key'      => 'payment_received_' . $transaction->id,
                'title'          => 'Payment Received',
                'message'        => 'A payment of ₱'
                    . number_format((float) $transaction->amount, 2)
                    . ' has been recorded in your account.',
                'category'       => 'payment',
                'icon'           => 'fa-circle-check',
                'icon_class'     => 'payment-icon',
                'action_route'   => 'debtor.payment-history',
                'action_label'   => 'View Payment History',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | REMAINING BALANCE REMINDER
        |--------------------------------------------------------------------------
        */

        if ($balance > 0) {
            $latestPayment = $transactions
                ->where('type', 'payment')
                ->sortByDesc('created_at')
                ->first();

            if ($latestPayment) {
                $paymentDate = Carbon::parse($latestPayment->created_at);

                if ($paymentDate->copy()->addDays(28)->lte(now())) {
                    $this->createNotification([
                        'user_id'        => $userId,
                        'debtor_id'      => $debtorId,
                        'transaction_id' => $latestPayment->id,
                        'event_key'      => 'remaining_balance_' . $latestPayment->id,
                        'title'          => 'Remaining Balance Reminder',
                        'message'        => 'You still have an outstanding balance of ₱'
                            . number_format($balance, 2)
                            . '. It has been 28 days since your latest recorded payment.',
                        'category'       => 'reminder',
                        'icon'           => 'fa-wallet',
                        'icon_class'     => 'balance-icon',
                        'action_route'   => 'debtor.debts',
                        'action_label'   => 'View Remaining Balance',
                    ]);
                }
            }
        }
    }

    /**
     * Display notifications.
     */
    public function index(Request $request)
    {
        $debtor = $this->getDebtor();

        if (!$debtor) {
            return redirect()->route('debtor.login');
        }

        $userId = $debtor->user_id;
        $debtorId = $debtor->id;

        // Generate notifications from actual transactions.
        $this->generateNotifications($debtor);

        $notificationQuery = DB::table('debtor_notifications')
            ->where('user_id', $userId)
            ->where('debtor_id', $debtorId);

        $filter = $request->query('filter', 'all');

        if ($filter === 'unread') {
            $notificationQuery->where('is_read', 0);
        } elseif (in_array($filter, ['payment', 'transaction', 'reminder'], true)) {
            $notificationQuery->where('category', $filter);
        }

        $notifications = $notificationQuery
            ->orderByDesc('created_at')
            ->get();

        $allNotifications = DB::table('debtor_notifications')
            ->where('user_id', $userId)
            ->where('debtor_id', $debtorId)
            ->get();

        $totalNotifications = $allNotifications->count();

        $unreadCount = $allNotifications
            ->where('is_read', 0)
            ->count();

        $flaggedCount = $allNotifications
            ->where('is_flagged', 1)
            ->count();

        $paymentCount = $allNotifications
            ->where('category', 'payment')
            ->count();

        $transactionCount = $allNotifications
            ->where('category', 'transaction')
            ->count();

        $reminderCount = $allNotifications
            ->where('category', 'reminder')
            ->count();

        $outstandingBalance = $this->getOutstandingBalance(
            $userId,
            $debtorId
        );

        return view('debtor.notifications', compact(
            'debtor',
            'notifications',
            'filter',
            'totalNotifications',
            'unreadCount',
            'flaggedCount',
            'paymentCount',
            'transactionCount',
            'reminderCount',
            'outstandingBalance'
        ));
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllRead()
    {
        $debtor = $this->getDebtor();

        if (!$debtor) {
            return redirect()->route('debtor.login');
        }

        DB::table('debtor_notifications')
            ->where('user_id', $debtor->user_id)
            ->where('debtor_id', $debtor->id)
            ->where('is_read', 0)
            ->update([
                'is_read'    => 1,
                'updated_at' => now(),
            ]);

        return redirect()->route('debtor.notifications')
            ->with('success', 'All notifications have been marked as read.');
    }

    /**
     * Mark one notification as read.
     */
    public function markRead($id)
    {
        $debtor = $this->getDebtor();

        if (!$debtor) {
            return redirect()->route('debtor.login');
        }

        DB::table('debtor_notifications')
            ->where('id', $id)
            ->where('user_id', $debtor->user_id)
            ->where('debtor_id', $debtor->id)
            ->update([
                'is_read'    => 1,
                'updated_at' => now(),
            ]);

        return redirect()->route('debtor.notifications')
            ->with('success', 'Notification marked as read.');
    }

    /**
     * Toggle flag status.
     */
    public function toggleFlag($id)
    {
        $debtor = $this->getDebtor();

        if (!$debtor) {
            return redirect()->route('debtor.login');
        }

        $notification = DB::table('debtor_notifications')
            ->where('id', $id)
            ->where('user_id', $debtor->user_id)
            ->where('debtor_id', $debtor->id)
            ->first();

        if (!$notification) {
            return redirect()->route('debtor.notifications')
                ->with('error', 'Notification not found.');
        }

        DB::table('debtor_notifications')
            ->where('id', $id)
            ->where('user_id', $debtor->user_id)
            ->where('debtor_id', $debtor->id)
            ->update([
                'is_flagged'  => $notification->is_flagged ? 0 : 1,
                'updated_at'  => now(),
            ]);

        return redirect()->route('debtor.notifications')
            ->with(
                'success',
                $notification->is_flagged
                    ? 'Notification unflagged.'
                    : 'Notification flagged.'
            );
    }
}