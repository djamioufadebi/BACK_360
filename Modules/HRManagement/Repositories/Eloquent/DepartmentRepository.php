<?php

namespace Modules\HRManagement\Repositories\Eloquent;

use Modules\HRManagement\Entities\Department;
use Modules\HRManagement\Repositories\Contracts\DepartmentRepositoryInterface;

class DepartmentRepository implements DepartmentRepositoryInterface
{
    public function createDepartment($data)
    {
        return Department::create($data);
    }
}
