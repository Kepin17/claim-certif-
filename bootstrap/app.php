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
        // Only trust X-Forwarded-* from known proxies; trusting '*' lets clients spoof their IP
        // and bypass every IP-based rate limit. Set TRUSTED_PROXIES=* only behind a proxy that
        // overwrites those headers (e.g. Vercel).
        $middleware->trustProxies(at: env('TRUSTED_PROXIES', '127.0.0.1,::1'));
        
        $middleware->alias([
            'otp.verified' => \App\Http\Middleware\CheckOTPVerification::class,
            'superadmin'   => \App\Http\Middleware\SuperAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
