<?php

namespace App\Support;

trait HasCreditLimit
{
    public static function bootHasCreditLimit(): void
    {
        static::saving(function ($debtor) {
            $limit = request()->input('credit_limit');
            if (is_numeric($limit) && $limit >= 0) {
                $debtor->credit_limit = $limit;
            }
        });
    }
}