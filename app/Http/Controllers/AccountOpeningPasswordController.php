<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AccountOpeningPasswordController extends Controller
{
    // Display the password setup form.
    public function show(Request $request, string $token)
    {
        return view('account-opening.password-setup', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // Save the applicant's new password.
    public function update(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {
                $user->forceFill([
                    'password' => $password,
                    'email_verified_at' => now(),
                ])->setRememberToken(Str::random(60));

                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('customer.login')
                ->with(
                    'success',
                    'Your password has been created and your email verified. You can now log in.'
                );
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
