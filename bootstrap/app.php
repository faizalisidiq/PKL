<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth.custom' => \App\Http\Middleware\AuthenticateMiddleware::class,
            'isPembeli' => \App\Http\Middleware\IsPembeli::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request): string {
            if ($request->is('pembeli/*') || $request->is('cart*') || $request->is('shop*')) {
                return route('pembeli.login');
            }

            return route('user.login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
