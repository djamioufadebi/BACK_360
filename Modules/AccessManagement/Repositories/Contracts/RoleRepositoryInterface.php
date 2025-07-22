<?php

namespace Modules\AccessManagement\Repositories\Contracts;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AccessManagement\Entities\Role;

interface RoleRepositoryInterface
{    
    /**
     * Doit implémenter la méthode de récupération des rôles
     *
     * @return AnonymousResourceCollection
     */
    public function getAllRoles(): AnonymousResourceCollection;


    /**
     * Doit implémenter la méthode de récupération d'un rôle par son id
     *
     * @param  mixed $role_id
     * @return Role
     */
    public function getRoleById($role_id): Role;

    
    /**
     * Doit implémenter la méthode de création d'un rôle
     *
     * @param  mixed $data
     * @return Role
     */
    public function createRole($data): Role;

        
    /**
     * Doit implémenter la méthode de mise à jour d'un rôle
     *
     * @param  mixed $role_id
     * @param  mixed $new_data
     * @return void
     */
    public function updateRole($role_id, $new_data);
    
    
    /**
     * Doit implémenter la méthode de suppression d'un rôle
     *
     * @param  mixed $role_id
     * @return void
     */
    public function deleteRole($role_id);

    
    /**
     * Doit implémenter la fonction d'ajout de permissions à un rôle
     *
     * @param  mixed $role
     * @param  mixed $permissions
     * @return void
     */
    public function assignPermissionsToRole($role, $permissions);
    
    
    /**
     * Doit implémenter la fonction d'assignation des permissions à un rôle en écrasant les précédents
     *
     * @param  mixed $role
     * @param  mixed $permissions
     * @return void
     */
    public function syncPermissionsForRole($role, $permissions);
    
    
    /**
     * Doit implémenter la fonction de suppression de permissions d'un rôle
     *
     * @param  mixed $role
     * @param  mixed $permissions
     * @return void
     */
    public function revokePermissionsFromRole($role, $permissions);
}
