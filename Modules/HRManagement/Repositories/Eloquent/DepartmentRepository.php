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

        $query = Department::with('employees');

        $searchTerm = $request->input('search');
        if ($searchTerm) {
            $query->where('name', 'LIKE', "%{$searchTerm}%");
        }

        $perPage = $request->input('per_page', 10);
        $departments = $query->paginate($perPage);

        if ($departments->isEmpty()) {
            Log::warning('Aucune donnée de département trouvée avec les filtres appliqués: ' . json_encode($request->only(['search', 'per_page'])));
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
        return $department->load('employees');
    }

    public function deleteDepartment($uuid)
    {
        $department = $this->getDepartmentByUuid($uuid);
        return $department->delete();
    }

}
