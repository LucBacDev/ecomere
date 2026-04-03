<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ChangePasswordController extends Controller
{
    public function __construct()
    {
        // Rate limit password changes (max 5 per hour)
        $this->middleware('throttle:5,60')->only('update');
        $this->middleware('auth');
    }

    public function show()
    {
        return view('frontend.auth.password-change');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed|different:current_password',
        ], [
            'password.different' => 'New password must be different from current password.',
        ]);

        $user = auth()->user();

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        // Update password
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Invalidate all other sessions for security
        Auth::logoutOtherDevices($validated['password']);

        return redirect()->route('frontend.products.index')
            ->with('success', 'Password changed successfully! Please log in again on other devices.');
    }
}
