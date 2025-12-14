<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnforceTwoFactor;
use App\Http\Middleware\AdminMiddleware; // <--- Import Ini

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // DAFTARKAN ALIAS DI SINI
        $middleware->alias([
            '2fa.required' => EnforceTwoFactor::class,
            'admin' => AdminMiddleware::class, // <--- Tambahkan Baris Ini
            '2fa.required' => \App\Http\Middleware\CheckTwoFactor::class, // Daftarkan alias
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();