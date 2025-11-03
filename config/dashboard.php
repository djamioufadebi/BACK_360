<?php

use Modules\DashboardManagement\Providers\TaskStatsProvider;
use Modules\DashboardManagement\Providers\AnnounceStatsProvider;
use Modules\DashboardManagement\Providers\MailStatsProvider;

return [
    'cache_ttl' => 60,

    'default_limit' => 5,

    'providers' => [
        AnnounceStatsProvider::class,
        TaskStatsProvider::class,
        MailStatsProvider::class,
    ],
];
