<?php

namespace Modules\HRManagement\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Group;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\Response;

use Modules\HRManagement\Services\GroupService;

use Modules\HRManagement\Transformers\Group\GroupResource;
use Modules\HRManagement\Http\Requests\Group\StoreGroupRequest;
use Modules\HRManagement\Http\Requests\Group\AddEmployeeRequest;
use Modules\HRManagement\Http\Requests\Group\UpdateGroupRequest;
use Modules\HRManagement\Http\Requests\Group\RemoveEmployeesFromGroupRequest;
//php artisan scribe:generate
/**
 * Contrôleur pour la gestion des groupes
 *
 * Ce contrôleur gère toutes les opérations CRUD relatives aux groupes d'employés, ainsi que la gestion des associations entre groupes et employés.
 * Il utilise une architecture basée sur un service (GroupService) et des ressources JSON pour une réponse standardisée.
 */
class GroupController extends Controller
{

    protected GroupService $group_service;

    public function __construct(GroupService $group_service)
    {
        $this->group_service = $group_service;
    }

    /**
     * @group Administration - Groupes
     *
     * Obtenir tous les groupes
     *
     * Récupère la liste paginée des groupes avec une recherche optionnelle par nom et une personnalisation de la pagination.
     * L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.
     *
     * @authenticated
     * @queryParam search string Recherche par nom ou description. Exemple: IT
     * @queryParam per_page int Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15
     * @queryParam sort_by string Champ de tri. Valeurs possibles: name, created_at, updated_at. Par défaut: created_at
     * @queryParam sort_order string Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des groupes",
     *   "data": {
     *     "data": [
     *       {
     *         "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *         "id": 1,
     *         "name": "IT Team",
     *         "description": "Équipe informatique",
     *         "created_by": 1,
     *         "created_at": "2025-08-11T06:00:00Z",
     *         "updated_at": "2025-08-11T06:00:00Z",
     *         "employees": []
     *       }
     *     ],
     *     "links": {
     *       "first": "http://your-app.test/api/groups?page=1",
     *       "last": "http://your-app.test/api/groups?page=2",
     *       "prev": null,
     *       "next": "http://your-app.test/api/groups?page=2"
     *     },
     *     "meta": {
     *       "current_page": 1,
     *       "from": 1,
     *       "last_page": 2,
     *       "path": "http://your-app.test/api/groups",
     *       "per_page": 10,
     *       "to": 10,
     *       "total": 15
     *     }
     *   }
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Non autorisé."
     * }
     */
    public function index(Request $request)
    {
        $groups = $this->group_service->getAllGroups($request);
        return successResponse('Liste des groupes', GroupResource::collection($groups));
    }

    /**
     * @group Administration - Groupes
     *
     * Créer un groupe
     *
     * Crée un nouveau groupe avec les données fournies, en validant les entrées via un FormRequest.
     * L'UUID est généré automatiquement par le modèle.
     *
     * @authenticated
     * @bodyParam name string required Le nom du groupe. Max 100 caractères. Exemple: IT Team
     * @bodyParam description string nullable La description du groupe. Exemple: Équipe informatique
     * @bodyParam created_by int required L'ID de l'utilisateur créateur. Doit exister dans la table users. Exemple: 1
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Groupe créé avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "id": 1,
     *     "name": "IT Team",
     *     "description": "Équipe informatique",
     *     "created_by": 1,
     *     "created_at": "2025-08-11T06:00:00Z",
     *     "updated_at": "2025-08-11T06:00:00Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "name": ["Le champ nom est requis."]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function store(StoreGroupRequest $request)
    {
        try {
            $group = $this->group_service->createGroup($request->validated());
            Log::info('Groupe créé avec succès');
            return createdResponse('Groupe créé avec succès', new GroupResource($group));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la création du groupe: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Groupes
     * @subgroup Gestion des groupes
     *
     * Afficher un groupe
     *
     * Récupère les détails d'un groupe spécifique par son ID.
     *
     * @authenticated
     * @urlParam group int required L'ID du groupe. Exemple: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Détails du groupe",
     *   "data": {
     *     "id": 1,
     *     "name": "IT Team",
     *     "description": "Équipe informatique",
     *     "created_by": 1,
     *     "created_at": "2025-08-11T06:00:00Z",
     *     "updated_at": "2025-08-11T06:00:00Z",
     *     "employees": [
     *       {
     *         "id": 1,
     *         "uuid": "550e8400-e29b-41d4-a716-446655440001",
     *         "last_name": "Doe",
     *         "first_name": "John"
     *       }
     *     ]
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Groupe non trouvé."
     * }
     */
    public function show(Group $group)
    {
        $group->load('employees');
        return successResponse('Détails du groupe', new GroupResource($group));
    }

    /**
     * @group Administration - Groupes
     * @subgroup Gestion des groupes
     *
     * Mettre à jour un groupe
     *
     * Met à jour les informations d'un groupe existant par son UUID.
     *
     * @authenticated
     * @urlParam group string required L'UUID du groupe. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam name string nullable Le nouveau nom du groupe. Max 100 caractères. Exemple: IT Team Updated
     * @bodyParam description string nullable La nouvelle description. Exemple: Équipe informatique mise à jour
     * @bodyParam created_by int nullable L'ID de l'utilisateur créateur. Doit exister dans la table users. Exemple: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Groupe mis à jour avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "id": 1,
     *     "name": "IT Team Updated",
     *     "description": "Équipe informatique mise à jour",
     *     "created_by": 1,
     *     "created_at": "2025-08-11T06:00:00Z",
     *     "updated_at": "2025-08-11T06:00:01Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "name": ["Le champ nom doit être une chaîne de caractères."]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function update(UpdateGroupRequest $request, Group $group)
    {
        try {
            $updatedGroup = $this->group_service->updateGroup($group->id, $request->validated());
            return successResponse('Groupe mis à jour avec succès', new GroupResource($updatedGroup));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour du groupe: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Groupes
     * @subgroup Gestion des groupes
     *
     * Supprimer un groupe
     *
     * Supprime un groupe spécifique par son UUID, en supprimant également les associations avec les employés.
     *
     * @authenticated
     * @urlParam group string required L'UUID du groupe. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Groupe supprimé avec succès"
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Groupe non trouvé."
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Non autorisé."
     * }
     */
    public function destroy(Group $group)
    {
        try {
            $this->group_service->deleteGroup($group->id);
            return successResponse('Groupe supprimé avec succès');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression du groupe: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Groupe non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Groupes
     * @subgroup Gestion des employés dans les groupes
     *
     * Ajouter un employé à un groupe
     *
     * Ajoute un employé spécifique à un groupe.
     *
     * @authenticated
     * @urlParam group int required L'ID du groupe. Exemple: 1
     * @bodyParam employee_id int required L'ID de l'employé. Exemple: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Employé ajouté au groupe avec succès",
     *   "data": {
     *     "id": 1,
     *     "name": "IT Team",
     *     "employees": [
     *       {
     *         "id": 1,
     *         "uuid": "550e8400-e29b-41d4-a716-446655440001",
     *         "last_name": "Doe",
     *         "first_name": "John"
     *       }
     *     ]
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Groupe ou employé non trouvé."
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "L'employé est déjà dans ce groupe."
     * }
     */
    public function addEmployeeToGroup(AddEmployeeRequest $request, Group $group)
    {
        try {
            $employeeId = $request->employee_uuids;
            $group = $this->group_service->addEmployeeToGroup($group->id, $employeeId);
            return successResponse('Employé ajouté au groupe avec succès', new GroupResource($group));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'ajout de l\'employé au groupe: ' . $e->getMessage());
            if ($e->getMessage() === 'L\'employé est déjà dans ce groupe.') {
                return response()->json(['success' => false, 'message' => $e->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * @group Administration - Groupes
     * @subgroup Gestion des employés dans les groupes
     *
     * Supprimer un employé d'un groupe
     *
     * Supprime un employé spécifique d'un groupe en utilisant les UUID respectifs.
     *
     * @authenticated
     * @urlParam group string required L'UUID du groupe. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam employee string required L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Employé supprimé du groupe avec succès"
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Groupe ou employé non trouvé."
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Non autorisé."
     * }
     */
    public function removeEmployeeFromGroup(Group $group, string $employeeUuid)
    {
        try {
            // Convertir l'UUID unique en tableau pour correspondre à l'interface du service
            $employeeUuids = [$employeeUuid];
            $this->group_service->removeEmployeeFromGroup($group->id, $employeeUuids);
            return successResponse('Employé supprimé du groupe avec succès', new GroupResource($group));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression de l\'employé du groupe: ' . $e->getMessage());
            if ($e->getMessage() === 'L\'employé n\'est pas dans ce groupe.') {
                return response()->json(['success' => false, 'message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
            }
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Groupes
     * @subgroup Gestion des employés dans les groupes
     *
     * Supprimer plusieurs employés d'un groupe
     *
     * Supprime plusieurs employés d'un groupe en utilisant leurs UUIDs.
     *
     * @authenticated
     * @urlParam group string required L'UUID du groupe. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employee_uuids array required Les UUIDs des employés à supprimer. Exemple: ["550e8400-e29b-41d4-a716-446655440001", "2d8833aa-9fab-4..."]
     *
     * @response 200 {
     * "success": true,
     * "message": "Employés supprimés du groupe avec succès"
     * }
     * @response 404 {
     * "success": false,
     * "message": "Groupe ou employé(s) non trouvé(s)."
     * }
     * @response 401 {
     * "success": false,
     * "message": "Non autorisé."
     * }
     * @response 422 {
     * "success": false,
     * "message": "Validation error",
     * "errors": {...}
     * }
     */
    public function removeEmployeesFromGroup(Group $group, RemoveEmployeesFromGroupRequest $request)
    {
        try {
            $employeeUuids = $request->validated()['employee_uuids'];
            $this->group_service->removeEmployeeFromGroup($group->id, $employeeUuids);
            return successResponse('Employés supprimés du groupe avec succès', new GroupResource($group));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression des employés du groupe: ' . $e->getMessage());
            if ($e->getMessage() === 'L\'employé n\'est pas dans ce groupe.') {
                return response()->json(['success' => false, 'message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
            }
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
