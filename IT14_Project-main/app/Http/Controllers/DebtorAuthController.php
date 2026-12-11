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

        // Find debtor using contact number
        $debtor = DB::table('debtors')
            ->where('contact_number', $request->phone_number)
            ->whereNull('deleted_at')
            ->first();

        // Verify debtor account and password
        if (
            !$debtor ||
            empty($debtor->password) ||
            !Hash::check($request->password, $debtor->password)
        ) {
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
            'theme_preference' => $debtor->theme_preference === 'dark' ? 'dark' : 'light',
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
                'theme_preference',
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
            'theme_preference',
        ]);

        $request->session()->regenerateToken();

        return redirect()->route('debtor.login')
            ->with('success', 'You have logged out successfully.');
    }
}
