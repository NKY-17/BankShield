<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

use App\Http\Middleware\StaffMiddleware;
use App\Http\Middleware\CustomerMiddleware;
use App\Http\Middleware\F16DemoMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        __DIR__.'/../app/Console/Commands',
    ])
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'staff' => StaffMiddleware::class,
            'customer' => CustomerMiddleware::class,

            // Temporary F16 demo middleware
            'f16.demo.staff' => F16DemoMiddleware::class,
        ]);

        // Redirect unauthenticated customer chat requests
        // to the customer login page.
        $middleware->redirectGuestsTo(function (Request $request) {
            if (
                $request->is('support-chat') ||
                $request->is('chat') ||
                $request->is('chat/*')
            ) {
                return route('customer.login');
            }

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
