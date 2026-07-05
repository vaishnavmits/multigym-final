<?php

namespace App\Policies;

use App\Models\Trainer;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Enums\Permission;

class TrainerPolicy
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
        return $user->hasPermission(Permission::TRAINERS_VIEW->value);
    }

    public function view(User $user, Trainer $trainer)
    {
        return $user->gym_id === $trainer->gym_id && $user->hasPermission(Permission::TRAINERS_VIEW->value);
    }

    public function create(User $user)
    {
        return $user->hasPermission(Permission::TRAINERS_CREATE->value);
    }

    public function update(User $user, Trainer $trainer)
    {
        return $user->gym_id === $trainer->gym_id && $user->hasPermission(Permission::TRAINERS_EDIT->value);
    }

    public function delete(User $user, Trainer $trainer)
    {
        return $user->gym_id === $trainer->gym_id && $user->hasPermission(Permission::TRAINERS_DELETE->value);
    }

    public function restore(User $user, Trainer $trainer)
    {
        return $this->delete($user, $trainer);
    }

    public function forceDelete(User $user, Trainer $trainer)
    {
        return $this->delete($user, $trainer);
    }
}
