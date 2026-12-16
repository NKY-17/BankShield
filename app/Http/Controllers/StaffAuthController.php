<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffAuthController extends Controller
{
    // Display staff login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Process staff login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Only allow users registered as staff
        $credentials['is_staff'] = true;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Always redirect staff to the F16 staff chat dashboard
            return redirect()->route('staff.chat.index');
        }

        return back()->withErrors([
            'email' => 'Invalid staff credentials.',
        ])->onlyInput('email');
    }

    // Staff logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
