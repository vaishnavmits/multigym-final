<?php

namespace App\Policies;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class NotificationPolicy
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
        return in_array($user->role, ['owner', 'manager', 'receptionist'], true);
    }

    public function view(User $user, Notification $notification)
    {
        return $user->gym_id === $notification->gym_id && in_array($user->role, ['owner', 'manager', 'receptionist'], true);
    }

    public function create(User $user)
    {
        return in_array($user->role, ['owner', 'manager', 'receptionist'], true);
    }

    public function delete(User $user, Notification $notification)
    {
        return $user->gym_id === $notification->gym_id && $user->hasRole('owner');
    }
}
