<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    private const DEMO_EMAILS = [
        'demo-owner@example.com',
        'demo-trainer@example.com',
        'demo-member@example.com',
    ];

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = auth()->user();

        if ($user && in_array($user->email, self::DEMO_EMAILS, true)) {
            $request->session()->put('demo_mode', true);
            $request->session()->put('demo_mode_email', $user->email);
        }

        if ($user->role == 'super_admin') {
            return redirect()->route('platform.dashboard');
        }

        if ($user->role == 'owner') {
            return redirect()->route('owner.dashboard');
        }

        if ($user->role == 'trainer') {
            return redirect()->route('trainer.dashboard');
        }

        if ($user->role == 'member') {
            return redirect()->route('dashboard');
        }

        return redirect()->route('dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}