
<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DebtorNotificationService
{
    public static function create(array $data): void
    {
        if (!Schema::hasTable('debtor_notifications')) {
            throw new \RuntimeException(
                'The debtor_notifications table does not exist.'
            );
        }

        $notification = [
            'user_id' => $data['user_id'],
            'debtor_id' => $data['debtor_id'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'event_key' => $data['event_key'],
            'title' => $data['title'],
            'message' => $data['message'],
            'category' => $data['category'],
            'icon' => $data['icon'] ?? 'fa-solid fa-bell',
            'icon_class' => $data['icon_class'] ?? 'blue-bg',
            'action_route' => $data['action_route'] ?? 'debtor.notifications',
            'action_label' => $data['action_label'] ?? 'View Details',
            'is_read' => 0,
            'is_flagged' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $filtered = [];

        foreach ($notification as $column => $value) {
            if (Schema::hasColumn('debtor_notifications', $column)) {
                $filtered[$column] = $value;
            }
        }

        // event_key should have a UNIQUE constraint in the existing table.
        DB::table('debtor_notifications')->insertOrIgnore($filtered);
    }
}
