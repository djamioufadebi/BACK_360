<?php

use Modules\DashboardManagement\Providers\MailStatsProvider;
use Modules\DashboardManagement\Providers\TaskStatsProvider;
use Modules\DashboardManagement\Providers\AbsenceStatProvider;
use Modules\DashboardManagement\Providers\AnnounceStatsProvider;
use Modules\DashboardManagement\Providers\FleetStatProvider;
use Modules\DashboardManagement\Providers\ClientManagementStatProvider;
use Modules\DashboardManagement\Providers\InvoiceStatProvider;

return [
    'cache_ttl' => 60,

    'default_limit' => 5,

    'providers' => [
        AnnounceStatsProvider::class,
        TaskStatsProvider::class,
        MailStatsProvider::class,
        AbsenceStatProvider::class,
        FleetStatProvider::class,
        ClientManagementStatProvider::class,
        InvoiceStatProvider::class,
    ],
];
