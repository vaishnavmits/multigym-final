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
    public function showRegistrationForm(Request $request)
    {
        $planId = $request->query('plan_id');
        $plan = null;

        if (! $planId) {
            return redirect()->route('platform.choose-subscription');
        }

        $plan = SubscriptionPlan::find($planId);
        if (! $plan || ! $plan->is_active) {
            return redirect()->route('platform.choose-subscription')->with('error', 'Invalid or unavailable plan.');
        }

        $availablePlans = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();

        return view('platform.auth.register-gym', compact('plan', 'availablePlans'));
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
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        if (User::where('email', $validated['email'])->exists()) {
            throw ValidationException::withMessages([
                'email' => 'This email is already registered.',
            ]);
        }

        // Validate plan
        $plan = SubscriptionPlan::find($validated['plan_id']);
        if (!$plan || !$plan->is_active) {
            throw ValidationException::withMessages([
                'plan_id' => 'The selected plan is not available.',
            ]);
        }

        return $onboardingService->register($validated, $request);
    }

    public function chooseSubscription()
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('platform.onboarding.choose-subscription', compact('plans'));
    }

    public function submitSubscription(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $planId = $request->input('plan_id');
        $plan = SubscriptionPlan::find($planId);

        if (!$plan || !$plan->is_active) {
            return redirect()->route('platform.choose-subscription')->with('error', 'The selected plan is not available.');
        }

        // Redirect to registration with the selected plan
        return redirect()->route('platform.register', ['plan_id' => $planId]);
    }

    public function complete()
    {
        return view('platform.onboarding.complete');
    }
}
