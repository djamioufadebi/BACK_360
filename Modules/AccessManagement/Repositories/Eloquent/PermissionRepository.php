<?php

namespace Modules\AccessManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\Collection;
use Modules\AccessManagement\Repositories\Contracts\PermissionRepositoryInterface;
use Spatie\Permission\Models\Permission;

class PermissionRepository implements PermissionRepositoryInterface
{    
        
    /**
     * Retourne la liste des permission dans une collection
     *
     * @return Collection
     */
    public function getAllPermissions(): Collection
    {
        $permissions = Permission::all();
        return $permissions;

    }
    
  
    /**
     * Retourne une permission par son identifiant
     *
     * @param  mixed $permission_id
     * @return Permission
     */
    public function getPermissionById($permission_id): Permission
    {
        return Permission::findOrFail($permission_id);
    }
    
        
    /**
     * Retourne une permission après création
     *
     * @param  mixed $data
     * @return Permission
     */
    public function createPermission($data): Permission
    {
        return Permission::create($data);
    }
    
      
    /**
     * Retourne une permission après mise à jour
     *
     * @param  mixed $permission_id
     * @param  mixed $new_data
     * @return Permission
     */
    public function updatePermission($permission_id, $new_data): Permission
    {
        $permission = $this->getPermissionById($permission_id);
        if ($permission) {
            $permission->update($new_data);
        }

        return $permission;
    }
    
       
    /**
     * Retourne une valeur booléenne suite à la suppression
     *
     * @param  mixed $permission_id
     * @return bool
     */
    public function deletePermission($permission_id): bool
    {
        $permission = $this->getPermissionById($permission_id);
        if ($permission) {
            $permission->delete();

            return true;
        }

        return false;
    }
}
