<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Enums\Permission;

class BranchPolicy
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
        return $user->hasPermission(Permission::BRANCHES_VIEW->value);
    }

    public function view(User $user, Branch $branch)
    {
        return $user->gym_id === $branch->gym_id && $user->hasPermission(Permission::BRANCHES_VIEW->value);
    }

    public function create(User $user)
    {
        return $user->hasPermission(Permission::BRANCHES_MANAGE->value);
    }

    public function update(User $user, Branch $branch)
    {
        return $user->gym_id === $branch->gym_id && $user->hasPermission(Permission::BRANCHES_MANAGE->value);
    }

    public function delete(User $user, Branch $branch)
    {
        return $user->gym_id === $branch->gym_id && $user->hasPermission(Permission::BRANCHES_MANAGE->value);
    }

    public function restore(User $user, Branch $branch)
    {
        return $this->delete($user, $branch);
    }

    public function forceDelete(User $user, Branch $branch)
    {
        return $this->delete($user, $branch);
    }
}
