<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoModeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isDemoRequest($request) && $this->isWriteRequest($request)) {
            // For API requests, return JSON response
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Demo Mode: Changes are disabled. This is read-only demo data.',
                ], 403);
            }

            // For form submissions, redirect back with warning message
            return redirect()->back()->with('demo_warning', 'Demo Mode: You cannot make changes to demo data. This is a read-only demonstration.');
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
