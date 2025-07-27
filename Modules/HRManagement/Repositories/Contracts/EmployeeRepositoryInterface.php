<?php

namespace Modules\HRManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface EmployeeRepositoryInterface
{
    public function createEmployee($data): Employee;

    public function getAllEmployees(Request $request): AnonymousResourceCollection;

    public function getEmployeeByUuid($uuid): Employee;

    public function getEmployeeById($id): Employee;

    public function updateEmployee($uuid, $data): Employee;

    public function deleteEmployee($id): bool;
}
