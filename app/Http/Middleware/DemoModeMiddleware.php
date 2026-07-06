<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoModeMiddleware
{
    private const DEMO_EMAILS = [
        'demo-owner@example.com',
        'demo-trainer@example.com',
        'demo-member@example.com',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isDemoRequest($request) && $this->isWriteRequest($request)) {
            return response('Demo Mode: Changes are disabled.', 403);
        }

        return $next($request);
    }

    private function isDemoRequest(Request $request): bool
    {
        if ((bool) $request->session()->get('demo_mode', false)) {
            return true;
        }

        return false;
    }

    private function isWriteRequest(Request $request): bool
    {
        return in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true);
    }
}
