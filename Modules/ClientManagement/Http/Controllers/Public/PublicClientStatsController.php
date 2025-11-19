<?php

namespace Modules\ClientManagement\Http\Controllers\Public;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Client;
use Modules\ClientManagement\Services\PublicClientStatsService;

class PublicClientStatsController extends Controller
{
    public function __construct(protected PublicClientStatsService $client_stats_service) {}

    public function stats(Client $client)
    {
        $stats = $this->client_stats_service->getStats($client);

        return successResponse('Stats', $stats);
    }
}
