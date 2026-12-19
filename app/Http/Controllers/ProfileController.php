<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show the profile page.
     */
    public function index(Request $request)
    {
        $user = $this->currentUser($request);

        if (!$user) {
            return redirect('/login');
        }

        return view('profile.index', compact('user'));
    }

    /**
     * Update store name, owner name and phone number.
     */
    public function update(Request $request)
    {
        $user = $this->currentUser($request);

        if (!$user) {
            return redirect('/login');
        }

        $request->merge([
            'phone_number' => preg_replace('/\D/', '', $request->phone_number ?? ''),
        ]);

        $validated = $request->validate([
            'store_name'   => ['required', 'string', 'max:150'],
            'owner_name'   => ['required', 'string', 'max:150'],
            'phone_number' => [
                'required',
                'string',
                'regex:/^09\d{9}$/',
                Rule::unique('users', 'phone_number')->ignore($user->id),
            ],
        ], [
            'phone_number.regex'  => 'Enter a valid 11-digit Philippine mobile number starting with 09.',
            'phone_number.unique' => 'This phone number is already registered.',
        ]);

        DB::table('users')
            ->where('id', $user->id)
            ->update($this->withTimestamp($validated));

        // Keep the session in sync with the new details.
        $request->session()->put([
            'store_name'   => $validated['store_name'],
            'owner_name'   => $validated['owner_name'],
            'phone_number' => $validated['phone_number'],
        ]);

        return redirect('/profile')->with('success', 'Profile updated successfully.');
    }

    /**
     * Change the logged-in user's password.
     */
    public function updatePassword(Request $request)
    {
        $user = $this->currentUser($request);

        if (!$user) {
            return redirect('/login');
        }

        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'new_password.min'       => 'Your password must contain at least 8 characters.',
            'new_password.confirmed' => 'Your new passwords do not match.',
        ]);

        // Same check as LoginController: hashed or old plain-text PIN.
        $stored   = (string) $user->pin_code;
        $isHashed = str_starts_with($stored, '$2y$') || str_starts_with($stored, '$argon2');

        $currentIsCorrect = $isHashed
            ? Hash::check($request->current_password, $stored)
            : hash_equals($stored, $request->current_password);

        if (!$currentIsCorrect) {
            return back()->withErrors([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        DB::table('users')
            ->where('id', $user->id)
            ->update($this->withTimestamp([
                'pin_code' => Hash::make($request->new_password),
            ]));

        return redirect('/profile')->with('success', 'Password updated successfully.');
    }

    /**
     * Get the logged-in user from the custom session.
     */
    private function currentUser(Request $request)
    {
        $userId = $request->session()->get('user_id');

        if (!$userId) {
            return null;
        }

        $user = DB::table('users')->where('id', $userId)->first();

        if (!$user) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return null;
        }

        return $user;
    }

    /**
     * Add updated_at only if the column exists.
     */
    private function withTimestamp(array $data): array
    {
        if (Schema::hasColumn('users', 'updated_at')) {
            $data['updated_at'] = now();
        }

        return $data;
    }
}