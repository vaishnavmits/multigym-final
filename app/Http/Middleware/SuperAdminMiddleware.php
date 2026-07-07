<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('platform.login');
        }

        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
