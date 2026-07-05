<?php

namespace App\Policies;

use App\Models\WorkoutPlan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Enums\Permission;

class WorkoutPlanPolicy
{
    use HandlesAuthorization;

    public function before(User $user, $ability)
    {
        if ($user->isPlatformAdmin()) {
            return true;
        }
    }

    public function viewAny(User $user)
    {
        return $user->hasPermission(Permission::WORKOUTS_VIEW->value);
    }

    public function view(User $user, WorkoutPlan $plan)
    {
        return $user->gym_id === $plan->gym_id && $user->hasPermission(Permission::WORKOUTS_VIEW->value);
    }

    public function create(User $user)
    {
        return $user->hasPermission(Permission::WORKOUTS_ASSIGN->value);
    }

    public function update(User $user, WorkoutPlan $plan)
    {
        return $user->gym_id === $plan->gym_id && $user->hasPermission(Permission::WORKOUTS_ASSIGN->value);
    }

    public function delete(User $user, WorkoutPlan $plan)
    {
        return $user->gym_id === $plan->gym_id && $user->hasPermission(Permission::WORKOUTS_ASSIGN->value);
    }

    public function restore(User $user, WorkoutPlan $plan)
    {
        return $this->delete($user, $plan);
    }

    public function forceDelete(User $user, WorkoutPlan $plan)
    {
        return $this->delete($user, $plan);
    }
}
