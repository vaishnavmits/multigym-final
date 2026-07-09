<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Services\SubscriptionAccessService;

class SubscriptionController extends Controller
{
    public function __construct(protected SubscriptionAccessService $accessService)
    {
    }

    public function expired()
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();

        return view('subscription.expired', compact('plans'));
    }

    public function upgrade()
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        $subscription = $this->accessService->currentSubscription();
        $plan = $subscription?->plan;

        return view('subscription.upgrade', compact('plans', 'subscription', 'plan'));
    }
}
