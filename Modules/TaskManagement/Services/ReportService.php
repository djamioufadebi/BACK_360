<?php

namespace Modules\TaskManagement\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation; // <-- Garder cet import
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

        // NOUVEAU: Calcul du score et de l'appréciation
        $executionScore = $this->calculateOverallExecutionScore($plannings);
        $appreciation = $this->getAppreciationFromScore($executionScore);

        // 2. Préparation des données pour la vue PDF
        $data = [
            'title' => 'Rapport de Plannings et Tâches - INOV\'2B',
            'date' => Carbon::now()->format('d/m/Y H:i'),
            'filters' => $filters,
            'plannings' => $plannings,
            'executionScore' => $executionScore, // Ajouté aux données
            'appreciation' => $appreciation,     // Ajouté aux données
        ];

        $pdf = Pdf::loadView('taskmanagement::reports.plannings_report', $data);
        //$pdf->setPaper('a4', 'landscape');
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

        $query->with(['creator', 'editor', 'department', 'owner', 'sections', 'sections.tasks', 'sections.tasks.assignees', 'sections.tasks.creator', 'sections.tasks.editor', 'sections.tasks.taskTags', 'sections.tasks.comments', 'sections.tasks.comments.creator', 'sections.tasks.subtasks', 'sections.tasks.blockingTasks', 'sections.tasks.blockedTasks']);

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

            $sectionQuery->whereHas('tasks', function (Builder $taskQuery) use ($filters) {
                $this->applyTaskFilters($taskQuery, $filters);
            });

            $sectionQuery->with(['tasks' => function ($taskQuery) use ($filters) {
                $this->applyTaskFilters($taskQuery, $filters);

                $taskQuery->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_direction'] ?? 'asc');

                $taskQuery->with([
                    'assignees',
                    'creator',
                    'editor',
                    'taskTags',
                ]);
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
        // Ici, $sectionQuery est un Builder
        $query->whereHas('sections', function (Builder $sectionQuery) use ($filters) {
            if (isset($filters['section_id'])) {
                $sectionQuery->where('id', $filters['section_id']);
            }
            // Ici, $taskQuery est un Builder
            $sectionQuery->whereHas('tasks', function (Builder $taskQuery) use ($filters) {
                $this->applyTaskFilters($taskQuery, $filters);
            });
        });

        // 5. Retourner les plannings résultants
        return $query->get();
    }

    private function applyTaskFilters(Builder|Relation $taskQuery, array $filters): void // <-- MODIFICATION CRUCIALE ICI (Union Type)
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

    /**
     * Calcule le score global d'exécution des tâches sur tous les plannings filtrés.
     *
     * C'est ici que vous définirez votre logique de calcul du score.
     * Par exemple : (tâches complétées / total tâches) * 100
     * ou une pondération par priorité, respect des délais, etc.
     *
     * @param Collection $plannings La collection des TaskPlanning filtrés.
     * @return int Le score d'exécution en pourcentage (0-100).
     */
    // private function calculateOverallExecutionScore(Collection $plannings): int
    // {
    //     $totalTasks = 0;
    //     $completedTasks = 0;
    //     $delayedTasks = 0; // Si vous voulez pénaliser les tâches en retard

    //     foreach ($plannings as $planning) {
    //         foreach ($planning->sections as $section) {
    //             foreach ($section->tasks as $task) {
    //                 $totalTasks++;
    //                 if ($task->status === 'completed') {
    //                     $completedTasks++;
    //                 }
    //                 // Vous pouvez ajouter d'autres logiques, par exemple pour les tâches en retard
    //                 if ($task->status !== 'completed' && $task->due_on && $task->due_on->isPast()) {
    //                     $delayedTasks++;
    //                 }
    //             }
    //         }
    //     }

    //     if ($totalTasks === 0) {
    //         return 100; // Pas de tâches, score parfait
    //     }

    //     // Exemple de calcul simple : pourcentage de tâches complétées
    //     // Vous pouvez complexifier cela avec des pénalités pour les retards, la priorité, etc.
    //     $score = ($completedTasks / $totalTasks) * 100;

    //     return (int) round($score);
    // }
    private function calculateOverallExecutionScore(Collection $plannings): int
    {
        $hasAnyWeight   = false;

        $totalWeight    = 0.0; // somme des poids de toutes les tâches (si poids utilisés)
        $doneWeight     = 0.0; // somme des poids des tâches complétées (si poids utilisés)

        $totalTasks     = 0;   // total des tâches (fallback non pondéré)
        $doneTasks      = 0;   // nb tâches complétées (fallback non pondéré)

        foreach ($plannings as $planning) {
            foreach ($planning->sections as $section) {
                foreach ($section->tasks as $task) {
                    $totalTasks++;

                    // Détection completion (source de vérité = is_completed ; fallback = status === 'completed')
                    $isCompleted = (bool)($task->is_completed ?? false);
                    if (!$isCompleted && isset($task->status)) {
                        $isCompleted = $task->status === 'completed';
                    }
                    if ($isCompleted) {
                        $doneTasks++;
                    }

                    // Gestion pondération
                    $w = is_numeric($task->weight) ? (float)$task->weight : 0.0;
                    if ($w > 0) {
                        $hasAnyWeight = true;
                        $totalWeight += $w;
                        if ($isCompleted) {
                            $doneWeight += $w;
                        }
                    }
                }
            }
        }

        // Aucun planning / aucune tâche
        if ($totalTasks === 0) {
            // Conserve ton choix historique : pas de tâches => 100%
            return 100;
        }

        // Si au moins un weight > 0 existe quelque part, on utilise la moyenne pondérée
        if ($hasAnyWeight && $totalWeight > 0.0) {
            $score = ($doneWeight / $totalWeight) * 100;
            return (int) round(min(100, $score));
        }

        // Sinon on retombe sur le ratio simple
        $score = ($doneTasks / $totalTasks) * 100;

        dd($score);
        return (int) round($score);
    }

    /**
     * Détermine l'appréciation textuelle basée sur le score d'exécution.
     *
     * @param int $score Le score d'exécution.
     * @return string L'appréciation correspondante.
     */
    private function getAppreciationFromScore(int $score): string
    {
        if ($score >= 90) {
            return 'Excellent ! Objectifs largement atteints.';
        } elseif ($score >= 70) {
            return 'Très bon. La plupart des objectifs ont été réalisés.';
        } elseif ($score >= 50) {
            return 'Satisfaisant. Des améliorations sont possibles.';
        } elseif ($score >= 25) {
            return 'Faible. Nécessite une attention particulière.';
        } else {
            return 'Critique. Une révision urgente est requise.';
        }
    }
}
