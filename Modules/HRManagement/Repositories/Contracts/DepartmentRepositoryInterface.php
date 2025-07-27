<?php

namespace Modules\HRManagement\Repositories\Contracts;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface DepartmentRepositoryInterface
{
    public function createDepartment(array $data);
    public function getAllDepartments(Request $request): AnonymousResourceCollection;

    //public function getAllDepartments();
    public function getDepartmentByUuid($uuid);
    public function updateDepartment($uuid, array $data);
    public function deleteDepartment($uuid);

}
