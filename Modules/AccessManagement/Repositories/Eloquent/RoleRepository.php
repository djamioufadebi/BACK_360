<?php

namespace Modules\AccessManagement\Repositories\Eloquent;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Modules\AccessManagement\Entities\Role;
use Modules\AccessManagement\Repositories\Contracts\RoleRepositoryInterface;
use Modules\AccessManagement\Transformers\RoleResource;

class RoleRepository implements RoleRepositoryInterface
{    
    /**
     * Retourne la liste des rôles dans une collection avec recherche dynamique
     *
     * @param  mixed $filters
     * @return AnonymousResourceCollection
     */
    public function getAllRoles($filters = []): AnonymousResourceCollection
    {
        $roles = Role::with('permissions')
            ->when(isset($filters['name']), function ($query) use ($filters) {
                $query->where('name', 'like', '%' . $filters['name'] . '%');
            })
            ->paginate($filters['per_page'] ?? 10); 

        return RoleResource::collection($roles);
    }
    
    /**
     * Retourne un rôle par son identifiant
     *
     * @param  mixed $role_id
     * @return Role
     */
    public function getRoleById($role_id): Role
    {
        return Role::with('permissions')->find($role_id);
    }

    
    /**
     * Retourne un rôle créé
     *
     * @param  mixed $data
     * @return Role
     */
    public function createRole($data): Role
    {
        return Role::create($data);
    }

    
    /**
     * Retourne une permission mise à jour
     *
     * @param  mixed $role_id
     * @param  mixed $new_data
     * @return Role
     */
    public function updateRole($role_id, $new_data): Role
    {
        $role = Role::findOrFail($role_id);
        $role->update($new_data);
        return $role;
    }

    
    /**
     * Retourne une valeur booléenne suite à la suppression
     *
     * @param  mixed $role_id
     * @return bool
     */
    public function deleteRole($role_id): bool
    {
        $role = Role::findOrFail($role_id);
        $role->delete();

        return true;
    }
    
    /**
     * assignPermissionsToRole
     *
     * @param  mixed $role
     * @param  mixed $permissions
     * @return void
     */
    public function assignPermissionsToRole($role, $permissions)
    {
        return $role->givePermissionTo($permissions);
    }
    
    /**
     * syncPermissionsForRole
     *
     * @param  mixed $role
     * @param  mixed $permissions
     * @return void
     */
    public function syncPermissionsForRole($role, $permissions)
    {
        return $role->syncPermissions($permissions);
    }
    
    /**
     * revokePermissionsFromRole
     *
     * @param  mixed $role
     * @param  mixed $permissions
     * @return void
     */
    public function revokePermissionsFromRole($role, $permissions)
    {
        return $role->revokePermissionTo($permissions);
    }
}
