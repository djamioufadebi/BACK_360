<?php

namespace Modules\AccessManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AccessManagement\Http\Requests\Role\StoreRoleRequest;
use Modules\AccessManagement\Http\Requests\Role\UpdateRoleRequest;
use Modules\AccessManagement\Services\RoleService;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Roles and Permissions
 *
 * Ces points de terminaisons permettent de gérer les roles and permissions.
 */
class RoleController extends Controller
{
    public function __construct(protected RoleService $role_service) {}

    /**
     * Obtenir tous les rôles
     *
     * Ce point de terminaison permet d'accéder à la liste des roles
     * 
     * @param  mixed $request
     * @return void
     */
    public function index(Request $request)
    {
        $roles = $this->role_service->getAllRoles($request);
        return successResponse('Liste des rôles', $roles);
    }

    /**
     * Ajouter un rôle
     * 
     * Ce point de terminaison permet d'ajouter un rôle.
     *
     * @authenticated
     */
    public function store(StoreRoleRequest $request)
    {
        $role = $request->only('guard_name', 'label');
        $permissions = $request->input('permissions', []);

        $role = $this->role_service->createRole($role, $permissions);
        return createdResponse('Rôle créé avec succès', $role);
    }

    /**
     * Obtenir le détail d'un rôle
     *
     * Ce point de terminaison permet d'avoir le détail d'un rôle.
     *
     * @authenticated
     */
    public function show($id)
    {
        $role = $this->role_service->findRoleById($id);
        return successResponse($role);
    }

    /**
     * Obtenir la mise à jour d'une permission
     *
     * Ce point de terminaison permet de mettre à jour les informations d'un rôle.
     *
     * @authenticated
     */
    public function update(UpdateRoleRequest $request, $role_id)
    {
        $role = $request->only('label', 'guard_name');
        $permissions = $request->input('permissions', []);

        $role = $this->role_service->updateRole($role_id, $role, $permissions);
        return successResponse($role);
    }

    /**
     * Obtenir la suppression d'un rôle
     *
     * Ce point de terminaison permet de supprimer un rôle.
     *
     * @authenticated
     */
    public function destroy($id)
    {
        $this->role_service->deleteRole($id);
        return successResponse('Rôle supprimé avec succès');
    }
}
