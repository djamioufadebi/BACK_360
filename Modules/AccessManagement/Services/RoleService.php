<?php

namespace Modules\AccessManagement\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\AccessManagement\Entities\Role;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AccessManagement\Repositories\Eloquent\RoleRepository;

class RoleService
{
    public function __construct(protected RoleRepository $role_repository) {}


    /**
     * getAllRoles
     *
     * @param  mixed $filters
     * @return AnonymousResourceCollection
     */
    public function getAllRoles($filters): AnonymousResourceCollection
    {
        return $this->role_repository->getAllRoles($filters);
    }

    /**
     * findRoleById
     *
     * @param  mixed $role_id
     * @return Role
     */
    public function findRoleById($role_id): Role
    {
        $role = $this->role_repository->getRoleById($role_id);
        if (! $role) {
            throw new ModelNotFoundException('Rôle non trouvé');
        }
        return $role;
    }

    /**
     * createRole
     *
     * @param  mixed $role
     * @param  mixed $permissions
     * @return Role
     */
    public function createRole($role, $permissions = []): Role
    {
        $name = Str::slug($role['label']);
        if (Role::where('name', $name)->exists()) {
            throw ValidationException::withMessages([
                'name' => ['Un rôle avec existe déjà avec ce nom.'],
            ]);
        }
        $role['name'] = $name;
        $role = $this->role_repository->createRole($role);
        if (! empty($permissions)) {
            $this->role_repository->assignPermissionsToRole($role, $permissions);
        }

        return $role->load('permissions');
    }


    /**
     * updateRole
     *
     * @param  mixed $role_id
     * @param  mixed $new_data
     * @param  mixed $permissions
     * @return Role
     */
    public function updateRole($role_id, $new_data, $permissions = []): Role
    {
        DB::beginTransaction();

        try {
            // Récupérer le rôle existant
            $role = $this->findRoleById($role_id);
            Log::info('Rôle trouvé pour mise à jour: ' . $role->id);

            // Gérer le label et le name de manière conditionnelle
            $updateData = [];
            if (isset($new_data['label']) && !empty($new_data['label'])) {
                $newLabel = $new_data['label'];
                $newName = Str::slug($newLabel);
                // Vérifier l'existence d'un autre rôle avec le même name, sauf le rôle actuel
                if ($newName !== $role->name && Role::where('name', $newName)->where('id', '!=', $role->id)->exists()) {
                    throw ValidationException::withMessages([
                        'name' => ['Un rôle avec ce nom existe déjà.'],
                    ]);
                }
                $updateData['name'] = $newName;
            } else {
                $updateData['name'] = $role->name; // Conserver le name existant
            }

            // Ajouter guard_name si fourni
            if (isset($new_data['guard_name'])) {
                $updateData['guard_name'] = $new_data['guard_name'];
            }

            // Mettre à jour le rôle
            $updatedRole = $this->role_repository->updateRole($role->id, $updateData);

            // Ajouter les nouvelles permissions sans remplacer les existantes
            if (!empty($permissions)) {
                $existingPermissions = $role->permissions->pluck('name')->toArray();
                $newPermissions = array_diff($permissions, $existingPermissions);
                if (!empty($newPermissions)) {
                    $updatedRole->givePermissionTo($newPermissions);
                }
            }

            DB::commit();
            return $updatedRole->load('permissions');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour du rôle: ' . $e->getMessage());
            throw $e;
        }
    }


    /**
     * deleteRole
     *
     * @param  mixed $role_id
     * @return bool
     */
    public function deleteRole($role_id): bool
    {
        $role = $this->findRoleById($role_id);
        return $this->role_repository->deleteRole($role->id);
    }
}
