<?php

namespace App\SaaS\Tenant\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        // Placeholder middleware for future SaaS subscription loading.
        // This is intentionally minimal and does not validate plans or billing.

        $request->attributes->set('subscription_context', []);

        return $next($request);
    }
}
