<?php

return [
    [
        'label' => 'messages.menu.dashboard',
        'route' => 'dashboard.index',
        'icon' => 'layout-dashboard',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.fleet_management',
        'route' => 'fleets.index',
        'icon' => 'bus-front',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.route_management',
        'route' => 'routes.index',
        'icon' => 'route',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.schedule_trip',
        'route' => 'trips.index',
        'icon' => 'calendar-days',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.seat_management',
        'route' => 'seats.index',
        'icon' => 'dollar-sign',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.payment_methods',
        'route' => 'payment-methods.index',
        'icon' => 'credit-card',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.booking',
        'route' => 'bookings.index',
        'icon' => 'ticket',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.transaction_report',
        'route' => 'reports.index',
        'icon' => 'chart-no-axes-combined',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.account_management',
        'route' => 'accounts.index',
        'icon' => 'users',
        'roles' => ['admin'],
    ],
    [
        'label' => 'messages.menu.change_password',
        'route' => 'password.edit',
        'icon' => 'lock-keyhole',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.logout',
        'route' => 'logout',
        'icon' => 'log-out',
        'roles' => ['admin', 'user'],
    ],
];
