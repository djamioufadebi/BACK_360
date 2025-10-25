<?php

namespace Modules\DashboardManagement\Services;

class DashboardService 
{
    public function getDashboardStats(): array  
    {

        
        return [
            'tasks' => [
                'total_tasks' => 0,
                'completed_tasks' => 0,
                'pending_tasks' => 0,
                'overdue_tasks' => 0,
            ],
            'projects' => [
                'total_projects' => 0,
                'completed_projects' => 0,
                'pending_projects' => 0,
                'overdue_projects' => 0,
            ],
            'mails' => [
                'total_mails' => 0,
                'affected_mails' => 0,
                'in_progress_mails' => 0,
                'completed_mails' => 0,
                'pending_mails' => 0,
                'overdue_mails' => 0,
            ],
            'products' => [
                'total_products' => 0,
                'completed_products' => 0,
                'pending_products' => 0,
                'overdue_products' => 0,
            ],
            'customizable_articles' => 0,
            'highlighted_articles' => 0,
            'top_five_articles' => [],
            'total_services' => 0,
            'customizable_services' => 0,
            'highlighted_services' => 0,
            'most_ordered_service' => [
                'name' => null,
                'total' => 0
            ],
            'top_five_services' => [],
        ];
    }

    public function getDashboardStatsTaskManagement(): array
    {
        return [
            'total_tasks' => 0,
            'completed_tasks' => 0,
            'pending_tasks' => 0,
            'overdue_tasks' => 0,
        ];
    }

    public function getDashboardStatsProjectManagement(): array
    {
        return [
            'total_projects' => 0,
            'completed_projects' => 0,
            'pending_projects' => 0,
            'overdue_projects' => 0,
        ];
    }

    public function getDashboardStatsMailManagement(): array
    {
        return [
            'total_mails' => 0,
            'affected_mails' => 0,
            'in_progress_mails' => 0,
            'completed_mails' => 0,
            'pending_mails' => 0,
            'overdue_mails' => 0,
        ];
    }

    public function getDashboardStatsProductManagement(): array
    {
        return [
            'total_products' => 0,
            'completed_products' => 0,
            'pending_products' => 0,
            'overdue_products' => 0,
        ];
    }

}