<?php

namespace App\Enums;

enum Permission: string
{
    // Members
    case MEMBERS_VIEW = 'members.view';
    case MEMBERS_CREATE = 'members.create';
    case MEMBERS_EDIT = 'members.edit';
    case MEMBERS_DELETE = 'members.delete';

    // Trainers
    case TRAINERS_VIEW = 'trainers.view';
    case TRAINERS_CREATE = 'trainers.create';
    case TRAINERS_EDIT = 'trainers.edit';
    case TRAINERS_DELETE = 'trainers.delete';

    // Attendance
    case ATTENDANCE_MARK = 'attendance.mark';
    case ATTENDANCE_VIEW = 'attendance.view';

    // Payments
    case PAYMENTS_VIEW = 'payments.view';
    case PAYMENTS_CREATE = 'payments.create';
    case PAYMENTS_EDIT = 'payments.edit';
    case PAYMENTS_DELETE = 'payments.delete';

    // Workouts
    case WORKOUTS_ASSIGN = 'workouts.assign';
    case WORKOUTS_VIEW = 'workouts.view';

    // Reports
    case REPORTS_VIEW = 'reports.view';

    // Settings
    case SETTINGS_MANAGE = 'settings.manage';

    // Gyms
    case GYMS_VIEW = 'gyms.view';
    case GYMS_MANAGE = 'gyms.manage';

    // Branches
    case BRANCHES_VIEW = 'branches.view';
    case BRANCHES_MANAGE = 'branches.manage';

    // Subscriptions
    case SUBSCRIPTIONS_MANAGE = 'subscriptions.manage';

    // Notifications
    case NOTIFICATIONS_MANAGE = 'notifications.manage';
}
