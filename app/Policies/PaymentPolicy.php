<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Enums\Permission;

class PaymentPolicy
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
        return $user->hasPermission(Permission::PAYMENTS_VIEW->value);
    }

    public function view(User $user, Payment $payment)
    {
        return $user->gym_id === $payment->gym_id && $user->hasPermission(Permission::PAYMENTS_VIEW->value);
    }

    public function create(User $user)
    {
        return $user->hasPermission(Permission::PAYMENTS_CREATE->value);
    }

    public function update(User $user, Payment $payment)
    {
        return $user->gym_id === $payment->gym_id && $user->hasPermission(Permission::PAYMENTS_EDIT->value);
    }

    public function delete(User $user, Payment $payment)
    {
        return $user->gym_id === $payment->gym_id && $user->hasPermission(Permission::PAYMENTS_DELETE->value);
    }

    public function restore(User $user, Payment $payment)
    {
        return $this->delete($user, $payment);
    }

    public function forceDelete(User $user, Payment $payment)
    {
        return $this->delete($user, $payment);
    }
}
