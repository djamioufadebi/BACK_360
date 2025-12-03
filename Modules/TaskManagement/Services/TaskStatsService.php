<?php

namespace Modules\TaskManagement\Services;

use Modules\TaskManagement\Repositories\Eloquent\TaskStatRepository;

class TaskStatsService 
{

        public function __construct(
        private TaskStatRepository $taskRepository,
    ) {}
        
        /**
         * 
         */
    public function getTasksStats($user)
    {
        return $this->taskRepository->getTasksStats($user);
    }
    
}