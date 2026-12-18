<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Behind Railway's proxy the app may see an internal HTTP request.
        // Force generated URLs to HTTPS in production to avoid mixed content.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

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