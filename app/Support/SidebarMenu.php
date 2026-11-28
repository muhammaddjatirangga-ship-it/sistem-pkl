<?php

namespace App\Support;

use App\Models\User;

class SidebarMenu
{
    /**
     * Menu sidebar yang dapat diakses oleh role pengguna.
     *
     * @return list<array{
     *     key: string,
     *     label: string,
     *     icon: string,
     *     url: string,
     *     active: bool
     * }>
     */
    public static function for(User $user): array
    {
        $menu = [];

        foreach (config('navigation.sidebar', []) as $item) {
            $routeName = $item['routes'][$user->role] ?? null;

            if ($routeName === null) {
                continue;
            }

            $menu[] = [
                'key' => $item['key'],
                'label' => $item['label'],
                'icon' => $item['icon'],
                'url' => route($routeName),
                'active' => request()->routeIs(...$item['active']),
            ];
        }

        return $menu;
    }
}
