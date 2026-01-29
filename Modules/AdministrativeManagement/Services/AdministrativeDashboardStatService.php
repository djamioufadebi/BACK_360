<?php

namespace Modules\AdministrativeManagement\Services;

use Modules\AdministrativeManagement\Repositories\Eloquent\AdministrativeDashboardStatRepository;

class AdministrativeDashboardStatService 
{

    
        public function __construct(
        private AdministrativeDashboardStatRepository $administrativeDashboardStatRepository,
    ) {}

        /**
         *
         */
    public function getDashboardStats($user)
    {
        return $this->administrativeDashboardStatRepository->getDashboardStats($user);
    }
   
}