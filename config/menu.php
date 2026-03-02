<?php

return [
    'main_menu' => [
        [
            'title' => 'Dashboard',
            'url' => 'dashboard',
            'icon' => 'tachometer-alt',
            'sub_menu' => '#'
        ],
        [
            'title' => 'Sample Module',
            'url' => '#',
            'icon' => 'clipboard-list',
            'sub_menu' => [
                [
                    'title' => 'Sample Items',
                    'url' => 'kanban/cards',
                    'icon' => 'credit-card',
                    'sub_menu' => '#'
                ],
                [
                    'title' => 'Suppliers',
                    'url' => 'kanban/suppliers',
                    'icon' => 'truck',
                    'sub_menu' => '#'
                ],
                [
                    'title' => 'Parts',
                    'url' => 'kanban/parts',
                    'icon' => 'cog',
                    'sub_menu' => '#'
                ],
            ]
        ],
        [
            'title' => 'Reports',
            'url' => '#',
            'icon' => 'chart-bar',
            'sub_menu' => [
                [
                    'title' => 'Sample Status',
                    'url' => 'reports/kanban-status',
                    'icon' => 'file-alt',
                    'sub_menu' => '#'
                ],
                [
                    'title' => 'Inventory Report',
                    'url' => 'reports/inventory',
                    'icon' => 'file-alt',
                    'sub_menu' => '#'
                ],
            ]
        ],
        [
            'title' => 'System',
            'url' => '#',
            'icon' => 'cog',
            'sub_menu' => [
                [
                    'title' => 'Users',
                    'url' => 'system/users',
                    'icon' => 'users',
                    'sub_menu' => '#'
                ],
                [
                    'title' => 'User Groups',
                    'url' => 'system/user-groups',
                    'icon' => 'users-cog',
                    'sub_menu' => '#'
                ],
                [
                    'title' => 'Menus',
                    'url' => 'system/menus',
                    'icon' => 'bars',
                    'sub_menu' => '#'
                ],
            ]
        ],
    ],
];
