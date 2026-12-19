<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Sidebar Navigation
    |--------------------------------------------------------------------------
    |
    | Satu daftar menu dipakai oleh seluruh role. Setiap role hanya melihat
    | menu yang memiliki route untuk dirinya, sedangkan admin (super admin)
    | melihat seluruh menu karena semua route tersedia untuknya.
    |
    */

    'sidebar' => [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'icon' => 'dashboard',
            'routes' => [
                'siswa' => 'siswa.dashboard',
                'pembimbing' => 'pembimbing.dashboard',
                'programmer' => 'programmer.dashboard',
                'admin' => 'admin.dashboard',
            ],
            'active' => [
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
            'routes' => [
                'siswa' => 'siswa.laporan',
                'pembimbing' => 'pembimbing.laporan.index',
                'programmer' => 'programmer.laporan.index',
                'admin' => 'pembimbing.laporan.index',
            ],
            'active' => [
                'siswa.laporan*',
                'pembimbing.laporan*',
                'programmer.laporan*',
            ],
        ],
        [
            'key' => 'temuan',
            'label' => 'Temuan Tester',
            'icon' => 'temuan',
            'routes' => [
                'pembimbing' => 'pembimbing.temuan.index',
                'admin' => 'pembimbing.temuan.index',
            ],
            'active' => [
                'pembimbing.temuan.*',
                'pembimbing.testing.*',
            ],
        ],
        [
            'key' => 'orders',
            'label' => 'Bug / Request',
            'icon' => 'order',
            'routes' => [
                'siswa' => 'siswa.testing.index',
                'pembimbing' => 'pembimbing.orders.index',
                'programmer' => 'programmer.orders.index',
                'admin' => 'pembimbing.orders.index',
            ],
            'active' => [
                'siswa.testing.*',
                'siswa.orders.*',
                'siswa.saran.*',
                'pembimbing.orders.*',
                'programmer.orders.*',
            ],
        ],
        [
            'key' => 'projects',
            'label' => 'Project',
            'icon' => 'project',
            'routes' => [
                'siswa' => 'siswa.projects.index',
                'pembimbing' => 'pembimbing.projects.index',
                'admin' => 'pembimbing.projects.index',
            ],
            'active' => [
                'siswa.projects.*',
                'pembimbing.projects.*',
            ],
        ],
        [
            'key' => 'push',
            'label' => 'Aktivitas Push',
            'icon' => 'push',
            'routes' => [
                'pembimbing' => 'pembimbing.push.index',
                'admin' => 'pembimbing.push.index',
            ],
            'active' => [
                'pembimbing.push.*',
            ],
        ],
        [
            'key' => 'weekly',
            'label' => 'Weekly Meeting',
            'icon' => 'weekly',
            'routes' => [
                'pembimbing' => 'pembimbing.weekly.index',
                'programmer' => 'programmer.weekly.index',
                'admin' => 'pembimbing.weekly.index',
            ],
            'active' => [
                'pembimbing.weekly.*',
                'programmer.weekly.*',
            ],
        ],
        [
            'key' => 'feature',
            'label' => 'Master Feature',
            'icon' => 'feature',
            'routes' => [
                'admin' => 'pembimbing.features.index',
            ],
            'active' => [
                'pembimbing.features.*',
            ],
        ],
        [
            'key' => 'user',
            'label' => 'Kelola User',
            'icon' => 'user',
            'routes' => [
                'admin' => 'admin.user.index',
            ],
            'active' => [
                'admin.user.*',
            ],
        ],
    ],

];
