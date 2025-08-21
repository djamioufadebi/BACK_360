<?php

namespace Modules\HRManagement\Services;

use Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Department;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Eloquent\DepartmentRepository;

class DepartmentService
{
    protected DepartmentRepository $department_repository;

    public function __construct(DepartmentRepository $department_repository)
    {
        $this->department_repository = $department_repository;
    }

    public function storeDepartment(array $data)
    {
        $department = $this->department_repository->createDepartment($data);

        return $department->load('employees');
    }

    public function getAllDepartments(Request $request): AnonymousResourceCollection
    {
        return $this->department_repository->getAllDepartments($request);
    }

    public function updateDepartment($uuid, array $data)
    {
        $department = $this->department_repository->getDepartmentByUuid($uuid);
        $department->update($data);
        return $department->load('employees');
    }

    public function deleteDepartment($uuid)
    {
        $department = $this->department_repository->getDepartmentByUuid($uuid);
        return $department->delete();
    }
}
