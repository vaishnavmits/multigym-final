<?php

namespace App\SaaS\Tenant\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\SaaS\Tenant\Services\GymResolver;

class EnsureGymTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $resolver = app(GymResolver::class);
        $gym = $resolver->current();

        if (!$gym) {
            abort(403, 'Tenant not found or not assigned.');
        }

        if (!$gym->status) {
            abort(403, 'Tenant gym is inactive.');
        }

        $request->merge(['current_gym' => $gym]);

        return $next($request);
    }
}
