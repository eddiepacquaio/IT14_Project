<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Notifications are built from the existing debtors and transactions tables.
 * Read and flag marks are kept in Laravel's cache, so no new table is needed.
 */
class DebtorNotificationsController extends Controller
{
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

    private function getTransactions($debtor)
    {
        $query = DB::table('transactions')
            ->where('user_id', $debtor->user_id)
            ->where('debtor_id', $debtor->id);

        if (Schema::hasColumn('transactions', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query->orderBy('created_at')->get();
    }

    private function stateKey($debtor, $type)
    {
        return "debtor_notifications.{$debtor->user_id}.{$debtor->id}.{$type}";
    }

    /**
     * $code keeps each ID unique and numeric:
     * 1 = credit added, 2 = due reminder, 3 = payment, 4 = balance reminder.
     */
    private function makeNotice($transaction, $code, Carbon $date, array $data)
    {
        return (object) array_merge($data, [
            'id'         => $transaction->id * 10 + $code,
            'created_at' => $date,
        ]);
    }

    private function buildNotifications($debtor, $transactions, $balance)
    {
        $notices = collect();

        foreach ($transactions->where('type', 'credit') as $t) {
            $date = Carbon::parse($t->created_at);
            $amount = '₱' . number_format((float) $t->amount, 2);

            $notices->push($this->makeNotice($t, 1, $date, [
                'title'        => 'Credit Added',
                'message'      => "A new credit transaction worth {$amount} was added to your account.",
                'category'     => 'transaction',
                'icon'         => 'fa-cart-shopping',
                'icon_class'   => 'blue-bg',
                'action_route' => 'debtor.transactions',
                'action_label' => 'View Transaction',
            ]));

            $reminderDate = $date->copy()->addDays(14);

            if ($balance > 0 && $reminderDate->lte(now())) {
                $notices->push($this->makeNotice($t, 2, $reminderDate, [
                    'title'        => 'Due Date Reminder',
                    'message'      => "It has been 14 days since your credit transaction of {$amount}. Please check your remaining balance.",
                    'category'     => 'reminder',
                    'icon'         => 'fa-calendar-days',
                    'icon_class'   => 'gold-bg',
                    'action_route' => 'debtor.debts',
                    'action_label' => 'View My Debts',
                ]));
            }
        }

        foreach ($transactions->where('type', 'payment') as $t) {
            $amount = '₱' . number_format((float) $t->amount, 2);

            $notices->push($this->makeNotice($t, 3, Carbon::parse($t->created_at), [
                'title'        => 'Payment Received',
                'message'      => "A payment of {$amount} has been recorded in your account.",
                'category'     => 'payment',
                'icon'         => 'fa-circle-check',
                'icon_class'   => 'green-bg',
                'action_route' => 'debtor.payment-history',
                'action_label' => 'View Payment History',
            ]));
        }

        $latestPayment = $transactions->where('type', 'payment')->last();

        if ($balance > 0 && $latestPayment) {
            $reminderDate = Carbon::parse($latestPayment->created_at)->addDays(28);

            if ($reminderDate->lte(now())) {
                $notices->push($this->makeNotice($latestPayment, 4, $reminderDate, [
                    'title'        => 'Remaining Balance Reminder',
                    'message'      => 'You still have an outstanding balance of ₱' . number_format($balance, 2)
                        . '. It has been 28 days since your latest recorded payment.',
                    'category'     => 'reminder',
                    'icon'         => 'fa-wallet',
                    'icon_class'   => 'red-bg',
                    'action_route' => 'debtor.debts',
                    'action_label' => 'View Remaining Balance',
                ]));
            }
        }

        $read = Cache::get($this->stateKey($debtor, 'read'), []);
        $flagged = Cache::get($this->stateKey($debtor, 'flagged'), []);

        return $notices->map(function ($notice) use ($read, $flagged) {
            $notice->is_read = in_array($notice->id, $read) ? 1 : 0;
            $notice->is_flagged = in_array($notice->id, $flagged) ? 1 : 0;

            return $notice;
        })->sortByDesc('created_at')->values();
    }

    private function getBalance($transactions)
    {
        $credits = (float) $transactions->where('type', 'credit')->sum('amount');
        $payments = (float) $transactions->where('type', 'payment')->sum('amount');

        return max(0, $credits - $payments);
    }

    public function index()
    {
        $debtor = $this->getDebtor();

        if (!$debtor) {
            return redirect()->route('debtor.login');
        }

        $transactions = $this->getTransactions($debtor);
        $outstandingBalance = $this->getBalance($transactions);
        $notifications = $this->buildNotifications($debtor, $transactions, $outstandingBalance);

        $totalNotifications = $notifications->count();
        $unreadNotifications = $notifications->where('is_read', 0)->count();

        return view('debtor.notifications', compact(
            'debtor',
            'notifications',
            'totalNotifications',
            'unreadNotifications',
            'outstandingBalance'
        ));
    }

    public function markAllRead()
    {
        $debtor = $this->getDebtor();

        if (!$debtor) {
            return redirect()->route('debtor.login');
        }

        $transactions = $this->getTransactions($debtor);
        $ids = $this->buildNotifications($debtor, $transactions, $this->getBalance($transactions))
            ->pluck('id')
            ->all();

        Cache::forever($this->stateKey($debtor, 'read'), $ids);

        return redirect()->route('debtor.notifications')
            ->with('success', 'All notifications have been marked as read.');
    }

    public function markRead($id)
    {
        $debtor = $this->getDebtor();

        if (!$debtor) {
            return redirect()->route('debtor.login');
        }

        $key = $this->stateKey($debtor, 'read');
        $read = Cache::get($key, []);
        $read[] = (int) $id;

        Cache::forever($key, array_values(array_unique($read)));

        return redirect()->route('debtor.notifications')
            ->with('success', 'Notification marked as read.');
    }

    public function toggleFlag($id)
    {
        $debtor = $this->getDebtor();

        if (!$debtor) {
            return redirect()->route('debtor.login');
        }

        $key = $this->stateKey($debtor, 'flagged');
        $flagged = Cache::get($key, []);
        $wasFlagged = in_array((int) $id, $flagged);

        $flagged = $wasFlagged
            ? array_diff($flagged, [(int) $id])
            : array_merge($flagged, [(int) $id]);

        Cache::forever($key, array_values($flagged));

        return redirect()->route('debtor.notifications')
            ->with('success', $wasFlagged ? 'Notification unflagged.' : 'Notification flagged.');
    }
}