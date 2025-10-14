<?php

namespace Modules\TaskManagement\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Modules\TaskManagement\Entities\TaskPlanning;
use Modules\TaskManagement\Repositories\Eloquent\TaskRepository;
use Modules\AccessManagement\Repositories\Eloquent\UserRepository;
use Modules\TaskManagement\Repositories\Eloquent\TaskPlanningRepository;

class ReportService
{
    public function __construct(
        private TaskPlanningRepository $taskPlanningRepository,
        private TaskRepository $taskRepository,
        private UserRepository $userRepository 
    ) {}

    /**
     * Génère le rapport PDF des plannings et tâches.
     *
     * @param array $filters Les critères de filtrage et d'options de rapport.
     * @return \Barryvdh\DomPDF\PDF
     */
    public function generatePlanningReport(array $filters)
    {
        // 1. Récupération des données selon les filtres
        $plannings = $this->getFilteredPlannings($filters);

        // 2. Préparation des données pour la vue PDF
        $data = [
            'title' => 'Rapport de Plannings et Tâches - INOV\'2B',
            'date' => Carbon::now()->format('d/m/Y H:i'),
            'filters' => $filters, // Utile pour afficher les filtres appliqués dans le rapport
            'plannings' => $plannings, // Collection de TaskPlanning avec leurs relations pré-chargées et filtrées
        ];

        $pdf = Pdf::loadView('taskmanagement::reports.planning_report', $data);
        $pdf->setPaper('a4', 'landscape');
        $pdf->setOptions(['defaultFont' => 'sans-serif']);

        return $pdf;
    }

    /**
     * Récupère les plannings et leurs relations en appliquant TOUS les filtres au niveau de la DB.
     *
     * Cette méthode construit une requête Eloquent complexe pour filtrer les plannings,
     * leurs sections et les tâches qu'elles contiennent, en utilisant des contraintes
     * d'Eager Loading (`with` et `whereHas`) pour optimiser les performances.
     *
     * @param array $filters Les critères de filtrage.
     * @return \Illuminate\Database\Eloquent\Collection La collection de TaskPlanning filtrés.
     */
    private function getFilteredPlannings(array $filters): Collection
    {
        $query = TaskPlanning::query();

        $query->with(['creator', 'editor', 'department']);

        if (isset($filters['planning_id'])) {
            $query->where('id', $filters['planning_id']);
        }
        if (isset($filters['start_date'])) {
            $query->whereDate('start_date', '>=', $filters['start_date']);
        }
        if (isset($filters['end_date'])) {
            $query->whereDate('end_date', '<=', $filters['end_date']);
        }

        // 3. Pré-filtrer les sections et leurs tâches via des contraintes d'Eager Loading
        $query->with(['sections' => function ($sectionQuery) use ($filters) {
            // S'assurer que les sections chargées contiennent des tâches qui correspondent aux critères
            $sectionQuery->whereHas('tasks', function (Builder $taskQuery) use ($filters) {
                $this->applyTaskFilters($taskQuery, $filters);
            });

            // Charger les tâches de ces sections, en appliquant à nouveau les filtres
            // C'est important pour que la collection `tasks` de chaque `section` soit déjà filtrée.
            $sectionQuery->with(['tasks' => function (Builder $taskQuery) use ($filters) {
                $this->applyTaskFilters($taskQuery, $filters); // Appliquer les filtres de tâches

                // Appliquer le tri au niveau des tâches
                $taskQuery->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_direction'] ?? 'asc');

                // Charger les relations spécifiques aux tâches
                $taskQuery->with([
                    'assignees.employee', 
                    'creator',
                    'editor',
                    'taskTags',
                ]);

                // Relations conditionnelles basées sur les filtres d'inclusion
                if ($filters['include_comments'] ?? false) {
                    // Charger les commentaires et leur créateur
                    $taskQuery->with('comments.creator'); 
                }
                if ($filters['include_subtasks'] ?? true) {
                    // Charger les sous-tâches
                    $taskQuery->with('subtasks'); 
                }
                if ($filters['include_blocking_dependencies'] ?? false) {
                    // Charger les dépendances
                    $taskQuery->with(['blockingTasks', 'blockedTasks']); 
                }
            }]);

            // Filtrer les sections par ID si spécifié
            if (isset($filters['section_id'])) {
                $sectionQuery->where('id', $filters['section_id']);
            }
        }]);

        // 4. S'assurer que le planning lui-même a au moins une section qui contient des tâches filtrées
        $query->whereHas('sections', function (Builder $sectionQuery) use ($filters) {
            if (isset($filters['section_id'])) {
                $sectionQuery->where('id', $filters['section_id']);
            }
            $sectionQuery->whereHas('tasks', function (Builder $taskQuery) use ($filters) {
                $this->applyTaskFilters($taskQuery, $filters);
            });
        });

        // 5. Retourner les plannings résultants
        return $query->get();
    }

    /**
     * Méthode privée pour appliquer les filtres communs sur les tâches de manière centralisée.
     *
     * @param \Illuminate\Database\Eloquent\Builder $taskQuery Le builder de requête pour les tâches.
     * @param array $filters Les critères de filtrage.
     * @return void
     */
    private function applyTaskFilters(Builder $taskQuery, array $filters): void
    {
        if (isset($filters['status']) && is_array($filters['status']) && !empty($filters['status'])) {
            $taskQuery->whereIn('status', $filters['status']);
        }
        if (isset($filters['priority']) && is_array($filters['priority']) && !empty($filters['priority'])) {
            $taskQuery->whereIn('priority', $filters['priority']);
        }
        if (isset($filters['creator_id'])) {
            $taskQuery->where('created_by', $filters['creator_id']);
        }
        if (isset($filters['assignee_ids']) && is_array($filters['assignee_ids']) && !empty($filters['assignee_ids'])) {
            $taskQuery->whereHas('assignees', function (Builder $q) use ($filters) {
                $q->whereIn('users.id', $filters['assignee_ids']);
            });
        }
        if (isset($filters['tag_ids']) && is_array($filters['tag_ids']) && !empty($filters['tag_ids'])) {
            $taskQuery->whereHas('taskTags', function (Builder $q) use ($filters) {
                $q->whereIn('task_tags.id', $filters['tag_ids']);
            });
        }
        // Ajout des filtres de date directement sur les tâches si les filtres sont destinés aux tâches
        if (isset($filters['start_date']) && !isset($filters['planning_id'])) { // Si pas de planning spécifique, on filtre la date d'échéance des tâches
            $taskQuery->whereDate('due_on', '>=', $filters['start_date']);
        }
        if (isset($filters['end_date']) && !isset($filters['planning_id'])) {
            $taskQuery->whereDate('due_on', '<=', $filters['end_date']);
        }
    }
}