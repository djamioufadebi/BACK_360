<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Modules\ProductManagement\Entities\Category;
use Illuminate\Support\Str;


class CategoryProcessingStepService 
{
    public function getSteps(Category $category): Collection
    {
        return collect($category->processing_steps)->sortBy('order')->values();
    }

    public function getStepByUuid(Category $category, $step_uuid): object
    {
        $steps = collect($category->processing_steps);

        $step = $steps->firstWhere('uuid', $step_uuid);

        if (!$step) {
            throw new ModelNotFoundException("Étape de traitement non trouvée");
        }

        return (object) $step; 
    }

    public function addStep(Category $category, $step_data): Category
    {
        $steps = collect($category->processing_steps);

        // Générer un UUID unique pour la nouvelle étape
        $step_data['uuid'] = (string) Str::uuid();

        // Déterminer le prochain ordre si non fourni
        if (!isset($step_data['order'])) {
            $step_data['order'] = $steps->max('order') + 1;
        } else {
            // Si un ordre est spécifié, il faut ajuster les ordres existants
            $steps = $this->adjustOrdersForInsertion($steps, $step_data['order']);
        }

        $steps->push($step_data); 

        // Trier les étapes par ordre après l'ajout
        $sortedSteps = $steps->sortBy('order')->values()->all();

        $category->processing_steps = $sortedSteps;
        $category->save();

        return $category;
    }

    public function updateStep(Category $category, $step_uuid, $step_data): Category
    {
        $steps = collect($category->processing_steps);
        $found = false;
        $new_order_provided = isset($step_data['order']);
        $old_order = null;

        $updated_steps = $steps->map(function ($step) use ($step_uuid, $step_data, &$found, &$old_order) {
            if ($step['uuid'] === $step_uuid) {
                $found = true;
                $old_order = $step['order']; // Stocker l'ancien ordre avant la mise à jour
                return array_merge($step, $step_data);
            }
            return $step;
        })->values(); // Réinitialiser les clés numériques après map

        if (!$found) {
            throw new ModelNotFoundException("Étape de traitement non trouvée.");
        }

        if ($new_order_provided && $old_order !== null && $step_data['order'] !== $old_order) {
            // Si l'ordre a changé, réajuster les ordres des autres étapes
            $updated_steps = $this->resequenceStepsAfterOrderChange(
                $updated_steps,
                $step_uuid,
                $old_order,
                $step_data['order']
            );
        } else {
            // Si l'ordre n'a pas changé ou n'a pas été fourni, trier simplement
            $updated_steps = $updated_steps->sortBy('order')->values();
        }


        $category->processing_steps = $updated_steps->all();
        $category->save();

        return $category;
    }

    public function deleteStep(Category $category, string $step_uuid): Category
    {
        $steps = collect($category->processing_steps);

        $initial_count = $steps->count();
        $steps = $steps->filter(fn($step) => $step['uuid'] !== $step_uuid)->values(); // Filtrer et réindexer

        if ($steps->count() === $initial_count) {
            throw new ModelNotFoundException("Étape de traitement non trouvée.");
        }

        // Réajuster les ordres après suppression
        $steps = $this->reindexAndReorder($steps);

        $category->processing_steps = $steps->all();
        $category->save();

        return $category;
    }

    public function reorderSteps(Category $category, $ordered_step_uuids): Category
    {
        $existing_steps = collect($category->processing_steps)->keyBy('uuid');
        $new_ordered_steps = collect();
        $order = 1;

        foreach ($ordered_step_uuids as $step_uuid) {
            if (!$existing_steps->has($step_uuid)) {
                throw new \InvalidArgumentException("L'identifiant de l'étape est introuvable ou invalide pour la catégorie.");
            }
            $step = $existing_steps->get($step_uuid);
            $step['order'] = $order++;
            $new_ordered_steps->push($step);
        }

        // Vérifier si tous les Uuids originaux sont présents dans la nouvelle liste
        if ($new_ordered_steps->count() !== $existing_steps->count()) {
            throw new \InvalidArgumentException("La liste des Uuids fournis est incomplète ou contient des doublons pour la catégorie.");
        }

        $category->processing_steps = $new_ordered_steps->sortBy('order')->values()->all();
        $category->save();

        return $category;
    }

    protected function adjustOrdersForInsertion(Collection $steps, $new_step_order): Collection
    {
        return $steps->map(function ($step) use ($new_step_order) {
            if ($step['order'] >= $new_step_order) {
                $step['order']++;
            }
            return $step;
        });
    }

    protected function resequenceStepsAfterOrderChange(Collection $steps, $changedStep_id, $old_order, $new_order): Collection
    {
        // Déplace les étapes entre l'ancien et le nouvel ordre
        $reordered_steps = $steps->map(function ($step) use ($changedStep_id, $old_order, $new_order) {
            if ($step['uuid'] === $changedStep_id) {
                return $step; // Cette étape a déjà son nouvel ordre
            }

            if ($old_order < $new_order) { // L'étape monte dans l'ordre (son numéro d'ordre augmente)
                if ($step['order'] > $old_order && $step['order'] <= $new_order) {
                    $step['order']--; // Les étapes qui étaient après elle et avant sa nouvelle position reculent d'un rang
                }
            } elseif ($old_order > $new_order) { // L'étape descend dans l'ordre (son numéro d'ordre diminue)
                if ($step['order'] >= $new_order && $step['order'] < $old_order) {
                    $step['order']++; // Les étapes qui étaient avant elle et après sa nouvelle position avancent d'un rang
                }
            }
            return $step;
        });

        // Enfin, trie par ordre pour s'assurer que tout est cohérent
        return $reordered_steps->sortBy('order')->values();
    }

    protected function reindexAndReorder(Collection $steps): Collection
    {
        // Assure que les ordres sont contigus et commencent à 1
        $order = 1;
        return $steps->sortBy('order')->map(function ($step) use (&$order) {
            $step['order'] = $order++;
            return $step;
        })->values();
    }
}