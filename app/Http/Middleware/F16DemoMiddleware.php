<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class F16DemoMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Temporary local demo access.
        $isDemoStaff =
            app()->environment('local')
            && $request->session()->get('f16_demo_role') === 'staff'
            && auth()->user()->email === 'agent@bankshield.test';

        if ($isDemoStaff) {
            return $next($request);
        }

        // Preserve normal staff access.
        if (in_array(auth()->user()->role, ['admin', 'staff'])) {
            return $next($request);
        }

        abort(403, 'Staff access only.');
    }
}
