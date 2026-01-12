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
    /**
     * __construct
     *
     * @param  mixed  $permission_service
     * @return void
     */
    public function __construct(protected PermissionService $permission_service) {}

    /**
     * @group Administration - Permissions
     *
     * @subgroup Gestion des permissions
     *
     * Obtenir toutes les permissions
     *
     * Ce point de terminaison permet d'accéder à la liste paginée des permissions disponibles.
     *
     * @authenticated
     *
     * @queryParam per_page int Nombre d'éléments par page. Exemple: 10
     * @queryParam search string Recherche par nom de permission. Exemple: create_user
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des permissions",
     *   "data": {
     *     "data": [
     *       {
     *         "id": 1,
     *         "name": "create_user",
     *         "guard_name": "api",
     *         "created_at": "2025-08-06T12:00:00Z",
     *         "updated_at": "2025-08-06T12:00:00Z"
     *       }
     *     ],
     *     "links": {...},
     *     "meta": {...}
     *   }
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Utilisateur non authentifié."
     * }
     */
    public function index()
    {
        $permissions = $this->permission_service->getAllPermissions();

        return successResponse('Liste des permissions', $permissions);
    }

    /**
     * @group Administration - Permissions
     *
     * @subgroup Gestion des permissions
     *
     * Ajouter une permission
     *
     * Ce point de terminaison permet d'ajouter une nouvelle permission.
     *
     * @authenticated
     *
     * @bodyParam name string required Le nom de la permission. Exemple: create_user
     * @bodyParam guard_name string required Le garde de la permission (ex. api). Exemple: api
     * @bodyParam description string nullable Description de la permission. Exemple: Permet de créer un utilisateur
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Permission créée avec succès",
     *   "data": {
     *     "id": 1,
     *     "name": "create_user",
     *     "guard_name": "api",
     *     "description": "Permet de créer un utilisateur",
     *     "created_at": "2025-08-06T12:00:00Z",
     *     "updated_at": "2025-08-06T12:00:00Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides."
     * }
     */
    public function store(StorePermissionRequest $request)
    {
        $permission = $this->permission_service->createPermission($request->validated());

        return successResponse('Permission créée avec succès', $permission);
    }

    /**
     * @group Administration - Permissions
     *
     * @subgroup Gestion des permissions
     *
     * Obtenir le détail d'une permission
     *
     * Ce point de terminaison permet d'avoir le détail d'une permission spécifique par son ID.
     *
     * @authenticated
     *
     * @urlParam id int required L'ID de la permission. Exemple: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "",
     *   "data": {
     *     "id": 1,
     *     "name": "create_user",
     *     "guard_name": "api",
     *     "description": "Permet de créer un utilisateur",
     *     "created_at": "2025-08-06T12:00:00Z",
     *     "updated_at": "2025-08-06T12:00:00Z"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Permission non trouvée."
     * }
     */
    public function show($id)
    {
        $permission = $this->permission_service->findPermissionById($id);

        return successResponse('', $permission);
    }

    /**
     * @group Administration - Permissions
     *
     * @subgroup Gestion des permissions
     *
     * Mettre à jour une permission
     *
     * Ce point de terminaison permet de mettre à jour les informations d'une permission existante.
     *
     * @authenticated
     *
     * @urlParam permission_id int required L'ID de la permission à mettre à jour. Exemple: 1
     *
     * @bodyParam name string nullable Le nouveau nom de la permission. Exemple: update_user
     * @bodyParam guard_name string nullable Le nouveau garde de la permission. Exemple: api
     * @bodyParam description string nullable Nouvelle description de la permission. Exemple: Permet de mettre à jour un utilisateur
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Permission mise à jour avec succès",
     *   "data": {
     *     "id": 1,
     *     "name": "update_user",
     *     "guard_name": "api",
     *     "description": "Permet de mettre à jour un utilisateur",
     *     "created_at": "2025-08-06T12:00:00Z",
     *     "updated_at": "2025-08-06T12:00:01Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides."
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Permission non trouvée."
     * }
     */
    public function update(UpdatePermissionRequest $request, $permission_id)
    {
        $permission = $this->permission_service->updatePermission($permission_id, $request->validated());

        return successResponse('Permission mise à jour avec succès', $permission);
    }

    /**
     * @group Administration - Permissions
     *
     * @subgroup Gestion des permissions
     *
     * Supprimer une permission
     *
     * Ce point de terminaison permet de supprimer une permission spécifique par son ID.
     *
     * @authenticated
     *
     * @urlParam id int required L'ID de la permission à supprimer. Exemple: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Permission supprimée avec succès"
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Permission non trouvée."
     * }
     */
    public function destroy($id)
    {
        $this->permission_service->deletePermission($id);

        return successResponse('Permission supprimée avec succès');
    }
}
