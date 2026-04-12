<?php

namespace App\Support;

class CompanyModules
{
    public const DASHBOARD = 'dashboard';

    public const INVOICES = 'invoices';

    public const TRACKINGS = 'trackings';

    public const COMPANY = 'company';

    public const GATES = 'gates';

    public const CARS = 'cars';

    public const DRIVERS = 'drivers';

    public const CUSTOMERS = 'customers';

    public const INVENTORY = 'inventory';

    public const USERS = 'users';

    public const AUDIT_LOGS = 'audit_logs';

    public const ALL = [
        self::DASHBOARD,
        self::INVOICES,
        self::TRACKINGS,
        self::COMPANY,
        self::GATES,
        self::CARS,
        self::DRIVERS,
        self::CUSTOMERS,
        self::INVENTORY,
        self::USERS,
        self::AUDIT_LOGS,
    ];

    public static function normalize(?array $modules, ?string $companyRole = null): array
    {
        $modules = $modules ?? self::defaultsForCompanyRole($companyRole);

        $filtered = [];
        foreach ($modules as $m) {
            if (! is_string($m)) {
                continue;
            }
            $m = trim($m);
            if ($m === '') {
                continue;
            }
            if (! in_array($m, self::ALL, true)) {
                continue;
            }
            $filtered[$m] = true;
        }

        $filtered[self::DASHBOARD] = true;

        $out = array_keys($filtered);
        sort($out);

        return $out;
    }

    public static function defaultsForCompanyRole(?string $companyRole = null): array
    {
        $base = [
            self::DASHBOARD,
            self::INVOICES,
            self::TRACKINGS,
            self::COMPANY,
            self::GATES,
            self::CARS,
            self::DRIVERS,
            self::CUSTOMERS,
            self::INVENTORY,
            self::AUDIT_LOGS,
        ];

        if ($companyRole === 'admin' || $companyRole === 'owner') {
            $base[] = self::USERS;
        }

        return $base;
    }
}
