<?php

namespace Modules\HRManagement\Services;

use Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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
        try {
            $department = $this->department_repository->createDepartment($data);

            return $department->load('employees');
        } catch (\RuntimeException $e) {
            Log::error('Service : Erreur lors de la création du département: '.$e->getMessage());
            throw new \RuntimeException('Une erreur est survenue lors de la création du département.', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getAllDepartments(Request $request): AnonymousResourceCollection
    {
        return $this->department_repository->getAllDepartments($request);
    }

    public function updateDepartment($uuid, array $data)
    {
        try {
            $department = $this->department_repository->getDepartmentByUuid($uuid);
            $department->update($data);
            return $department->load('employees');
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la mise à jour du département: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteDepartment($uuid)
    {
        try {
            $department = $this->department_repository->getDepartmentByUuid($uuid);
            $department->delete();
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la suppression du département: ' . $e->getMessage());
            throw $e;
        }
    }

}
