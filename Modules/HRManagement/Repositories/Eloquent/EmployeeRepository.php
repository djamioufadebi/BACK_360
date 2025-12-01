<?php

namespace Modules\HRManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\HRManagement\Repositories\Contracts\EmployeeRepositoryInterface;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function __construct(protected DocumentService $document_service) {}

    use DynamicQueryTrait;
    public function all(Request $request): AnonymousResourceCollection
    {

        $query = Employee::with('department', 'document', 'user.roles');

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

    public function create($data): Employee
    {
        return DB::transaction(function () use ($data) {
            $employee = Employee::create($data);
            if (isset($data['picture_path']) && $data['picture_path']) {
                $this->document_service->createDocument($employee, $data['picture_path'], 'employees_pictures');
            }
            return $employee->fresh(['document', 'user.roles']);
        });
    }

    public function findByUuid($uuid): Employee
    {
        $employee = Employee::where('uuid', $uuid)->first();
        if (!$employee) {
            throw new ModelNotFoundException('Employé non trouvé');
        }
        return $employee->fresh(['document', 'user.roles']);
    }

    public function findById($id): Employee
    {
        $employee = Employee::find($id);
        if (!$employee) {
            throw new ModelNotFoundException('Employé non trouvé');
        }
        return $employee->fresh(['document', 'user.roles']);
    }

    public function update(Employee $employee, $data): Employee
    {
        return DB::transaction(function () use ($employee, $data) {
            $employee->update($data);

            // Gestion du document
            $existingDocument = $employee->document()->first();

            if (isset($data['document_path']) && $data['document_path']) {
                $this->document_service->updateDocument(
                    $existingDocument,
                    $employee,
                    $data['document_path'],
                    'employees_pictures'
                );
            } elseif ($existingDocument) {
                // Suppression du document si aucun fichier n'est spécifié
                $this->document_service->deleteDocument($existingDocument, 'employees_pictures');
            }
            return $employee->fresh(['document', 'user.roles']);
        });
    }

    public function delete(Employee $employee): bool
    {
        return DB::transaction(function () use ($employee) {

            // Documents (MorphMany)
            $documents = $employee->document()->get();
            foreach ($documents as $doc) {
                $this->document_service->deleteDocument($doc, 'employees_pictures');
            }
            // $employee->document()->delete(); // si nécessaire (voir remarque ci-dessus)

            // Pivots
            $employee->groups()->detach();
            $employee->events()->detach();
            $employee->discussions()->detach();
            $employee->mailAssignments()->detach();

            // User (MorphOne)
            if ($employee->user) {
                $employee->user->delete();
            }
            $employee->delete();

            return true;
        });
    }

}
