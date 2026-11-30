<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DebtorProfileController extends Controller
{
    /**
     * Display debtor profile.
     */
    public function index(Request $request)
    {
        $debtorId = session('debtor_id');

        if (!$debtorId) {
            return redirect()
                ->route('debtor.login')
                ->with('error', 'Please login first.');
        }

        $debtor = DB::table('debtors')
            ->where('id', $debtorId)
            ->first();

        if (!$debtor) {
            session()->forget([
                'debtor_id',
                'debtor_name',
                'debtor_contact',
            ]);

            return redirect()
                ->route('debtor.login')
                ->with('error', 'Account not found. Please login again.');
        }

        return view('debtor.profile', compact('debtor'));
    }

    /**
     * Update debtor password only.
     */
    public function updatePassword(Request $request)
    {
        $debtorId = session('debtor_id');

        if (!$debtorId) {
            return redirect()->route('debtor.login');
        }

        $request->validate([
            'current_password' => [
                'required',
                'string',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                'different:current_password',
                Password::min(8),
            ],
        ]);

        $debtor = DB::table('debtors')
            ->where('id', $debtorId)
            ->first();

        if (!$debtor) {
            return redirect()
                ->route('debtor.login')
                ->with('error', 'Account not found.');
        }

        /*
         * Assumes the debtor password is stored in the
         * debtors.password column using Laravel Hash.
         */

        if (!Hash::check($request->current_password, $debtor->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Your current password is incorrect.',
                ])
                ->withInput();
        }

        DB::table('debtors')
            ->where('id', $debtorId)
            ->update([
                'password' => Hash::make($request->password),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('debtor.profile')
            ->with('success', 'Your password has been successfully updated.');
    }
}
