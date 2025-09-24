<?php

namespace Modules\HRManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Modules\HRManagement\Entities\Department;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Modules\HRManagement\Services\DepartmentService;
use Modules\HRManagement\Http\Requests\DepartmentRequest;

use Modules\HRManagement\Http\Requests\AddEmployeeDepartmentRequest;
use Modules\HRManagement\Transformers\Department\DepartmentResource;
use Modules\HRManagement\Http\Requests\Department\StoreDepartmentRequest;
use Modules\HRManagement\Http\Requests\Department\UpdateDepartmentRequest;

class DepartmentController extends Controller
{
    public function __construct(protected DepartmentService $department_service) {}

    /**
     * @group Administration - Départements
     * @subgroup Gestion des départements
     *
     * Afficher la liste des départements
     *
     * Récupère la liste paginée des départements.
     *
     * @authenticated
     * @queryParam search string Recherche par nom. Exemple: IT
     * @queryParam per_page int Nombre d'éléments par page. Exemple: 10
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des départements.",
     *   "data": {
     *     "data": [
     *       {
     *         "id": 1,
     *         "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *         "name": "IT Department",
     *         "description": "Département informatique",
     *         "department_manager": "Alice Smith"
     *       }
     *     ],
     *     "links": {...},
     *     "meta": {...}
     *   }
     * }
     */
    public function index(Request $request)
    {
        $departments = $this->department_service->getAllDepartments($request);
        return successResponse('Liste des entités.', DepartmentResource::collection($departments));
    }

    /**
     * @group Administration - Départements
     * @subgroup Gestion des départements
     *
     * Créer un département
     *
     * Crée un nouveau département avec les données fournies.
     *
     * @authenticated
     * @bodyParam name string required Le nom du département. Exemple: IT Department
     * @bodyParam description string nullable La description du département. Exemple: Département informatique
     * @bodyParam code string required Le code du département. Exemple: DEP-IT
     * @bodyParam parent_uuid string nullable L'UUID du département parent. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam responsible_uuid string nullable L'UUID du responsable du département. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Département créé avec succès.",
     *   "data": {
     *     "id": 1,
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "name": "IT Department",
     *     "description": "Département informatique",
     *     "code": "IT",
     *     "parent_uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "responsible_uuid": "550e8400-e29b-41d4-a716-446655440000"
     *   }
     * }
     * @response 422 {
     *   "message": "Les données fournies ne sont pas valides."
     * }
     */
    public function store(StoreDepartmentRequest $department_request)
    {
        $department = $this->department_service->storeDepartment($department_request->validated());
        return createdResponse('Entité créé avec succès.', new DepartmentResource($department));
    }

    /**
     * @group Administration - Départements
     * @subgroup Gestion des départements
     *
     * Afficher un département
     *
     * Récupère les détails d'un département spécifique par son UUID.
     *
     * @authenticated
     * @urlParam department string required L'UUID du département. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Département trouvé.",
     *   "data": {
     *     "id": 1,
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "name": "IT Department",
     *     "description": "Département informatique",
     *     "code": "DEP-IT"
     *   }
     * }
     * @response 404 {
     *   "message": "Département non trouvé."
     * }
     */
    public function show(Department $department)
    {

        $department->loadMissing('employees', 'parent', 'childrenRecursive');
        return successResponse('Détail de l\'entité.', new DepartmentResource($department));
    }


    /**
     * @group Administration - Départements
     * @subgroup Gestion des départements
     *
     * Mettre à jour un département
     *
     * Met à jour les informations d'un département existant.
     *
     * @authenticated
     * @urlParam department string required L'UUID du département. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam name string required Le nouveau nom du département. Exemple: IT Department Updated
     * @bodyParam description string nullable La nouvelle description. Exemple: Département informatique mis à jour
     * @bodyParam department_manager string nullable Le nouveau gestionnaire. Exemple: Bob Johnson
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Département mis à jour avec succès.",
     *   "data": {
     *     "id": 1,
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "name": "IT Department Updated",
     *     "description": "Département informatique mis à jour",
     *     "department_manager": "Bob Johnson"
     *   }
     * }
     * @response 422 {
     *   "message": "Les données fournies ne sont pas valides."
     * }
     */
    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $updated_department = $this->department_service->updateDepartment($department, $request->validated());
        $updated_department->loadMissing('employees', 'parent');
        return successResponse('Entité mis à jour avec succès.', new DepartmentResource($updated_department));
    }

    /**
     * @group Administration - Départements
     * @subgroup Gestion des départements
     *
     * Supprimer un département
     *
     * Supprime un département spécifique par son UUID.
     *
     * @authenticated
     * @urlParam department string required L'UUID du département. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Département supprimé avec succès."
     * }
     * @response 404 {
     *   "message": "Département non trouvé."
     * }
     */
    public function destroy(Department $department)
    {
        $this->department_service->deleteDepartment($department);
        return successResponse('Entité supprimée avec succès.');
    }
}
