<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * @var array
     */
    protected $middleware = [
        \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
        \App\Http\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
        \App\Http\Middleware\Institution::class,
        \App\Http\Middleware\Terms::class,
        \App\Http\Middleware\Email::class,
        \App\Http\Middleware\Confirm::class,
        \App\Http\Middleware\Requirements::class,
        \App\Http\Middleware\Commitment::class
    ];

    /**
     * The application's route middleware.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'subscription' => \App\Http\Middleware\Subscription::class,
        'intended' => \App\Http\Middleware\Intended::class,
        'ability' => \App\Http\Middleware\EntrustAbility::class,
        'react' => \App\Http\Middleware\React::class,
    ];
}
