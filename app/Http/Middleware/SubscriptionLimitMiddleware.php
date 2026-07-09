<?php

namespace App\Http\Middleware;

use App\Services\SubscriptionAccessService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SubscriptionLimitMiddleware
{
    public function __construct(protected SubscriptionAccessService $accessService)
    {
    }

    public function handle(Request $request, Closure $next, string $resource): Response
    {
        $user = $this->accessService->currentUser();

        if (! $user || $this->accessService->isPlatformAdmin()) {
            return $next($request);
        }

        if ($this->accessService->isExpired() || ! $this->accessService->hasActiveSubscription()) {
            return redirect()->route('subscription.expired');
        }

        if (! $this->accessService->canCreate($resource)) {
            abort(403, 'You have reached the limit allowed by your current plan.');
        }

        return $next($request);
    }
}
