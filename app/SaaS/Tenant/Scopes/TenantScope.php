<?php

namespace App\SaaS\Tenant\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // If the application is in demo mode for this session, limit to the seeded demo gym
        if (session('demo_mode')) {
            $demoGymId = \App\Models\Gym::where('email', 'demo@example.com')->value('id');

            if ($demoGymId) {
                $builder->where($model->getTable() . '.gym_id', $demoGymId);
            }

            return;
        }

        $gymId = current_gym_id();

        if ($gymId === null || $this->isGlobalAdmin()) {
            return;
        }

        $builder->where($model->getTable() . '.gym_id', $gymId);
    }

    protected function isGlobalAdmin(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin', 'super_admin']);
    }
}
