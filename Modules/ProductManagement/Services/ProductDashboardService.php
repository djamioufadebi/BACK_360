<?php

namespace Modules\ProductManagement\Services;

use Modules\ProductManagement\Repositories\Eloquent\ProductDashboardRepository;

class ProductDashboardService 
{
    public function __construct(
        private ProductDashboardRepository $product_dashboard_repository
    ) {}
    
    public function getDashboardStats($user)
    {
        return $this->product_dashboard_repository->getDashboardStats($user);
    }
}