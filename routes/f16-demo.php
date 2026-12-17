<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\User;

// Temporary F16 demo access.
// This route is available only in the local environment.
Route::get('/f16-demo/{type}', function (Request $request, string $type) {

    abort_unless(app()->environment('local'), 404);

    $demoAccounts = [
        'customer' => 'test@example.com',
        'staff' => 'agent@bankshield.test',
    ];

    abort_unless(isset($demoAccounts[$type]), 404);

    $user = User::where('email', $demoAccounts[$type])->firstOrFail();

    // Authenticate the selected existing demo account.
    Auth::login($user);

    $request->session()->regenerate();

    // Mark this as a temporary F16 demo session.
    $request->session()->put('f16_demo_role', $type);

    // Redirect to the appropriate chat interface.
    if ($type === 'staff') {
        return redirect()->route('staff.chat.index');
    }

    return redirect()->route('chat.interface');

})->name('f16.demo.access');
