<?php

namespace Modules\AccessManagement\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AccessManagement\Repositories\Eloquent\PermissionRepository;
use Spatie\Permission\Models\Permission;

class PermissionService
{    
    /**
     * __construct
     *
     * @param  mixed $permission_repository
     * @return void
     */
    public function __construct(protected PermissionRepository $permission_repository) {}
    
    
        
    /**
     * Appelle le repository pour récupérer la liste des permissions
     *
     * @return Collection
     */
    public function getAllPermissions(): Collection
    {
        return $this->permission_repository->getAllPermissions();
    }
    
       
    /**
     * Appelle le repository pour récupérer une permission par son identifiant
     *
     * @param  mixed $permission_id
     * @return Permission
     */
    public function findPermissionById($permission_id): Permission
    {
        $permission = $this->permission_repository->getPermissionById($permission_id);
        if (! $permission) {
            throw new ModelNotFoundException('Permission non trouvée.');
        }

        return $permission;
    }
    
       
    /**
     * Appelle le repository pour créer une permission
     *
     * @param  mixed $permission
     * @return Permission
     */
    public function createPermission($permission): Permission
    {
        return $this->permission_repository->createPermission($permission);
    }
    
       
    /**
     * Appelle le repository pour mettre à jour une permission
     *
     * @param  mixed $permission_id
     * @param  mixed $new_data
     * @return Permission
     */
    public function updatePermission($permission_id, $new_data): Permission
    {
        return $this->permission_repository->updatePermission($permission_id, $new_data);
    }
    
    /**
     * Appelle le repository pour supprimer une permission
     *
     * @param  mixed $permission_id
     * @return bool
     */
    public function deletePermission($permission_id): bool
    {
        return $this->permission_repository->deletePermission($permission_id);
    }
}
