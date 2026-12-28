<?php

use App\Http\Middleware\EnsureRole;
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
        // Restreindre des routes a un ou plusieurs roles (voir EnsureRole).
        $middleware->alias([
            'role' => EnsureRole::class,
        ]);

        // Les visiteurs non connectes sont rediriges vers la page /connexion
        // (et non vers une route "login" qui n'existe pas dans ce projet).
        $middleware->redirectGuestsTo(fn () => url('/connexion'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
