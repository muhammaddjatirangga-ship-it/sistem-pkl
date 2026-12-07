<?php

namespace App\Support;

use App\Models\User;

class SidebarMenu
{
    /** @var array<string, string> */
    private const ROLE_LABELS = [
        'siswa' => 'Tester',
        'pembimbing' => 'PM',
        'programmer' => 'Programmer',
        'admin' => 'Admin',
    ];

    /**
     * @return list<array{
     *     key: string,
     *     label: string,
     *     icon: string,
     *     url: string|null,
     *     locked: bool,
     *     active: bool,
     *     allowed_roles: string
     * }>
     */
    public static function for(User $user): array
    {
        return array_map(
            fn (array $item): array => self::build($item, $user),
            config('navigation.sidebar', [])
        );
    }

    /**
     * @param  array{
     *     key: string,
     *     label: string,
     *     icon: string,
     *     roles: list<string>,
     *     routes: array<string, string>,
     *     active: list<string>
     * }  $item
     * @return array{
     *     key: string,
     *     label: string,
     *     icon: string,
     *     url: string|null,
     *     locked: bool,
     *     active: bool,
     *     allowed_roles: string
     * }
     */
    private static function build(array $item, User $user): array
    {
        $routeName = $item['routes'][$user->role] ?? null;
        $locked = $routeName === null || ! in_array($user->role, $item['roles'], true);

        return [
            'key' => $item['key'],
            'label' => $item['label'],
            'icon' => $item['icon'],
            'url' => $locked ? null : route($routeName),
            'locked' => $locked,
            'active' => ! $locked && request()->routeIs(...$item['active']),
            'allowed_roles' => implode(', ', array_map(
                fn (string $role): string => self::ROLE_LABELS[$role] ?? ucfirst($role),
                $item['roles']
            )),
        ];
    }
}
