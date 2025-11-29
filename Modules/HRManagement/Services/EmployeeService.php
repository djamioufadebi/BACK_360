<?php

namespace Modules\HRManagement\Services;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\HRManagement\Entities\Employee;

use Modules\FileManagement\Services\DocumentService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Eloquent\EmployeeRepository;

class EmployeeService
{
    public function __construct(protected EmployeeRepository $employee_repository, protected DocumentService $document_service) {}

    public function storeEmployee(array $data)
    {
        return DB::transaction(function () use ($data) {

            $employee = $this->employee_repository->create($data);

            // Si system_access est true, créer un utilisateur associé
            if ($data['system_access'] === true) {
                $temp_pwd = Str::random(8);
                $user = User::create([
                    'last_name' => $data['last_name'],
                    'first_name' => $data['first_name'],
                    'email' => $data['email'],
                    'target_id' => $employee->id,
                    'target_type' => get_class($employee),
                    'password' => Hash::make($temp_pwd),
                    'email_verified_at' => Carbon::now(),
                    'roles' => $data['roles'],
                ]);
                // Synchroniser les rôles si nécessaire
                $user->syncRoles($data['roles']);
            }

            return [
                'employee' => $employee,
                'temp_pwd' => isset($temp_pwd) ? $temp_pwd : null
            ];
        });
    }

    public function getAllEmployees(Request $request): AnonymousResourceCollection
    {
        return $this->employee_repository->all($request);
    }

    public function updateEmployee(Employee $employee, array $data)
    {
        return DB::transaction(function () use ($employee, $data) {

            // Mettre à jour les données de l'employé
            $employee->update($data);

            // Gérer la logique de system_access
            $currentSystemAccess = $employee->getOriginal('system_access');
            $newSystemAccess = $data['system_access'] ?? $currentSystemAccess;

            if ($newSystemAccess && !$currentSystemAccess) {
                // Passer de 0 à 1 : créer un utilisateur si aucun n'existe
                if (!$employee->user) {
                    $temp_pwd = Str::random(8); // Générer un mot de passe temporaire
                    $user = User::create([
                        'last_name' => $data['last_name'] ?? $employee->last_name,
                        'first_name' => $data['first_name'] ?? $employee->first_name,
                        'email' => $data['email'] ?? $employee->email,
                        'target_id' => $employee->id,
                        'target_type' => get_class($employee),
                        'password' => Hash::make($temp_pwd),
                        'temp_pwd' => $temp_pwd,
                        'roles' => $data['roles'] ?? ['"human-resource"'],
                    ]);

                    // Synchroniser les rôles
                    $user->syncRoles($data['roles']);
                }
            } elseif (!$newSystemAccess && $currentSystemAccess) {
                // Passer de 1 à 0 : supprimer ou désactiver l'utilisateur
                if ($employee->user) {
                    $employee->user->delete(); // Ou utilisez $employee->user->update(['active' => false]) si désactivation
                }
            } elseif ($newSystemAccess && $currentSystemAccess && isset($data['email'])) {
                // Si system_access reste 1 et email change, mettre à jour l'utilisateur
                if ($employee->user) {
                    $employee->user->update([
                        'last_name' => $data['last_name'] ?? $employee->last_name,
                        'first_name' => $data['first_name'] ?? $employee->first_name,
                        'email' => $data['email'],
                    ]);
                }
            }

            return $employee; // Retourner l'employé mis à jour
        });
    }

    public function deleteEmployee(Employee $employee)
    {
        return DB::transaction(function () use ($employee) {

            // 1) Documents (MorphMany) : PAS detach() -> supprimer proprement
            $documents = $employee->document()->get();
            foreach ($documents as $doc) {
                // Si ton service supprime le fichier + la ligne en base :
                $this->document_service->deleteDocument($doc, 'employees_pictures');
            }
            // Si deleteDocument ne supprime QUE le fichier, décommente la ligne suivante :
            // $employee->document()->delete();

            // 2) Relations pivot : detach()
            $employee->groups()->detach();
            $employee->events()->detach();
            $employee->discussions()->detach();
            $employee->mailAssignments()->detach();

            // 3) User associé (MorphOne)
            if ($employee->user) {
                $employee->user->delete();
            }

            // 4) Enfin, supprimer l'employé
            return $employee->delete();
        });
    }


    public function markAsResponsible(Employee $employee)
    {
        return DB::transaction(function () use ($employee) {

            $status = !$employee->is_responsible;
            //mettre à jour le département
            $employee->department->update([
                'responsible_id' => $employee->id
            ]);

            //mettre à jour l'employé
            $employee->update([
                'is_responsible' => $status
            ]);

            return $employee;
        });
    }
}
