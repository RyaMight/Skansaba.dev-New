<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\EnforceSessionTimeout;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // No additional routing needed
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        $middleware->encryptCookies(except: [
            'googtrans',
        ]);

        $middleware->web(append: [
            SecurityHeaders::class,
            SetLocale::class,
            EnsureUserIsActive::class,
            EnforceSessionTimeout::class,
        ]);

        // Trust semua proxy (Cloudflare Tunnel / cloudflared) supaya
        // Laravel mendeteksi HTTPS dari header X-Forwarded-Proto.
        // Tanpa ini: cookie session Secure tidak ter-set (login gagal)
        // dan asset di-generate sebagai http:// (mixed content, foto gagal).
        $middleware->trustProxies(at: '*');

        // Ensure web middleware group is applied
        $middleware->web();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
