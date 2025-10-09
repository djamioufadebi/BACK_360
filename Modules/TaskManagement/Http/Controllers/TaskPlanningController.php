<?php

namespace Modules\TaskManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\TaskManagement\Entities\TaskPlanning;
use Modules\TaskManagement\Services\TaskPlanningService;
use Modules\TaskManagement\Transformers\TaskPlanningResource;
use Modules\TaskManagement\Transformers\TaskPlanningListResource;
use Modules\TaskManagement\Http\Requests\StoreTaskPlanningRequest;
use Modules\TaskManagement\Http\Requests\UpdateTaskPlanningRequest;

class TaskPlanningController extends Controller
{
    public function __construct(
        private TaskPlanningService $task_planning_service
    ) {}

    /**
     * @group Administration - Sections
     *
     * Obtenir toutes les sections
     *
     * Récupère la liste paginée des sections avec une recherche optionnelle par titre et une personnalisation de la pagination.
     * L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.
     *
     * @authenticated
     * @queryParam parent_uuid le uuid du dossier parent. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @queryParam department_uuid le uuid du département. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": [
     *         {"id": 1, "name": "Dossier test", ...},
     *         ...
     *     ]
     * }
     */
    public function index(Request $request)
    {
        $sections = $this->task_planning_service->getAllPanning($request);
        return successResponse('Liste des plannings et projets', TaskPlanningListResource::collection($sections));
    }

    /**
     * @group Administration - Sections
     *
     * Créer une section
     *
     * Crée une section avec les données fournies dans la requête.
     *
     * @authenticated
     * @bodyParam name string required Le nom de la section. Example: Section test
     * @bodyParam description string nullable La description de la section. Example: Description test
     * @bodyParam start_date string nullable La date de début de la section. Example: 2025-08-12
     * @bodyParam due_date string nullable La date de fin de la section. Example: 2025-08-12
     * @bodyParam status string nullable Le statut de la section. Example: En cours
     * @bodyParam color string nullable La couleur de la section. Example: #FF0000
     * @bodyParam is_private boolean nullable Indique si la section est privée. Example: true
     * @bodyParam is_active boolean nullable Indique si la section est active. Example: true
     * @bodyParam is_completed boolean nullable Indique si la section est terminée. Example: true
     * @bodyParam completed_at string nullable La date de fin de la section. Example: 2025-08-12
     * @bodyParam department_uuid string required Le uuid du département. Example: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam owner_uuid string required Le uuid du propriétaire. Example: 550e8400-e29b-41d4-a716-446655440000
     * @response 201 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Section test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function store(StoreTaskPlanningRequest $request)
    {
        $section = $this->task_planning_service->createPlanning($request->validated());
        return createdResponse('Planning créé avec succès', new TaskPlanningListResource($section));
    }

    /**
     * @group Administration - Sections
     *
     * Obtenir une section
     *
     * Récupère une section par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid de la section. Example: "550e8400-e29b-41d4-a716-446655440000"
     * 
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Section test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function show(TaskPlanning $task_planning)
    {
        $section = $this->task_planning_service->getPlanningById($task_planning->id);
        return successResponse('Section récupérée avec succès', new TaskPlanningResource($section));
    }
    /**
     * Mettre à jour un planning
     * @urlParam planning string required L'UUID du planning.
     *
     * Met à jour uu planning son uuid avec les données fournies.
     *
     * @authenticated
     * @bodyParam name string required Le nom de la section. Example: Planning test
     * @bodyParam description string nullable La description de la section. Example: Description test
     * @bodyParam start_date string nullable La date de début de la section. Example: 2025-08-12
     * @bodyParam due_date string nullable La date de fin de la section. Example: 2025-08-12
     * @bodyParam status string nullable Le statut de la section. Example: En cours
     * @bodyParam color string nullable La couleur de la section. Example: #FF0000
     * @bodyParam is_private boolean nullable Indique si la section est privée. Example: true
     * @bodyParam is_active boolean nullable Indique si la section est active. Example: true
     * @bodyParam is_completed boolean nullable Indique si la section est terminée. Example: true
     * @bodyParam completed_at string nullable La date de fin de la section. Example: 2025-08-12
     * @bodyParam department_uuid string required Le uuid du département. Example: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam owner_uuid string required Le uuid du propriétaire. Example: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Section test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function update(UpdateTaskPlanningRequest $request, TaskPlanning $task_planning)
    {
        $section = $this->task_planning_service->updatePlanning($task_planning, $request->validated());
        return successResponse('Planning mise à jour avec succès', new TaskPlanningListResource($section));
    }

     /**
     * Supprimer un planning
     * @urlParam planning string required L'UUID du planning.
     *
     * Supprime un planning par son uuid.
     *
     * @authenticated
     * @response 204 scenario=success
     */
    public function destroy(TaskPlanning $task_planning)
    {
        $this->task_planning_service->deletePlanning($task_planning);
        return successResponse('Section supprimée avec succès');
    }
}
