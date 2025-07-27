<?php

namespace Modules\HRManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\HRManagement\Repositories\Contracts\EmployeeRepositoryInterface;

class EmployeeRepository implements EmployeeRepositoryInterface
{

    public function getAllEmployees(Request $request): AnonymousResourceCollection
    {
        $query = Employee::query();

        // Appliquer la recherche personnalisée sur les champs pertinents
        $employee = customMultipleResearch(
            $query,
            $request->all(),
            [
                'last_name',
                'first_name','phone',
                'birthday',
                'email',
                'department_id',
                'matricule',
                'cnss_number',
                'ifu',
                'marital_status',
                'address',
                'seniority',
                'nationality'],
            ''
        );

        if ($employee->isEmpty()) {
            Log::warning('Aucune donnée de département trouvée avec les filtres appliqués.');
        }
        return EmployeeResource::collection($employee);
    }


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
