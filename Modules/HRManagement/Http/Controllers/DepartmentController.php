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
    protected DepartmentService $department_service;

    public function __construct(DepartmentService $department_service)
    {
        $this->department_service = $department_service;
    }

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
        return successResponse('Liste des départements.', DepartmentResource::collection($departments));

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
     * @bodyParam department_manager string nullable Le nom du gestionnaire. Exemple: Alice Smith
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Département créé avec succès.",
     *   "data": {
     *     "id": 1,
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "name": "IT Department",
     *     "description": "Département informatique",
     *     "department_manager": "Alice Smith"
     *   }
     * }
     * @response 422 {
     *   "message": "Les données fournies ne sont pas valides."
     * }
     */
    public function store(StoreDepartmentRequest $department_request)
    {
        try {
            $department = $this->department_service->storeDepartment($department_request->validated());
            Log::info('Département créé avec succès');
            return createdResponse('Département créé avec succès.', new DepartmentResource($department));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la création du département: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
     *     "department_manager": "Alice Smith"
     *   }
     * }
     * @response 404 {
     *   "message": "Département non trouvé."
     * }
     */
    public function show(Department $department)
    {
        return successResponse('Département trouvé.', new DepartmentResource($department));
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
        try {
            $updatedDepartment = $this->department_service->updateDepartment($department->uuid, $request->validated());
            return successResponse('Département mis à jour avec succès.', new DepartmentResource($updatedDepartment));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour du département: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
        try {
            $this->department_service->deleteDepartment($department->uuid);
            return successResponse('Département supprimé avec succès.');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression du département: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Département non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }
}
