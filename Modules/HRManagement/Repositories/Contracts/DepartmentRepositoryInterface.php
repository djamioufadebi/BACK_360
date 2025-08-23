<?php

namespace Modules\HRManagement\Repositories\Contracts;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Entities\Department;

interface DepartmentRepositoryInterface
{
    public function create(array $data): Department;
    public function all(Request $request): AnonymousResourceCollection;
    public function findByUuid($uuid): Department;
    public function findById($id): Department;
    public function update(Department $department, array $data): Department;
    public function delete(Department $department): bool;

}
