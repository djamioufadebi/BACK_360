<?php

namespace Modules\HRManagement\Services;

use Illuminate\Http\Request;
use Modules\HRManagement\Entities\Department;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Eloquent\DepartmentRepository;

class DepartmentService
{

    public function __construct(protected DepartmentRepository $department_repository){}

    public function storeDepartment(array $data): Department
    {
        $department = $this->department_repository->create($data);

        return $department->load('employees', 'parent');
    }

    public function getAllDepartments(Request $request): AnonymousResourceCollection
    {
        return $this->department_repository->all($request);
    }

    public function updateDepartment(Department $department, array $data): Department
    {
        $department->update($data);
        return $department->load('employees');
    }

    public function deleteDepartment(Department $department): bool
    {
        return $department->delete();
    }
}
