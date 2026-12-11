<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureDebtorIsAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $debtorId = $request->session()->get('debtor_id');

        if (
            ! $debtorId ||
            ! DB::table('debtors')
                ->where('id', $debtorId)
                ->whereNull('deleted_at')
                ->exists()
        ) {
            $request->session()->forget([
                'debtor_id',
                'debtor_name',
                'debtor_contact',
            ]);

            return redirect()->route('debtor.login');
        }

        return $next($request);
    }
}
