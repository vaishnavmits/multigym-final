<?php

namespace App\Http\Middleware;

use App\Services\SubscriptionAccessService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTrialActive
{
    public function __construct(protected SubscriptionAccessService $accessService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $this->accessService->currentUser();

        if (! $user || $this->accessService->isPlatformAdmin()) {
            return $next($request);
        }

        if ($this->accessService->isTrial() && $this->accessService->isExpired()) {
            return redirect()->route('subscription.expired');
        }

        return $next($request);
    }
}
