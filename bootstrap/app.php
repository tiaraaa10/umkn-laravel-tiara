<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // 1. Mendaftarkan Alias agar bisa dipakai di routes/web.php
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'check.checkout' => \App\Http\Middleware\RedirectIfCheckout::class,
        ]);

        // 2. Tambahkan ini agar Middleware RedirectIfCheckout 
        // selalu ngecek session 'sedang_checkout' setiap ada perpindahan halaman
        $middleware->web(append: [
            \App\Http\Middleware\RedirectIfCheckout::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();