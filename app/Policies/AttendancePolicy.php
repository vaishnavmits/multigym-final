<?php

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Enums\Permission;

class AttendancePolicy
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
        return $user->hasPermission(Permission::ATTENDANCE_VIEW->value);
    }

    public function view(User $user, Attendance $attendance)
    {
        return $user->gym_id === $attendance->gym_id && $user->hasPermission(Permission::ATTENDANCE_VIEW->value);
    }

    public function mark(User $user)
    {
        return $user->hasPermission(Permission::ATTENDANCE_MARK->value);
    }

    public function update(User $user, Attendance $attendance)
    {
        return $user->gym_id === $attendance->gym_id && $user->hasPermission(Permission::ATTENDANCE_MARK->value);
    }

    public function delete(User $user, Attendance $attendance)
    {
        return $user->gym_id === $attendance->gym_id && $user->hasPermission(Permission::ATTENDANCE_MARK->value);
    }

    public function restore(User $user, Attendance $attendance)
    {
        return $this->delete($user, $attendance);
    }

    public function forceDelete(User $user, Attendance $attendance)
    {
        return $this->delete($user, $attendance);
    }
}
