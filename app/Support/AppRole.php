<?php

namespace App\Support;

class AppRole
{
    public static function label($user): string
    {
        $role = strtolower(trim((string) ($user->role ?? '')));

        if ($role === '') {
            // No role set: the first account registered is the store owner
            $first = $user->newQuery()->min($user->getKeyName());
            return $user->getKey() == $first ? 'Store Owner' : 'User Owner';
        }

        return in_array($role, ['store_owner', 'store owner', 'owner', 'admin'], true)
            ? 'Store Owner'
            : 'User Owner';
    }
}