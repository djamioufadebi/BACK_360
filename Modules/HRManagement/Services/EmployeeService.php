<?php

namespace Modules\HRManagement\Services;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Modules\HRManagement\Entities\Employee;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Eloquent\EmployeeRepository;

class EmployeeService
{
    protected EmployeeRepository $employee_repository;

    public function __construct(EmployeeRepository $employee_repository)
    {
        $this->employee_repository = $employee_repository;
    }

    public function storeEmployee(array $data)
    {
        try {
            return DB::transaction(function () use ($data) {
                // Créer l'employé avec department_uuid
                $employee = $this->employee_repository->createEmployee($data);

                // Si system_access est true, créer un utilisateur associé
                if ($data['system_access']) {
                    $temp_pwd = Str::random(8); // Générer un mot de passe temporaire
                    $user = User::create([
                        'last_name' => $data['last_name'],
                        'first_name' => $data['first_name'],
                        'email' => $data['email'],
                        'target_id' => $employee->id,
                        'target_type' => get_class($employee),
                        'password' => Hash::make($temp_pwd),
                        'temp_pwd' => $temp_pwd,
                        'roles' => $data['roles'] ?? ['employee'],
                    ]);
                    // Synchroniser les rôles si nécessaire
                    $user->syncRoles($data['roles']); // Ajustez selon vos besoins
                }

                return $employee; // Retourner l'employé (avec user si créé)
            });
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la création de l\'employé: ' . $e->getMessage());
            throw new \RuntimeException('Une erreur est survenue lors de la création de l\'employé.', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getAllEmployees(Request $request): AnonymousResourceCollection
    {
        return $this->employee_repository->getAllEmployees($request);
    }

    public function updateEmployee($uuid, array $data)
    {
        try {
            return DB::transaction(function () use ($uuid, $data) {
                // Récupérer l'employé existant
                $employee = $this->employee_repository->getEmployeeByUuid($uuid);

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
                        $user->syncRoles($data['roles']); // Ajustez selon vos besoins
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
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la mise à jour de l\'employé: ' . $e->getMessage());
            throw $e;
        }
    }


    public function deleteEmployee($uuid)
    {
        try {
            $department = $this->employee_repository->getEmployeeByUuid($uuid);
            $department->delete();
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la suppression du département: ' . $e->getMessage());
            throw $e;
        }
    }
}
