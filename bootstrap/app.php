<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Railway / other reverse proxies terminate TLS in front of the app.
        // Trusting forwarded headers lets Laravel see the real HTTPS scheme and
        // client IP, which prevents mixed-content URLs and session issues.
        $middleware->trustProxies(at: '*');

        $middleware->validateCsrfTokens(except: ['logout', 'debtor/logout']);
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function ($response, $e, $request) {
            if ($response->getStatusCode() !== 419) {
                return $response;
            }
            $login = $request->is('debtor/*') ? '/debtor/login' : '/login';
            return redirect($login)->with('error', 'Na-expire ang page. Palihug login usab.');
        });
        //
    })->create();