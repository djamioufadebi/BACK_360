<?php

namespace Modules\TaskManagement\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Modules\HRManagement\Entities\Department;
use Modules\TaskManagement\Entities\TaskPlanning;
use Modules\TaskManagement\Repositories\Eloquent\TaskPlanningRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskPlanningService 
{
    public function __construct(protected TaskPlanningRepository $planning_repository) {}


    public function getAllPlannings(Request $request): AnonymousResourceCollection
    {
        return $this->planning_repository->getAllPlannings($request);
    }

    public function getAllPanning(Request $request): AnonymousResourceCollection
    {
        return $this->planning_repository->all($request);
    }

    public function getPlanningById(int $id): ?TaskPlanning
    {
        return $this->planning_repository->findById($id);
    }

    public function getPlanningByUuid(string $uuid): ?TaskPlanning
    {
        return $this->planning_repository->findByUuid($uuid);
    }

    public function createPlanning(array $data): TaskPlanning
    {
        if (isset($data['department_id'])) {
            $data['department_id'] = $this->planning_repository->getDepartmentById($data['department_id']);
        }
        if (isset($data['owner_id'])) {
            $data['owner_id'] = $this->planning_repository->getEmployeeById($data['owner_id']);
        }

        return $this->planning_repository->create($data);
    }


    public function updatePlanning(TaskPlanning $planning, array $data): TaskPlanning
    {
        if (isset($data['department_id'])) {
            $data['department_id'] = $this->planning_repository->getDepartmentById($data['department_id']);
        }
        if (isset($data['owner_id'])) {
            $data['owner_id'] = $this->planning_repository->getEmployeeById($data['owner_id']);
        }
        
        return $this->planning_repository->update($planning, $data);
    }

    public function deletePlanning(TaskPlanning $planning): bool
    {
        return $this->planning_repository->delete($planning);
    }
}