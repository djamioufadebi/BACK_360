<?php

namespace Modules\HRManagement\Repositories\Contracts;

use Modules\HRManagement\Entities\Employee;

interface EmployeeRepositoryInterface
{
    public function createEmployee($data): Employee;

    public function getEmployeeByUuid($uuid): Employee;

    public function getEmployeeById($id): Employee;

    public function updateEmployee($uuid, $data): Employee;

    public function deleteEmployee($id): bool;
}
