<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->priority([
            \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \Illuminate\Auth\Middleware\Authenticate::class,                    // مهم جدًا
            \App\Http\Middleware\UpdateUserLastActiveAt::class,                 // ← هيشتغل بعد الـ auth
        ]);

        // الـ alias عادي
        $middleware->alias([
            'auth.type' => \App\Http\Middleware\CheckUserType::class,
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);

        // الجلوبال ميدل وير (مهم جدًا تحطيه هنا كمان)
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\UpdateUserLastActiveAt::class,
        ]);
        // $middleware->append([
        //     \App\Http\Middleware\UpdateUserLastActiveAt::class,   // مثال: تحديث last_active_at كل مرة
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->withEvents(discover: false)->create();
