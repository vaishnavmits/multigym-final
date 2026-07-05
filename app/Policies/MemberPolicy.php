<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Member;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MemberPolicy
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

    public function view(User $user, Member $member)
    {
        return $user->gym_id === $member->gym_id && $user->hasPermission(Permission::MEMBERS_VIEW->value);
    }

    public function create(User $user)
    {
        return $user->hasPermission(Permission::MEMBERS_CREATE->value);
    }

    public function update(User $user, Member $member)
    {
        return $user->gym_id === $member->gym_id && $user->hasPermission(Permission::MEMBERS_EDIT->value);
    }

    public function delete(User $user, Member $member)
    {
        return $user->gym_id === $member->gym_id && $user->hasPermission(Permission::MEMBERS_DELETE->value);
    }

    public function restore(User $user, Member $member)
    {
        return $this->delete($user, $member);
    }

    public function forceDelete(User $user, Member $member)
    {
        return $this->delete($user, $member);
    }

    public function mark(User $user, Member $member)
    {
        return $user->gym_id === $member->gym_id && $user->hasPermission(Permission::ATTENDANCE_MARK->value);
    }
}
