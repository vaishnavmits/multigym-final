<?php

namespace App\Policies;

use App\Models\Gym;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Enums\Permission;

class GymPolicy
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
        return $user->hasPermission(Permission::GYMS_VIEW->value) || $user->isPlatformAdmin();
    }

    public function view(User $user, Gym $gym)
    {
        return $user->gym_id === $gym->id || $user->hasPermission(Permission::GYMS_VIEW->value) || $user->isPlatformAdmin();
    }

    public function create(User $user)
    {
        return $user->hasPermission(Permission::GYMS_MANAGE->value) || $user->isPlatformAdmin();
    }

    public function update(User $user, Gym $gym)
    {
        return ($user->gym_id === $gym->id && $user->hasPermission(Permission::GYMS_MANAGE->value)) || $user->isPlatformAdmin();
    }

    public function delete(User $user, Gym $gym)
    {
        return $user->isPlatformAdmin();
    }
}
