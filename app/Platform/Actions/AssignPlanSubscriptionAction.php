<?php

namespace App\Platform\Actions;

use App\Models\Gym;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class AssignPlanSubscriptionAction
{
    public function handle(Gym $gym, ?int $planId = null): Subscription
    {
        // If no plan provided, use the default trial plan
        if (!$planId) {
            return (new AssignTrialSubscriptionAction())->handle($gym);
        }

        $plan = SubscriptionPlan::find($planId);

        if (!$plan) {
            throw ValidationException::withMessages([
                'plan_id' => 'The selected plan does not exist.',
            ]);
        }

        if (!$plan->is_active) {
            throw ValidationException::withMessages([
                'plan_id' => 'The selected plan is not available.',
            ]);
        }

        // Calculate subscription dates based on plan's trial days
        $trialDays = $plan->trial_days ?? 14;
        $startDate = Carbon::today();
        $endDate = $startDate->copy()->addDays($trialDays);

        return Subscription::create([
            'gym_id' => $gym->id,
            'plan_id' => $plan->id,
            'status' => 'trial',
            'starts_at' => $startDate,
            'ends_at' => $endDate,
            'metadata' => [
                'trial' => true,
                'plan' => $plan->slug,
                'selected_at' => now()->toDateTimeString(),
            ],
        ]);
    }
}
