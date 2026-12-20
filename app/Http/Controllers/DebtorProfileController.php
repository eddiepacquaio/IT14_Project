<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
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
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'string',
                'confirmed',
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

        // 1. Current password must be correct
        if (!Hash::check($request->current_password, $debtor->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Your current password is incorrect.',
                ])
                ->withInput();
        }

        // 2. New password must not be the same as the current one
        if (Hash::check($request->password, $debtor->password)) {
            return back()->with('password_modal', [
                'title'   => 'Same Password',
                'message' => 'Your new password is the same as your current password. Please use a different password.',
            ]);
        }

        // 3. New password must not already be used by another debtor account.
        //    Passwords are hashed (each hash has its own salt), so each one
        //    has to be checked with Hash::check().
        $passwordTaken = false;

        $others = DB::table('debtors')
            ->where('id', '!=', $debtorId)
            ->whereNotNull('password')
            ->select('id', 'password')
            ->cursor();

        foreach ($others as $other) {
            if (Hash::check($request->password, $other->password)) {
                $passwordTaken = true;
                break;
            }
        }

        if ($passwordTaken) {
            return back()->with('password_modal', [
                'title'   => 'Password Already Taken',
                'message' => 'Please use another password because this one is already used by another account.',
            ]);
        }

        // 4. Update (only touch updated_at if the column exists)
        $data = [
            'password' => Hash::make($request->password),
        ];

        if (Schema::hasColumn('debtors', 'updated_at')) {
            $data['updated_at'] = now();
        }

        DB::table('debtors')
            ->where('id', $debtorId)
            ->update($data);

        return redirect()
            ->route('debtor.profile')
            ->with('success', 'Your password has been successfully updated.');
    }
}