<?php

namespace Modules\AccessManagement\Services;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\AccessManagement\Entities\Role;
use Modules\AccessManagement\Repositories\Eloquent\RoleRepository;
use Illuminate\Support\Str;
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
        // Construire le name à partir du label
        $name = Str::slug($new_data['label']);

        if (Role::where('name', $name)->exists()) {
            throw ValidationException::withMessages([
                'name' => ['Un rôle avec existe déjà avec ce .'],
            ]);
        }
        $new_data['name'] = $name;
        DB::beginTransaction();
        $role = $this->findRoleById($role_id);

        $updatedRole = $this->role_repository->updateRole($role->id, $new_data);

        if (!empty($permissions)) {
            $this->role_repository->syncPermissionsForRole($updatedRole, $permissions);
        }
        DB::commit();
        $updatedRole->load('permissions');
        return $updatedRole;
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
