<?php

namespace App\Platform\Services;

use App\Models\Gym;
use App\Models\User;
use App\Platform\Actions\AssignPlanSubscriptionAction;
use App\Platform\Actions\CreateGymAction;
use App\Platform\Actions\CreateOwnerAction;
use App\Platform\Actions\InitializeGymAction;
use App\Platform\Actions\LoginOwnerAction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class OnboardingService
{
    public function __construct(
        protected CreateGymAction $createGym,
        protected CreateOwnerAction $createOwner,
        protected InitializeGymAction $initializeGym,
        protected AssignPlanSubscriptionAction $assignPlan,
        protected LoginOwnerAction $loginOwner
    ) {
    }

    public function register(array $data, Request $request): RedirectResponse
    {
        try {
            return DB::transaction(function () use ($data, $request) {
                $gym = $this->createGym->handle($data);
                Log::info('Gym created', ['gym_id' => $gym->id, 'gym_uuid' => $gym->uuid]);

                $owner = $this->createOwner->handle($gym, $data);
                Log::info('Owner created', ['user_id' => $owner->id, 'email' => $owner->email, 'gym_id' => $owner->gym_id]);

                $this->initializeGym->handle($gym);
                Log::info('Branch created', ['gym_id' => $gym->id]);

                // Use selected plan_id if provided, otherwise fall back to trial
                $planId = $data['plan_id'] ?? null;
                $this->assignPlan->handle($gym, $planId);
                Log::info('Subscription assigned', ['gym_id' => $gym->id, 'plan_id' => $planId]);

                Log::info('Registration complete', ['user_id' => $owner->id, 'gym_id' => $gym->id]);

                // Redirect to login page instead of auto-logging in
                return redirect()->route('platform.onboarding.complete');
            });
        } catch (Throwable $exception) {
            Log::error('Onboarding failed', [
                'email' => $data['email'] ?? null,
                'exception' => $exception,
            ]);

            throw $exception;
        }
    }
}
