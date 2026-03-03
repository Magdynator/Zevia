<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\SessionAuth;
use App\Http\Middleware\RedirectIfAuthenticated;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
         $middleware->alias([
        'firebase.guest' => \App\Http\Middleware\RedirectIfFirebaseAuthenticated::class,
        'firebase.auth' => \App\Http\Middleware\FirebaseAuthMiddleware::class,
        'admin.auth' => \App\Http\Middleware\AdminAuth::class,
        'admin.role' => \App\Http\Middleware\AdminRole::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
