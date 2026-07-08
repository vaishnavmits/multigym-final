<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DemoController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('platform.demo-login');
    }

    public function login()
    {
        return view('platform.auth.demo-login');
    }

    public function loginOwner(Request $request): RedirectResponse
    {
        return $this->loginAsDemoRole(
            $request,
            'demo-owner@example.com',
            'Demo Owner',
            'owner',
            'owner.dashboard'
        );
    }

    public function loginTrainer(Request $request): RedirectResponse
    {
        return $this->loginAsDemoRole(
            $request,
            'demo-trainer@example.com',
            'Demo Trainer',
            'trainer',
            'trainer.dashboard'
        );
    }

    public function loginMember(Request $request): RedirectResponse
    {
        return $this->loginAsDemoRole(
            $request,
            'demo-member@example.com',
            'Demo Member',
            'member',
            'member.dashboard'
        );
    }

    /**
     * Authenticate as a demo user and redirect to their dashboard
     */
    private function loginAsDemoRole(
        Request $request,
        string $email,
        string $name,
        string $role,
        string $dashboardRoute
    ): RedirectResponse {
        try {
            $user = User::where('email', $email)->first();

            if (!$user) {
                Log::warning("Demo user not found: {$email}. Run: php artisan db:seed --class=DatabaseSeeder");
                return redirect()->back()->withErrors([
                    'email' => 'Demo account not available. Please reseed demo data using: php artisan db:seed',
                ]);
            }

            // Validate user has correct role
            if (strtolower($user->role) !== strtolower($role)) {
                Log::error("Demo user {$email} has role '{$user->role}', expected '{$role}'");
                return redirect()->back()->withErrors([
                    'email' => 'Demo account configuration error. Please reseed demo data.',
                ]);
            }

            // Authenticate the user
            Auth::login($user, remember: false);
            $request->session()->regenerate();

            // Mark as demo mode
            $request->session()->put('demo_mode', true);
            $request->session()->put('demo_mode_email', $email);

            Log::info("Demo login successful: {$email} ({$role})");

            return redirect()->route($dashboardRoute);
        } catch (\Exception $e) {
            Log::error("Demo login exception: {$e->getMessage()}");
            return redirect()->back()->withErrors([
                'email' => 'Unable to access demo account. Please try again.',
            ]);
        }
    }
}
