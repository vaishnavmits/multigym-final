<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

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
        return $this->loginAsDemoRole($request, 'demo-owner@example.com', 'Demo Owner', 'owner', 'owner.dashboard');
    }

    public function loginTrainer(Request $request): RedirectResponse
    {
        return $this->loginAsDemoRole($request, 'demo-trainer@example.com', 'Demo Trainer', 'trainer', 'trainer.dashboard');
    }

    public function loginMember(Request $request): RedirectResponse
    {
        return $this->loginAsDemoRole($request, 'demo-member@example.com', 'Demo Member', 'member', 'member.dashboard');
    }

    private function loginAsDemoRole(Request $request, string $email, string $name, string $role, string $dashboardRoute): RedirectResponse
    {
        $user = User::where('email', $email)->first();

        if (! $user) {
            return redirect()->back()->withErrors([
                'email' => 'The requested demo account is not available.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('demo_mode', true);
        $request->session()->put('demo_mode_email', $email);

        return redirect()->route($dashboardRoute);
    }
}
