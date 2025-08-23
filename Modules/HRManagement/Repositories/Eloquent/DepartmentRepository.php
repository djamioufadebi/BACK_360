<?php

namespace Modules\HRManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Department;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Transformers\Department\DepartmentResource;
use Modules\HRManagement\Repositories\Contracts\DepartmentRepositoryInterface;

class DepartmentRepository implements DepartmentRepositoryInterface
{

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Department::with(['childrenRecursive.parent', 'parent']);


        //$query = Department::with('employees', 'parent');

        $searchTerm = $request->input('search');
        if ($searchTerm) {
            $query->where('name', 'LIKE', "%{$searchTerm}%");
        }

        $perPage = $request->input('per_page', 10);
        $departments = $query->paginate($perPage);

        return DepartmentResource::collection($departments);
    }

    public function create($data): Department
    {
        return Department::create($data);
    }

    public function findByUuid($uuid): Department
    {
        $department = Department::where('uuid', $uuid)->first();
        if (!$department) {
            throw new ModelNotFoundException('Département non trouvé');
        }
        return $department;
    }

    public function findById($id): Department
    {
        $department = Department::find($id);
        if (!$department) {
            throw new ModelNotFoundException('Département non trouvé');
        }
        return $department;
    }

    public function update(Department $department, array $data): Department
    {
        $department->update($data);
        $department->load('employees', 'parent');
        return $department;
    }

    public function delete(Department $department): bool
    {
        return $department->delete();
    }
}
