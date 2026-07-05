<?php

return [
    'model' => App\Models\Gym::class,

    'resolver' => App\SaaS\Tenant\Services\GymResolver::class,

    'cache' => [
        'enabled' => false,
        'ttl' => 3600,
    ],

    'session' => [
        'key' => 'current_gym_id',
    ],

    'default' => [
        'tenant_column' => 'gym_id',
    ],
];
