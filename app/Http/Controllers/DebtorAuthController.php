<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DebtorAuthController extends Controller
{
    // Display debtor login page
    public function showLogin()
    {
        if (session()->has('debtor_id')) {
            return redirect()->route('debtor.dashboard');
        }

        return view('debtor.login');
    }

    // Process debtor login
    public function login(Request $request)
    {
        $request->validate([
            'phone_number' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Ignore spaces, dashes and "+" typed in the phone number.
        $phone = preg_replace('/[\s\-+]/', '', $request->phone_number);

        // Several debtors may share the same phone number,
        // so load all of them (only those that have a password).
        $candidates = DB::table('debtors')
            ->whereNull('deleted_at')
            ->whereNotNull('password')
            ->whereRaw(
                "REPLACE(REPLACE(REPLACE(contact_number, ' ', ''), '-', ''), '+', '') = ?",
                [$phone]
            )
            ->get();

        // The debtor whose password matches is the one logging in.
        $debtor = null;

        foreach ($candidates as $candidate) {
            try {
                if (
                    !empty($candidate->password) &&
                    Hash::check($request->password, $candidate->password)
                ) {
                    $debtor = $candidate;
                    break;
                }
            } catch (\Throwable $e) {
                // Skip accounts whose password is not a valid hash.
            }
        }

        if (!$debtor) {
            return back()
                ->withErrors([
                    'login' => 'Incorrect phone number or password.'
                ])
                ->withInput($request->only('phone_number'));
        }

        // Regenerate session after successful login
        $request->session()->regenerate();

        // Save debtor information in session
        $request->session()->put([
            'debtor_id' => $debtor->id,
            'debtor_name' => $debtor->full_name,
            'debtor_contact' => $debtor->contact_number,
        ]);

        // Redirect to dashboard
        return redirect()->route('debtor.dashboard');
    }

    // Display debtor dashboard
    public function dashboard()
    {
        $debtorId = session('debtor_id');

        // Check if debtor is logged in
        if (!$debtorId) {
            return redirect()->route('debtor.login')
                ->withErrors([
                    'login' => 'Please log in first.'
                ]);
        }

        // Get logged-in debtor
        $debtor = DB::table('debtors')
            ->where('id', $debtorId)
            ->whereNull('deleted_at')
            ->first();

        // Check if account still exists
        if (!$debtor) {
            session()->forget([
                'debtor_id',
                'debtor_name',
                'debtor_contact',
            ]);

            return redirect()->route('debtor.login')
                ->withErrors([
                    'login' => 'Your debtor account was not found.'
                ]);
        }

        return view('debtor.dashboard', compact('debtor'));
    }

    // Debtor logout
    public function logout(Request $request)
    {
        $request->session()->forget([
            'debtor_id',
            'debtor_name',
            'debtor_contact',
        ]);

        $request->session()->regenerateToken();

        return redirect()->route('debtor.login')
            ->with('success', 'You have logged out successfully.');
    }
}