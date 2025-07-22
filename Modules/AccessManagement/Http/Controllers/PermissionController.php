<?php

namespace Modules\AccessManagement\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\AccessManagement\Http\Requests\Permission\StorePermissionRequest;
use Modules\AccessManagement\Http\Requests\Permission\UpdatePermissionRequest;
use Modules\AccessManagement\Services\PermissionService;

/**
 * @group Roles and Permissions
 *
 * Ces points de terminaisons permettent de gérer les rôles et permissions.
 */
class PermissionController extends Controller
{
    public function __construct(protected PermissionService $permission_service) {}

    /**
     * Obtenir toutes les permissions
     *
     * Ce point de terminaison permet d'accéder à la liste des permisions.
     *
     * @authenticated
     * 
     */
    public function index()
    {
        $permissions = $this->permission_service->getAllPermissions();
        return successResponse('Liste des permissions', $permissions);
    }


    /**
     * Ajouter une permission
     * 
     * Ce point de terminaison permet d'ajouter une permission.
     *
     * @authenticated
     * 
     * @param  mixed $request
     * @return void
     */
    public function store(StorePermissionRequest $request)
    
    {
        $permission = $this->permission_service->createPermission($request->validated());
        return successResponse('Permission créée avec succès', $permission);
    }



    /**
     * Obtenir le détail d'une permission
     *
     * Ce point de terminaison permet d'avoir le détail d'une permission.
     * 
     * @authenticated
     * 
     * @param  mixed $id
     * @return void
     */
    public function show($id)
    {
        $permission = $this->permission_service->findPermissionById($id);
        return successResponse('', $permission);
    }


    /**
     * Obtenir la mise à jour d'une permission
     * 
     * Ce point de terminaison permet de mettre à jour les informations d'une permission.
     * 
     * @authenticated
     *
     * @param  mixed $request
     * @param  mixed $permission_id
     * @return void
     */
    public function update(UpdatePermissionRequest $request, $permission_id)
    {
        $permission = $this->permission_service->updatePermission($permission_id, $request->validated());
        return successResponse('Permission mise à jour avec succès', $permission);
    }

    /**
     * Obtenir la suppression d'une permission
     *
     * Ce point de terminaison permet de supprimer une permission.
     * 
     * @authenticated
     */
    public function destroy($id)
    {
        $this->permission_service->deletePermission($id);
        return successResponse('Permission supprmiée avec succès');
    }
}
