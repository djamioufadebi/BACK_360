<?php

namespace Modules\VisitorManagement\Services;

use Illuminate\Http\Request;
use Modules\VisitorManagement\Repositories\Eloquent\VisitorStatRepository;

class VisitorStatService 
{
    public function __construct(protected VisitorStatRepository $visitor_stat_repository) {}

    /**
     * Get visitor stats
     * @return array
     */
    public function getVisitorStats(Request $request)
    {
        return $this->visitor_stat_repository->getVisitorStats($request);
    }

}