<?php

namespace Modules\AccessManagement\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;

interface PermissionRepositoryInterface
{    
      
    /**
     * getAllPermissions
     *
     * @return Collection
     */
    public function getAllPermissions(): Collection;
    
    
    /**
     * getPermissionById
     *
     * @param  mixed $permission_id
     * @return Permission
     */
    public function getPermissionById($permission_id): Permission;
    
      
    /**
     * createPermission
     *
     * @param  mixed $sata
     * @return Permission
     */
    public function createPermission($sata): Permission;
    
      
    /**
     * updatePermission
     *
     * @param  mixed $permission_id
     * @param  mixed $new_data
     * @return Permission
     */
    public function updatePermission($permission_id, $new_data): Permission;
    
      
    /**
     * deletePermission
     *
     * @param  mixed $permission_id
     * @return bool
     */
    public function deletePermission($permission_id): bool;
}
