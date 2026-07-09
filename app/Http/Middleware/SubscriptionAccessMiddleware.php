<?php

namespace App\Http\Middleware;

use App\Services\SubscriptionAccessService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SubscriptionAccessMiddleware
{
    public function __construct(protected SubscriptionAccessService $accessService)
    {
    }

    public function handle(Request $request, Closure $next, string ...$features): Response
    {
        $user = $this->accessService->currentUser();

        if (! $user) {
            return $next($request);
        }

        if ($this->accessService->isPlatformAdmin()) {
            return $next($request);
        }

        if ($this->accessService->isExpired()) {
            return redirect()->route('subscription.expired');
        }

        if (! $this->accessService->hasActiveSubscription()) {
            return redirect()->route('subscription.expired');
        }

        foreach ($features as $feature) {
            if (! $this->accessService->canUseFeature($feature)) {
                abort(403, 'This feature is not available on your current subscription plan.');
            }
        }

        return $next($request);
    }
}
