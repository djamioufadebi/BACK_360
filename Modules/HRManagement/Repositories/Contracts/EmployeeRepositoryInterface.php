<?php

namespace Modules\HRManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface EmployeeRepositoryInterface
{
    public function create($data): Employee;

    public function all(Request $request): AnonymousResourceCollection;

    public function findByUuid($uuid): Employee;

    public function findById($id): Employee;

    public function update(Employee $employee, $data): Employee;

    public function delete(Employee $employee): bool;
}
