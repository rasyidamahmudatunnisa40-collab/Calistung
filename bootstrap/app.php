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
        // PERBAIKAN TOTAL: Menggunakan tanda ** agar mem-bypass seluruh rute admin sedalam apa pun
        $middleware->validateCsrfTokens(except: [
            'dashboard/admin/**',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();