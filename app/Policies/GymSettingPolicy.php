<?php

namespace App\Policies;

use App\Models\GymSetting;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Enums\Permission;

class GymSettingPolicy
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
        return $user->hasPermission(Permission::SETTINGS_MANAGE->value);
    }

    public function view(User $user, GymSetting $setting)
    {
        return $user->gym_id === $setting->gym_id && $user->hasPermission(Permission::SETTINGS_MANAGE->value);
    }

    public function create(User $user)
    {
        return $user->hasPermission(Permission::SETTINGS_MANAGE->value);
    }

    public function update(User $user, GymSetting $setting)
    {
        return $user->gym_id === $setting->gym_id && $user->hasPermission(Permission::SETTINGS_MANAGE->value);
    }

    public function delete(User $user, GymSetting $setting)
    {
        return $user->isPlatformAdmin();
    }
}
