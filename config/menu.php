<?php

return [
    [
        'label' => 'messages.menu.dashboard',
        'route' => 'dashboard',
        'icon' => '▦',
        'roles' => ['admin', 'user'],
    ],
    [
        'label' => 'messages.menu.fleet_management',
        'route' => 'fleet.index',
        'icon' => '▣',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.route_management',
        'route' => 'routes.index',
        'icon' => '⇄',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.schedule_trip',
        'route' => 'trips.index',
        'icon' => '▤',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.price_management',
        'route' => 'prices.index',
        'icon' => '＄',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.payment_methods',
        'route' => 'payment-methods.index',
        'icon' => '▤',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.booking',
        'route' => 'bookings.index',
        'icon' => '▣',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.transaction_report',
        'route' => 'reports.index',
        'icon' => '▥',
        'roles' => ['user'],
    ],
    [
        'label' => 'messages.menu.account_management',
        'route' => 'accounts.index',
        'icon' => '♙',
        'roles' => ['admin'],
    ],
    [
        'label' => 'messages.menu.change_password',
        'route' => 'accounts.password.edit',
        'icon' => '🔒︎',
        'roles' => ['admin'],
    ],
    [
        'label' => 'messages.menu.logout',
        'route' => 'logout',
        'icon' => '⏻',
        'roles' => ['admin', 'user'],
    ],
];
