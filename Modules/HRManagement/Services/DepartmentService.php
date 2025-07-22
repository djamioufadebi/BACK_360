<?php

namespace Modules\HRManagement\Services;

use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Repositories\Eloquent\DepartmentRepository;
use Symfony\Component\HttpFoundation\Response;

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

            return $department;
        } catch (\RuntimeException $e) {
            Log::error('Service : Erreur lors de la création du département: '.$e->getMessage());
            throw new \RuntimeException('Une erreur est survenue lors de la création du département.', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
