<?php

use App\Enums\Permission;

return [
    // role => permissions
    'roles' => [
        'platform' => array_column(Permission::cases(), 'value'),
        'super_admin' => array_column(Permission::cases(), 'value'),
        'owner' => [
            Permission::MEMBERS_VIEW->value,
            Permission::MEMBERS_CREATE->value,
            Permission::MEMBERS_EDIT->value,
            Permission::MEMBERS_DELETE->value,
            Permission::TRAINERS_VIEW->value,
            Permission::TRAINERS_CREATE->value,
            Permission::TRAINERS_EDIT->value,
            Permission::TRAINERS_DELETE->value,
            Permission::ATTENDANCE_VIEW->value,
            Permission::ATTENDANCE_MARK->value,
            Permission::PAYMENTS_VIEW->value,
            Permission::WORKOUTS_VIEW->value,
            Permission::WORKOUTS_ASSIGN->value,
            Permission::REPORTS_VIEW->value,
            Permission::SETTINGS_MANAGE->value,
            Permission::SUBSCRIPTIONS_MANAGE->value,
            Permission::NOTIFICATIONS_MANAGE->value,
        ],
        'manager' => [
            Permission::MEMBERS_VIEW->value,
            Permission::MEMBERS_CREATE->value,
            Permission::MEMBERS_EDIT->value,
            Permission::TRAINERS_VIEW->value,
            Permission::ATTENDANCE_MARK->value,
            Permission::WORKOUTS_ASSIGN->value,
            Permission::REPORTS_VIEW->value,
            Permission::NOTIFICATIONS_MANAGE->value,
        ],
        'receptionist' => [
            Permission::MEMBERS_VIEW->value,
            Permission::MEMBERS_CREATE->value,
            Permission::PAYMENTS_VIEW->value,
            Permission::PAYMENTS_CREATE->value,
            Permission::ATTENDANCE_MARK->value,
        ],
        'trainer' => [
            Permission::MEMBERS_VIEW->value,
            Permission::WORKOUTS_ASSIGN->value,
            Permission::WORKOUTS_VIEW->value,
        ],
        'member' => [
            Permission::WORKOUTS_VIEW->value,
        ],
    ],
];
