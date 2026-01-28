<?php

namespace Modules\TaskManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Contracts\Support\Renderable;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Services\TaskService;
use Modules\TaskManagement\Entities\TaskPlanning;
use Modules\TaskManagement\Transformers\TaskResource;
use Modules\TaskManagement\Transformers\TaskListResource;
use Modules\TaskManagement\Http\Requests\InsertAllRequest;
use Modules\TaskManagement\Http\Requests\StoreTaskRequest;
use Modules\TaskManagement\Http\Requests\UpdateAllRequest;
use Modules\TaskManagement\Http\Requests\UpdateTaskRequest;
use Modules\TaskManagement\Http\Requests\AssigneeTaskRequest;
use Modules\TaskManagement\Transformers\TaskPlanningResource;
use Modules\TaskManagement\Http\Requests\InsertMultipleTaskRequest;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $taskService
    ) {}


    /**
     * @group Administration - Tâches
     *
     * Obtenir tous les tâches
     *
     * Récupère la liste paginée des tâches avec une recherche optionnelle par titre et une personnalisation de la pagination.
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
    public function getAllTasks(Request $request)
    {
        $tasks = $this->taskService->getAllTasksForGeneralPlanning($request);
        return successResponse('Liste des tâches', TaskResource::collection($tasks));
    }



    /**
     * @group Administration - Tâches
     *
     * Obtenir tous les tâches
     *
     * Récupère la liste paginée des tâches avec une recherche optionnelle par titre et une personnalisation de la pagination.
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
    public function index(Request $request,Section $section)
    {
        $tasks = $this->taskService->getAllTask($request, $section);
        return successResponse('Liste des tâches', TaskListResource::collection($tasks));
    }

    /**
     * @group Administration - Tâches
     *
     * Créer une tâche
     *
     * Crée une tâche avec les données fournies dans la requête.
     *
     * @authenticated
     * @bodyParam name string required Le nom de la tâche. Example: Tâche test
     * @response 201 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function store(Section $section, StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask($section, $request->validated());
        return createdResponse('Tâche créée avec succès', new TaskResource($task));
    }

    /**
     * @group Administration - Tâches
     *
     * Obtenir une tâche
     *
     * Récupère une tâche par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function show(Section $section, Task $task)
    {
        $task = $this->taskService->getTaskById($section, $task->id);
        $task->loadMissing('assignees', 'creator', 'editor', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags');
        return successResponse('Tâche récupérée avec succès', new TaskResource($task));
    }

    /**
     * @group Administration - Tâches
     *
     * Mettre à jour une tâche
     *
     * Met à jour une tâche par son uuid avec les données fournies.
     *
     * @authenticated
     * @bodyParam name string required Le nom de la tâche. Example: Tâche test
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function update(Section $section,Task $task, UpdateTaskRequest $request)
    {
        $task = $this->taskService->updateTask($section, $task, $request->validated());
        return successResponse('Tâche mise à jour avec succès', new TaskResource($task));
    }

    /**
     * @group Administration - Tâches
     *
     * Supprimer une tâche
     *
     * Supprime une tâche par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function destroy(Section $section, Task $task)
    {
        $this->taskService->deleteTask($section, $task);
        return successResponse('Tâche supprimée avec succès');
    }


    /**
     * @group Administration - Tâches
     *
     * Marquer une tâche comme terminée
     *
     * Marque une tâche par son uuid comme terminée.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function complete(Section $section, Task $task)
    {
        $task = $this->taskService->completeTask($task, $section);
        return successResponse('Tâche marquée comme terminée avec succès', new TaskResource($task));
    }

    /**
     * @group Administration - Tâches
     *
     * Affecter une tâche à un utilisateur
     *
     * Affecte une tâche par son uuid à un utilisateur.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function assignees(Section $section, Task $task, AssigneeTaskRequest $request)
    {
        $this->taskService->assigneeTask($task, $request->validated(), $section);
        return successResponse('Tâche affectée avec succès');
    }

    /**
     * @group Administration - Tâches
     *
     * Archiver une tâche
     *
     * Archive une tâche par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function archive(Task $task)
    {
        $this->taskService->archiveTask($task);
        return successResponse('Tâche archivée avec succès', new TaskResource($task));
    }


    /**
     * @group Administration - Tâches
     *
     * Enregistrer Plannings, Sections et Tâches avec assignations
     *
     * Permet d'enregistrer de manière transactionnelle un planning, ses sections et leurs tâches associées,
     * y compris les assignations d'utilisateurs. Si une étape échoue, toutes les modifications sont annulées.
     *
     * @authenticated
     * @bodyParam planning object required Les détails du planning.
     * @bodyParam planning.name string required Le nom du planning.
     * @bodyParam sections array required Tableau de sections.
     * @bodyParam sections.*.name string required Le nom de la section.
     * @bodyParam sections.*.tasks array Tableau de tâches pour la section.
     * @bodyParam sections.*.tasks.*.name string required Le nom de la tâche.
     * @bodyParam sections.*.tasks.*.assignee_uuids array Tableau d'UUIDs d'employés assignés.
     *
     * @response 201 scenario=success {
     * "message": "Planning, sections et tâches insérés avec succès"
     * }
     * @response 422 scenario="Validation failed" {
     * "message": "The given data was invalid.",
     * "errors": {
     * "planning.name": ["Un planning avec ce nom existe déjà."]
     * }
     * }
     * @response 500 scenario="Internal Server Error" {
     * "message": "Une erreur est survenue lors de l'insertion."
     * }
     */
    public function insertAll(InsertMultipleTaskRequest $request)
    {
        $planning = $this->taskService->insertAll($request->validated());
        return createdResponse('Planning, sections et tâches insérés avec succès', new TaskPlanningResource($planning));
    }


    /**
     * @group Administration - Tâches
     *
     * Mettre à jour Plannings, Sections et Tâches avec assignations
     *
     * Permet de mettre à jour de manière transactionnelle un planning, ses sections et leurs tâches associées,
     * y compris les assignations d'utilisateurs. Si une étape échoue, toutes les modifications sont annulées.
     *
     * @authenticated
     * @bodyParam planning object required Les détails du planning.
     * @bodyParam planning.name string required Le nom du planning.
     * @bodyParam sections array required Tableau de sections.
     * @bodyParam sections.*.name string required Le nom de la section.
     * @bodyParam sections.*.tasks array Tableau de tâches pour la section.
     * @bodyParam sections.*.tasks.*.name string required Le nom de la tâche.
     * @bodyParam sections.*.tasks.*.assignee_uuids array Tableau d'UUIDs d'employés assignés.
     *
     * @response 201 scenario=success {
     * "message": "Planning, sections et tâches insérés avec succès"
     * }
     * @response 422 scenario="Validation failed" {
     * "message": "The given data was invalid.",
     * "errors": {
     * "planning.name": ["Un planning avec ce nom existe déjà."]
     * }
     * }
     * @response 500 scenario="Internal Server Error" {
     * "message": "Une erreur est survenue lors de l'insertion."
     * }
     */
    public function updateAll(UpdateAllRequest $request, TaskPlanning $planning)
    {
        $planning = $this->taskService->updateAll($request->validated(), $planning);
        return successResponse('Planning, sections et tâches mis à jour avec succès', new TaskPlanningResource($planning));
    }


    /**
     * @group Tâches - Utilisateur
     *
     * Obtenir les tâches assignées à l'utilisateur connecté
     *
     * Récupère la liste paginée des tâches où l'utilisateur authentifié est assigné.
     * Inclut toutes les relations nécessaires pour afficher une tâche complète.
     *
     * @authenticated
     * @response 200 scenario="success" {
     * "message": "Mes tâches récupérées avec succès",
     * "data": [
     * {
     * "id": 1,
     * "uuid": "...",
     * "name": "Tâche assignée",
     * "description": "...",
     * "section": { ... },
     * "assignees": [ { "id": 7, "name": "User 7", ... } ],
     * "parent": { ... },
     * "subtasks": [ ... ],
     * "comments": [ ... ],
     * // ... toutes les autres relations chargées
     * }
     * ]
     * }
     * @response 401 scenario="Unauthenticated" {
     * "message": "Unauthenticated."
     * }
     */
    public function myTasks(Request $request)
    {
        $tasks = $this->taskService->myTasks($request);
        return successResponse('Mes tâches récupérées avec succès', TaskResource::collection($tasks));
    }


   /**
    * @group Tâches - Utilisateur
    *
    * Obtenir les tâches assignées par plannings à l'utilisateur connecté
    *
    * Récupère la liste paginée des tâches où l'utilisateur authentifié est assigné.
    * Inclut toutes les relations nécessaires pour afficher une tâche complète.
    *
    * @authenticated
    * @response 200 scenario="success" {
    * "message": "Mes tâches récupérées avec succès",
    * "data": [
    * {
    * "id": 1,
    * "uuid": "...",
    * "name": "Tâche assignée",
    * "description": "...",
    * "section": { ... },
    * "assignees": [ { "id": 7, "name": "User 7", ... } ],
    * "parent": { ... },
    * "subtasks": [ ... ],
    * "comments": [ ... ],
    * // ... toutes les autres relations chargées
    * }
    * ]
    * }
    * @response 401 scenario="Unauthenticated" {
    * "message": "Unauthenticated."
    * }
    */
    public function myTasksAssignedByPlannings(Request $request)
    {
        $tasks = $this->taskService->myTasksAssignedByPlannings($request);
        return successResponse('Tâches assignées par plannings récupérées avec succès', TaskPlanningResource::collection($tasks));
    }

    /**
     * @group Tâches - Utilisateur
     *
     * Obtenir les plannings et tâches de mon département
     *
     * Récupère la liste paginée des plannings et tâches où l'utilisateur authentifié est assigné.
     * Inclut toutes les relations nécessaires pour afficher une tâche complète.
     *
     * @authenticated
     * @response 200 scenario="success" {
     * "message": "Mes plannings récupérés avec succès",
     * "data": [
     * {
     * "id": 1,
     * "uuid": "...",
     * "name": "Planning test",
     * "description": "...",
     * "sections": [ ... ],
     * "tasks": [ ... ],
     * // ... toutes les autres relations chargées
     * }
     * ]
     * }
     * @response 401 scenario="Unauthenticated" {
     * "message": "Unauthenticated."
     * }
     */
    public function myDepartmentPlannings(Request $request)
    {
        $plannings = $this->taskService->myDepartmentPlannings($request);
        return successResponse('Plannings récupérés avec succès', TaskPlanningResource::collection($plannings));
    }



     /**
     * @group Tâches
     * @queryParam department_id int ID du département pour filtrer les stats. Example: 1
     * @queryParam user_id int ID de l'utilisateur pour filtrer les stats. Example: 1
     * @queryParam planning_id int ID du planning pour filtrer les stats. Example: 1
     *
     * Récupère des statistiques et les dernières tâches.
     *
     * Retourne le nombre total de tâches, le décompte des tâches par statut,
     * et la liste des 5 dernières tâches créées (ou filtrées).
     *
     * @authenticated
     *
     * @response 200 {
     * "total_tasks": 250,
     * "tasks_by_status": {
     * "pending": 100,
     * "in_progress": 70,
     * "completed": 80,
     * "archived": 0
     * },
     * "latest_tasks": [
     * {
     * "id": 101,
     * "name": "Dernière tâche 1",
     * "status": "pending",
     * "created_at": "2023-11-20T10:00:00.000000Z"
     * },
     * {
     * "id": 100,
     * "name": "Dernière tâche 2",
     * "status": "completed",
     * "created_at": "2023-11-19T15:30:00.000000Z"
     * }
     * ]
     * }
     */
    public function getTasksStats(Request $request)
    {
        // On récupère les filtres passés dans l'URL
        $filters = $request->only([
            'department_id',
            'user_id', // Si vous voulez filtrer par le créateur ou l'assigné
            'planning_id'
        ]);

        // Délègue la logique de récupération au service
        $stats = $this->taskService->getTasksStats($filters);

        return response()->json($stats);
    }


     /**
    * @group Tâches - Utilisateur
    *
    * Obtenir les tâches  archivées
    *
    * @authenticated
    * @response 200 scenario="success" {
    * "message": "Les tâches archivées récupérées avec succès",
    * "data": [
    * {
    * "id": 1,
    * "uuid": "...",
    * "name": "Tâche archivées",
    * "description": "...",
    * "section": { ... },
    * "assignees": [ { "id": 7, "name": "User 7", ... } ],
    * "parent": { ... },
    * "subtasks": [ ... ],
    * "comments": [ ... ],
    * // ... toutes les autres relations chargées
    * }
    * ]
    * }
    * @response 401 scenario="Unauthenticated" {
    * "message": "Unauthenticated."
    * }
    */
    public function getArchivedTasks(Request $request){
         $tasks = $this->taskService->getArchivedTasks($request);
        return successResponse('Tâches récupérées avec succès', TaskResource::collection($tasks));
    }


}
