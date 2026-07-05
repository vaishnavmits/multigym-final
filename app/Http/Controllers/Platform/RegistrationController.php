<?php

namespace App\Http\Controllers\Platform;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Platform\Services\OnboardingService;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function showRegistrationForm()
    {
        return view('platform.auth.register-gym');
    }

    public function register(Request $request, OnboardingService $onboardingService)
    {
        $validated = $request->validate([
            'gym_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:24',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:120',
            'state' => 'required|string|max:120',
            'country' => 'required|string|max:120',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (User::where('email', $validated['email'])->exists()) {
            throw ValidationException::withMessages([
                'email' => 'This email is already registered.',
            ]);
        }

        return $onboardingService->register($validated, $request);
    }

    public function chooseSubscription()
    {
        return view('platform.onboarding.choose-subscription');
    }

    public function submitSubscription(Request $request)
    {
        $request->validate([
            'plan' => 'required|string|in:basic,professional,enterprise',
        ]);

        $user = Auth::user();

        if (! $user || ! $user->gym_id) {
            return redirect()->route('platform.register')->with('error', 'Please complete registration first.');
        }

        $plan = $request->input('plan');
        $planModel = SubscriptionPlan::firstOrCreate(
            ['slug' => $plan],
            [
                'name' => ucfirst($plan),
                'price' => match ($plan) {
                    'professional' => 99.00,
                    'enterprise' => 199.00,
                    default => 49.00,
                },
                'billing_interval' => 30,
                'interval_unit' => 'days',
                'features' => [],
                'is_active' => true,
            ]
        );

        $subscription = Subscription::where('gym_id', $user->gym_id)->latest()->first();

        if ($subscription) {
            $subscription->update([
                'plan_id' => $planModel->id,
                'status' => 'active',
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(30)->toDateString(),
                'metadata' => array_merge($subscription->metadata ?? [], ['plan' => $plan, 'selected_at' => now()->toDateTimeString()]),
            ]);
        } else {
            Subscription::create([
                'gym_id' => $user->gym_id,
                'plan_id' => $planModel->id,
                'status' => 'active',
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(30)->toDateString(),
                'metadata' => ['plan' => $plan, 'selected_at' => now()->toDateTimeString()],
            ]);
        }

        return redirect()->route('platform.onboarding.complete');
    }

    public function complete()
    {
        return view('platform.onboarding.complete');
    }
}
