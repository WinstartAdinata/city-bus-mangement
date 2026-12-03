<?php

return [
    [
        'label' => 'Dashboard',
        'route' => 'dashboard',
        'icon' => '▦',
        'roles' => ['admin', 'user'],
    ],
    [
        'label' => 'Fleet Management',
        'route' => 'fleet.index',
        'icon' => '▣',
        'roles' => ['user'],
    ],
    [
        'label' => 'Route Management',
        'route' => 'routes.index',
        'icon' => '⇄',
        'roles' => ['user'],
    ],
    [
        'label' => 'Schedule & Trip',
        'route' => 'trips.index',
        'icon' => '▤',
        'roles' => ['user'],
    ],
    [
        'label' => 'Price Management',
        'route' => 'prices.index',
        'icon' => '＄',
        'roles' => ['user'],
    ],
    [
        'label' => 'Payment Methods',
        'route' => 'payment-methods.index',
        'icon' => '▤',
        'roles' => ['user'],
    ],
    [
        'label' => 'Booking',
        'route' => 'bookings.index',
        'icon' => '▣',
        'roles' => ['user'],
    ],
    [
        'label' => 'Transaction Report',
        'route' => 'reports.index',
        'icon' => '▥',
        'roles' => ['user'],
    ],
    [
        'label' => 'Change Password',
        'route' => 'password.edit',
        'icon' => '⚙',
        'roles' => ['admin', 'user'],
    ],
    [
        'label' => 'Account Management',
        'route' => 'accounts.index',
        'icon' => '♙',
        'roles' => ['admin'],
    ],
];
