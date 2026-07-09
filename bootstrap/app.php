<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;

use App\Http\Middleware\CheckMemberExpiry;
use App\Http\Middleware\SubscriptionAccessMiddleware;
use App\Http\Middleware\SubscriptionLimitMiddleware;
use App\Http\Middleware\EnsureTrialActive;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([

            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'role'  => \App\Http\Middleware\RoleMiddleware::class,
            'ensure.gym' => \App\SaaS\Tenant\Middleware\EnsureGymTenant::class,
            'ensure.subscription' => \App\SaaS\Tenant\Middleware\EnsureSubscription::class,
            'demo.mode' => \App\Http\Middleware\DemoModeMiddleware::class,
            'subscription.access' => SubscriptionAccessMiddleware::class,
            'subscription.limit' => SubscriptionLimitMiddleware::class,
            'trial.active' => EnsureTrialActive::class,

            // Membership expiry middleware
            'check.expiry' => CheckMemberExpiry::class,

        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();