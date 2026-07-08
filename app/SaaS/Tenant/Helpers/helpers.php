<?php

use App\SaaS\Tenant\Services\GymResolver;

if (!function_exists('current_gym')) {
    function current_gym(): ?\App\Models\Gym
    {
        return app(GymResolver::class)->current();
    }
}

if (!function_exists('current_gym_id')) {
    function current_gym_id(): ?int
    {
        return app(GymResolver::class)->id();
    }
}

if (!function_exists('tenant')) {
    function tenant(): ?\App\Models\Gym
    {
        return current_gym();
    }
}

if (!function_exists('tenant_id')) {
    function tenant_id(): ?int
    {
        return current_gym_id();
    }
}

