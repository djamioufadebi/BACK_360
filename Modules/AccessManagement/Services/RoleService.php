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
        $label = $role['label'];
        $name = Str::slug($role['label']);
        if (Role::where('name', $name)->exists()) {
            throw new ValidationException('Un rôle avec ce nom existe déjà.');
        }
        $role['name'] = $name;
        $role['label'] = $label;
        $role = $this->role_repository->createRole($role);
        if (! empty($permissions)) {
            $this->role_repository->assignPermissionsToRole($role, $permissions);
        }

        return $role->load('permissions');
    }


    /**
     * updateRole
     *
     * @param  int $role_id
     * @param  array $new_data
     * @param  array $permissions
     * @return Role
     */
    public function updateRole($role_id, $new_data, $permissions = []): Role
    {
        return DB::transaction(function () use ($role_id, $new_data, $permissions) {
            $role = $this->findRoleById($role_id);
            $updateData = [];
            if (!empty($new_data['label'])) {
                $newLabel = $new_data['label'];
                $newName = Str::slug($newLabel);

                if (
                    $newName !== $role->name &&
                    Role::where('name', $newName)
                    ->where('id', '!=', $role->id)
                    ->exists()
                ) {
                    throw new ValidationException('Un rôle avec ce nom existe déjà.');    
                }

                $updateData['label'] = $newLabel;
                $updateData['name'] = $newName;
            }

            if (isset($new_data['guard_name'])) {
                $updateData['guard_name'] = $new_data['guard_name'];
            }

            $updatedRole = $this->role_repository->updateRole($role->id, $updateData);

            $updatedRole->syncPermissions($permissions ?? []);

            return $updatedRole->load('permissions');
        });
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
