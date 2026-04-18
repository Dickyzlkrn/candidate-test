<?php

namespace App\Support;

class DashboardNavigation
{
    public const OVERVIEW = 'overview';
    public const SUPPLIERS = 'suppliers';
    public const ADD_SUPPLIER = 'add-supplier';
    public const PROFILE = 'profile';

    /**
     * Resolve the single active dashboard section for the current route.
     */
    public static function activeSection(?string $routeName): ?string
    {
        if ($routeName === 'dashboard') {
            return self::OVERVIEW;
        }

        if ($routeName === 'suppliers.create') {
            return self::ADD_SUPPLIER;
        }

        if (
            in_array($routeName, [
                'suppliers.index',
                'suppliers.show',
                'suppliers.edit',
                'suppliers.export',
                'suppliers.import.create',
                'suppliers.import.preview',
                'suppliers.import.resolve',
            ], true)
            || str_starts_with((string) $routeName, 'suppliers.layups.')
        ) {
            return self::SUPPLIERS;
        }

        if (str_starts_with((string) $routeName, 'profile.')) {
            return self::PROFILE;
        }

        return null;
    }
}
