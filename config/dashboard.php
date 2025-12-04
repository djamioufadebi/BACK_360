<?php

use Modules\DashboardManagement\Providers\MailStatsProvider;
use Modules\DashboardManagement\Providers\TaskStatsProvider;
use Modules\DashboardManagement\Providers\AbsenceStatProvider;
use Modules\DashboardManagement\Providers\AnnounceStatsProvider;
use Modules\DashboardManagement\Providers\FleetStatProvider;
use Modules\DashboardManagement\Providers\ClientManagementStatProvider;
use Modules\DashboardManagement\Providers\InvoiceStatProvider;

return [
    'cache_ttl'     => env('DASHBOARD_CACHE_TTL', 60),
    'latest_limit'  => env('DASHBOARD_LATEST_LIMIT', 10),

    'providers' => [
        // AnnounceStatsProvider::class,
        // TaskStatsProvider::class,
        // MailStatsProvider::class,
        // AbsenceStatProvider::class,
        // FleetStatProvider::class,
        // ClientManagementStatProvider::class,
        // InvoiceStatProvider::class,
    ],
];
