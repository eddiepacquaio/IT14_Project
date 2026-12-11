<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreOwnerIsAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->session()->get('user_id');

        if (! $userId || ! DB::table('users')->where('id', $userId)->exists()) {
            $request->session()->forget('user_id');

            return redirect()->route('login');
        }

        return $next($request);
    }
}
