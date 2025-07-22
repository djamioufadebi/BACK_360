<?php

namespace Modules\HRManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Repositories\Contracts\EmployeeRepositoryInterface;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function createEmployee($data): Employee
    {
        return Employee::create($data);
    }

    public function getEmployeeByUuid($uuid): Employee
    {
        return Employee::where('uuid', $uuid)->firstOrFail();
    }

    public function getEmployeeById($id): Employee
    {
        return Employee::findOrFail($id);
    }

    public function updateEmployee($uuid, $data): Employee
    {
        $employee = $this->getEmployeeByUuid($uuid);

        if (! $employee) {
            throw new ModelNotFoundException('Employé non trouvé');
        }
        $employee->update($data);

        return $employee;
    }

    public function deleteEmployee($uuid): bool
    {
        $employee = $this->getEmployeeByUuid($uuid);

        if (! $employee) {
            throw new ModelNotFoundException('Employé non trouvé');
        }
        $deleted = $employee->delete();

        return $deleted;
    }
}
