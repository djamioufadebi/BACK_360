<?php

namespace Modules\HRManagement\Repositories\Eloquent;



use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Department;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Transformers\Department\DepartmentResource;
use Modules\HRManagement\Repositories\Contracts\DepartmentRepositoryInterface;

class DepartmentRepository implements DepartmentRepositoryInterface
{
    public function createDepartment($data)
    {
        return Department::create($data);
    }

    public function getAllDepartments(Request $request): AnonymousResourceCollection
    {
        $query = Department::query();

        // Appliquer la recherche personnalisée sur les champs pertinents
        $departments = customMultipleResearch(
            $query,
            $request->all(),
            ['name', 'description', 'department_manager'],
            ''
        );

        if ($departments->isEmpty()) {
            Log::warning('Aucune donnée de département trouvée avec les filtres appliqués.');
        }
        return DepartmentResource::collection($departments);
    }

    public function getDepartmentByUuid($uuid)
    {
        return Department::where('uuid', $uuid)->firstOrFail();
    }

    public function updateDepartment($uuid, array $data)
    {
        $department = $this->getDepartmentByUuid($uuid);
        $department->update($data);
        return $department;
    }

    public function deleteDepartment($uuid)
    {
        $department = $this->getDepartmentByUuid($uuid);
        return $department->delete();
    }

}
