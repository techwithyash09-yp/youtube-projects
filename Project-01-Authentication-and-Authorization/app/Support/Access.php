<?php

namespace App\Support;

/**
 * The single place that lists the built-in ("system") roles and permissions.
 *
 * WHY THIS FILE EXISTS
 * --------------------
 * The routes and views check permissions *by name* (for example
 * `permission:view roles`). If somebody renames or deletes one of those
 * permissions from the UI, that screen would silently stop working.
 * So the app treats everything listed here as "system" data:
 *
 *   - system permissions  -> can be seen and given to roles, but not renamed/deleted
 *   - system roles        -> permissions can be changed, but not renamed/deleted
 *   - Super Admin role    -> completely locked (it bypasses every check, see AppServiceProvider)
 *
 * Anything you create yourself in the UI (custom roles / permissions) is free to edit.
 * The database seeder also reads these lists, so there is only one source of truth.
 */
final class Access
{
    /** The role that is allowed to do everything (checked in AppServiceProvider::boot). */
    public const SUPER_ADMIN = 'Super Admin';

    /** The role every newly registered user receives. */
    public const DEFAULT_ROLE = 'User';

    /** Every permission that the routes / views of this application check by name. */
    public const PERMISSIONS = [
        'view roles',
        'create roles',
        'edit roles',
        'delete roles',

        'view permissions',
        'create permissions',
        'edit permissions',
        'delete permissions',

        'view users',
        'create users',
        'assign roles',
    ];

    /**
     * Role => permissions that the seeder gives to it.
     * "Super Admin" is not listed on purpose: it needs no permissions, it bypasses the check.
     */
    public const ROLE_PERMISSIONS = [
        'Admin'   => self::PERMISSIONS,
        'Manager' => ['view roles', 'view permissions', 'view users'],
        'User'    => [],
    ];

    /** @return list<string> */
    public static function systemRoles(): array
    {
        return [self::SUPER_ADMIN, ...array_keys(self::ROLE_PERMISSIONS)];
    }

    public static function isSystemRole(string $name): bool
    {
        return in_array($name, self::systemRoles(), true);
    }

    public static function isSystemPermission(string $name): bool
    {
        return in_array($name, self::PERMISSIONS, true);
    }
}
