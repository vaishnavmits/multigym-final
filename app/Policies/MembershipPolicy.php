<?php

namespace App\Policies;

use App\Models\Membership;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Enums\Permission;

class MembershipPolicy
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
        return $user->hasPermission(Permission::MEMBERS_VIEW->value);
    }

    public function view(User $user, Membership $membership)
    {
        return $user->gym_id === $membership->gym_id && $user->hasPermission(Permission::MEMBERS_VIEW->value);
    }

    public function create(User $user)
    {
        return $user->hasPermission(Permission::MEMBERS_CREATE->value);
    }

    public function update(User $user, Membership $membership)
    {
        return $user->gym_id === $membership->gym_id && $user->hasPermission(Permission::MEMBERS_EDIT->value);
    }

    public function delete(User $user, Membership $membership)
    {
        return $user->gym_id === $membership->gym_id && $user->hasPermission(Permission::MEMBERS_DELETE->value);
    }

    public function restore(User $user, Membership $membership)
    {
        return $this->delete($user, $membership);
    }

    public function forceDelete(User $user, Membership $membership)
    {
        return $this->delete($user, $membership);
    }
}
