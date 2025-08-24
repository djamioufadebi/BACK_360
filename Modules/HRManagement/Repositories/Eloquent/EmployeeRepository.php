<?php

namespace Modules\HRManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\HRManagement\Repositories\Contracts\EmployeeRepositoryInterface;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    use DynamicQueryTrait;
    public function all(Request $request): AnonymousResourceCollection
    {

        $query = Employee::with('department');

        // Définir les colonnes recherchables
        $searchableColumns = [
            'last_name',
            'first_name',
            'phone',
            'birthday',
            'email',
            'department_uuid',
            'matricule',
            'cnss_number',
            'ifu',
            'marital_status',
            'address',
            'seniority',
            'nationality',
            'sex',
            'system_access'
        ];
        $query->orderByDesc('created_at');

        // Appliquer la recherche dynamique
        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);

        // Appliquer la pagination et le tri
        $employees = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return EmployeeResource::collection($employees);
    }
    /*public function getAllEmployees(Request $request): AnonymousResourceCollection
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
    }*/

    public function create($data): Employee
    {
        return Employee::create($data);
    }

    public function findByUuid($uuid): Employee
    {
        $employee = Employee::where('uuid', $uuid)->first();
        if (!$employee) {
            throw new ModelNotFoundException('Employé non trouvé');
        }
        return $employee;
    }

    public function findById($id): Employee
    {
        $employee = Employee::find($id);
        if (!$employee) {
            throw new ModelNotFoundException('Employé non trouvé');
        }
        return $employee;
    }

    public function update(Employee $employee, $data): Employee
    {
        $employee->update($data);

        return $employee;
    }

    public function delete(Employee $employee): bool
    {
        return $employee->delete();
    }
}
