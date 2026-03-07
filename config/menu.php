<?php

return [
    'main_menu' => [
        [
            'code'     => 'dashboard',
            'title'    => 'Dashboard',
            'url'      => '/dashboard',
            'icon'     => 'fas fa-tachometer-alt',
            'sub_menu' => '#',
        ],
        [
            'code'     => 'system',
            'title'    => 'System',
            'url'      => '#',
            'icon'     => 'fas fa-cog',
            'sub_menu' => [
                [
                    'code'     => 'users',
                    'title'    => 'Users',
                    'url'      => '/system/users',
                    'icon'     => 'fas fa-users',
                    'sub_menu' => '#',
                ],
                [
                    'code'     => 'user_groups',
                    'title'    => 'User Groups',
                    'url'      => '/system/user-groups',
                    'icon'     => 'fas fa-users-cog',
                    'sub_menu' => '#',
                ],
            ],
        ],
    ],
];
