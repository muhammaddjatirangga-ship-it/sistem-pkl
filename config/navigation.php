<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Sidebar Navigation
    |--------------------------------------------------------------------------
    |
    | Setiap role hanya melihat menu yang menjadi haknya. Menu tanpa route
    | untuk role tersebut tidak ditampilkan. Admin merupakan superuser
    | sehingga seluruh menu terbuka.
    |
    */

    'sidebar' => [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'icon' => 'dashboard',
            'roles' => ['siswa', 'pembimbing', 'programmer', 'admin'],
            'routes' => [
                'siswa' => 'siswa.dashboard',
                'pembimbing' => 'pembimbing.dashboard',
                'programmer' => 'programmer.dashboard',
                'admin' => 'admin.dashboard',
            ],
            'active' => [
                'dashboard',
                'siswa.dashboard',
                'pembimbing.dashboard',
                'programmer.dashboard',
                'admin.dashboard',
            ],
        ],
        [
            'key' => 'laporan',
            'label' => 'Laporan Harian',
            'icon' => 'laporan',
            'roles' => ['siswa', 'pembimbing', 'programmer', 'admin'],
            'routes' => [
                'siswa' => 'siswa.laporan',
                'pembimbing' => 'pembimbing.laporan.index',
                'programmer' => 'programmer.laporan.index',
                'admin' => 'pembimbing.laporan.index',
            ],
            'active' => ['siswa.laporan*', 'pembimbing.laporan*', 'programmer.laporan*'],
        ],
        [
            'key' => 'temuan',
            'label' => 'Temuan Tester',
            'icon' => 'temuan',
            'roles' => ['pembimbing', 'admin'],
            'routes' => [
                'pembimbing' => 'pembimbing.temuan.index',
                'admin' => 'pembimbing.temuan.index',
            ],
            'active' => ['pembimbing.temuan.*', 'pembimbing.testing.*'],
        ],
        [
            'key' => 'orders',
            'label' => 'Bug / Request',
            'icon' => 'order',
            'roles' => ['siswa', 'pembimbing', 'programmer', 'admin'],
            'routes' => [
                'siswa' => 'siswa.testing.index',
                'pembimbing' => 'pembimbing.orders.index',
                'programmer' => 'programmer.orders.index',
                'admin' => 'pembimbing.orders.index',
            ],
            'active' => ['siswa.testing.*', 'pembimbing.orders.*', 'programmer.orders.*'],
        ],
        [
            'key' => 'weekly',
            'label' => 'Weekly Meeting',
            'icon' => 'weekly',
            'roles' => ['pembimbing', 'programmer', 'admin'],
            'routes' => [
                'pembimbing' => 'pembimbing.weekly.index',
                'programmer' => 'programmer.weekly.index',
                'admin' => 'pembimbing.weekly.index',
            ],
            'active' => ['pembimbing.weekly.*', 'programmer.weekly.*'],
        ],
        [
            'key' => 'feature',
            'label' => 'Master Feature',
            'icon' => 'feature',
            'roles' => ['admin'],
            'routes' => [
                'admin' => 'pembimbing.features.index',
            ],
            'active' => ['pembimbing.features.*'],
        ],
        [
            'key' => 'user',
            'label' => 'Kelola User',
            'icon' => 'user',
            'roles' => ['admin'],
            'routes' => [
                'admin' => 'admin.user.index',
            ],
            'active' => ['admin.user.*'],
        ],
    ],

];
