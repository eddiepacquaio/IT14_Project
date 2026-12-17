<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // tt-credit-limit
        \Illuminate\Support\Facades\Event::listen('eloquent.saving: *', function (string $event, array $data) {
            $model = $data[0];
            $limit = request()->input('credit_limit');

            if (request()->is('debtors*') && is_numeric($limit) && $limit >= 0
                && \Illuminate\Support\Facades\Schema::hasColumn($model->getTable(), 'credit_limit')) {
                $model->credit_limit = $limit;
            }
        });

        //
    }
}
