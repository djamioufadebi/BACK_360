<?php

namespace Modules\TaskManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\TaskManagement\Entities\Task;
use Carbon\Carbon;

class InsertAllRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $planningData = $this->input('planning', []);

        if (isset($planningData['department_uuid'])) {
            $department = Department::where('uuid', $planningData['department_uuid'])->first();
            $planningData['department_id'] = $department ? $department->id : null;
            unset($planningData['department_uuid']);
        }

        if (isset($planningData['owner_uuid'])) {
            $owner = Employee::where('uuid', $planningData['owner_uuid'])->first();
            $planningData['owner_id'] = $owner ? $owner->id : null;
            unset($planningData['owner_uuid']); // Supprimer l'UUID
        }
        // Fusionner les données du planning mises à jour dans la requête
        $this->merge(['planning' => $planningData]);


        // 2. Traitement pour chaque tâche dans chaque section
        // Les sections sont attendues sous la clé 'sections' de la requête, et c'est un tableau.
        $sections = $this->input('sections', []);

        foreach ($sections as $sectionIndex => $sectionData) {
            // Vérifier si la section contient des tâches
            if (isset($sectionData['tasks']) && is_array($sectionData['tasks'])) {
                foreach ($sectionData['tasks'] as $taskIndex => $taskData) {

                    // 2.1. Conversion parent_uuid en parent_id (pour les tâches parentes)
                    if (isset($taskData['parent_uuid'])) {
                        $parentTask = Task::where('uuid', $taskData['parent_uuid'])->first();
                        $sections[$sectionIndex]['tasks'][$taskIndex]['parent_id'] = $parentTask ? $parentTask->id : null;
                        unset($sections[$sectionIndex]['tasks'][$taskIndex]['parent_uuid']);
                    }

                    // 2.2. Conversion assignee_uuids en assignee_ids
                    if (isset($taskData['assignee_uuids']) && is_array($taskData['assignee_uuids'])) {
                        $employees = Employee::whereIn('uuid', $taskData['assignee_uuids'])->get();

                        $assigneeUserIds = [];
                        foreach ($employees as $employee) {
                            if ($employee->user) {
                                $assigneeUserIds[] = $employee->user->id;
                            }
                        }
                        $sections[$sectionIndex]['tasks'][$taskIndex]['assignee_ids'] = $assigneeUserIds;
                        unset($sections[$sectionIndex]['tasks'][$taskIndex]['assignee_uuids']);
                    }
                }
            }
        }
        // Fusionner les sections mises à jour dans la requête
        $this->merge(['sections' => $sections]);
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $sections = $this->input('sections', []);
            $totalWeight = 0.0;
            $epsilon = 1e-6;

            // Parcourir toutes les tâches de toutes les sections
            foreach ($sections as $sectionIndex => $section) {
                $tasks = $section['tasks'] ?? [];

                foreach ($tasks as $taskIndex => $task) {
                    $weight = $task['weight'] ?? 0;

                    // Nettoyage robuste des valeurs (ex: " 15,5 % " → 15.5)
                    if (is_string($weight)) {
                        $weight = trim($weight);
                        $weight = str_replace(['%', ' '], '', $weight);
                        $weight = str_replace(',', '.', $weight);
                    }

                    $weightValue = is_numeric($weight) ? (float) $weight : 0.0;
                    $totalWeight += $weightValue;

                    // Optionnel : valider chaque poids individuel
                    if ($weightValue < 0) {
                        $taskName = $task['name'] ?? "Tâche #{$taskIndex}";
                        $sectionName = $section['name'] ?? "Section #" . ($sectionIndex + 1);
                        $validator->errors()->add(
                            "sections.{$sectionIndex}.tasks.{$taskIndex}.weight",
                            "Le poids de la tâche « {$taskName} » dans « {$sectionName} » ne peut pas être négatif."
                        );
                    }
                }
            }

            // Validation globale du planning
            if ($totalWeight > 100 + $epsilon) {
                $planningName = $this->input('planning.name', 'Planning sans nom');
                $validator->errors()->add(
                    'planning.weight_total',
                    "La somme totale des poids des tâches du planning « {$planningName} » est de {$totalWeight}%. Elle ne doit pas dépasser 100%."
                );
            }
        });
    }

    public function rules(): array
    {
        return [
            'planning.name' => 'required|string|unique:task_plannings,name',
            'planning.description' => 'nullable|string',
            'planning.start_date' => 'nullable|date',
            'planning.due_date' => 'nullable|date|after_or_equal:planning.start_date',
            'planning.status' => 'nullable|string',
            'planning.color' => 'nullable|string',
            'planning.is_private' => 'nullable|boolean',
            'planning.is_active' => 'nullable|boolean',
            'planning.is_completed' => 'nullable|boolean',
            'planning.completed_at' => 'nullable|date|after_or_equal:planning.start_date',
            'planning.department_id' => 'nullable|exists:departments,id',
            'planning.owner_id' => 'nullable|exists:employees,id',

            'sections' => 'required|array|min:1',
            'sections.*.name' => 'required|string',
            'sections.*.description' => 'nullable|string',
            'sections.*.order' => 'nullable|integer|min:0',
            'sections.*.is_completion_section' => 'nullable|boolean',
            'sections.*.status' => 'nullable|string',
            'sections.*.is_active' => 'nullable|boolean',

            // Règles pour les tâches au sein de chaque section
            'sections.*.tasks' => 'nullable|array',
            'sections.*.tasks.*.name' => 'required|string',
            'sections.*.tasks.*.description' => 'nullable|string',
            //verifier que la date due est superieur ou egale a la date de debut du planning et inferieur ou egale a la date de fin du planning
            // 'sections.*.tasks.*.due_on' => 'nullable|date|after_or_equal:planning.start_date|before_or_equal:planning.due_date',
             // Validation personnalisée de la période: message avec le nom de la tâche/section
            'sections.*.tasks.*.due_on' => [
                'nullable',
                'date',
                function (string $attribute, $value, \Closure $fail) {
                    if (!$value) return;

                    try {
                        $due = Carbon::parse($value);
                    } catch (\Throwable $e) {
                        return; // la règle 'date' s'en chargera
                    }

                    $start = $this->input('planning.start_date') ? Carbon::parse($this->input('planning.start_date')) : null;
                    $end   = $this->input('planning.due_date')   ? Carbon::parse($this->input('planning.due_date'))   : null;

                    [$taskName, $sectionName] = $this->extractNamesFromAttribute($attribute);

                    if ($start && $due->lt($start)) {
                        $fail("La date d’échéance de la tâche « {$taskName} » (section « {$sectionName} ») ne peut pas être antérieure à la date de début du planning.");
                    }

                    if ($end && $due->gt($end)) {
                        // Cas "dépassé" (postérieure à la fin)
                        $fail("La date d’échéance de la tâche « {$taskName} » (section « {$sectionName} ») ne peut pas être postérieure à la date de fin du planning.");
                    }
                },
            ],
            'sections.*.tasks.*.parent_id' => 'nullable|exists:tasks,id',
            'sections.*.tasks.*.is_completed' => 'nullable|boolean',
            'sections.*.tasks.*.completed_at' => 'nullable|date',
            'sections.*.tasks.*.priority' => 'nullable|in:low,medium,high,urgent',
            'sections.*.tasks.*.order' => 'nullable|integer',
            'sections.*.tasks.*.order' => 'nullable|integer',
            'sections.*.tasks.*.weight' => 'nullable',

            // Règles pour les assignés de la tâche
            'sections.*.tasks.*.assignee_ids' => 'nullable|array',
            'sections.*.tasks.*.assignee_ids.*' => 'exists:users,id',
        ];
    }

    /**
     * Définit les messages d'erreur personnalisés pour les règles de validation.
     */
    public function messages(): array
    {
        return [
            'planning.name.required' => 'Le nom du planning est obligatoire.',
            'planning.name.unique' => 'Un planning avec ce nom existe déjà.',
            'planning.start_date.date' => 'La date de début du planning doit être une date valide.',
            'planning.due_date.date' => 'La date de fin du planning doit être une date valide.',
            'planning.due_date.after_or_equal' => 'La date de fin du planning ne peut pas être antérieure à la date de début.',
            'planning.completed_at.date' => 'La date de complétion du planning doit être une date valide.',
            'planning.completed_at.after_or_equal' => 'La date de complétion du planning ne peut pas être antérieure à la date de début.',
            'planning.department_id.exists' => 'Le département spécifié pour le planning n\'existe pas.',
            'planning.owner_id.exists' => 'L\'employé propriétaire du planning n\'existe pas.',
            'planning.is_private.boolean' => 'Le statut privé du planning doit être un booléen.',
            'planning.is_active.boolean' => 'Le statut actif du planning doit être un booléen.',
            'planning.is_completed.boolean' => 'Le statut terminé du planning doit être un booléen.',

            'sections.required' => 'Au moins une section est requise pour le planning.',
            'sections.array' => 'Les sections doivent être fournies sous forme de tableau.',
            'sections.min' => 'Le planning doit contenir au moins :min section(s).',
            'sections.*.name.required' => 'Le nom de chaque section est obligatoire.',
            'sections.*.order.integer' => 'L\'ordre de la section doit être un entier.',
            'sections.*.order.min' => 'L\'ordre de la section ne peut pas être négatif.',
            'sections.*.is_completion_section.boolean' => 'Le champ "est section de complétion" doit être un booléen.',
            'sections.*.is_active.boolean' => 'Le statut actif de la section doit être un booléen.',

            'sections.*.tasks.array' => 'Les tâches de la section doivent être un tableau.',
            'sections.*.tasks.*.name.required' => 'Le nom de chaque tâche est obligatoire.',
            'sections.*.tasks.*.due_on.date' => 'La date d\'échéance de la tâche doit être une date valide.',
            'sections.*.tasks.*.due_on.after_or_equal' => 'La date d\'échéance de la tâche ne peut pas être antérieure à la date actuelle.',
            'sections.*.tasks.*.due_on.before_or_equal' => 'La date d\'échéance de la tâche ne peut pas être postérieure à la date de fin du planning.',
            'sections.*.tasks.*.parent_id.exists' => 'La tâche parente spécifiée n\'existe pas.',
            'sections.*.tasks.*.is_completed.boolean' => 'Le statut de complétion de la tâche doit être un booléen.',
            'sections.*.tasks.*.completed_at.date' => 'La date de complétion de la tâche doit être une date valide.',
            'sections.*.tasks.*.priority.in' => 'La priorité de la tâche doit être "low", "medium", "high" ou "urgent".',
            'sections.*.tasks.*.order.integer' => 'L\'ordre de la tâche doit être un entier.',

            'sections.*.tasks.*.assignee_ids.array' => 'Les assignés de la tâche doivent être fournis sous forme de tableau.',
            'sections.*.tasks.*.assignee_ids.*.exists' => 'Un ou plusieurs IDs d\'utilisateur assignés n\'existent pas.',

            'sections.*.tasks.*.due_on.after_or_equal' => 'La date d\'échéance de la tâche ne peut pas être antérieure à la date de début du planning.',
            'sections.*.tasks.*.due_on.before_or_equal' => 'La date d\'échéance de la tâche ne peut pas être postérieure à la date de fin du planning.',

        ];
    }

    private function extractNamesFromAttribute(string $attribute): array
    {
        $sections = $this->input('sections', []);
        $sectionName = 'Section';
        $taskName = 'Tâche';

        if (preg_match('/sections\.(\d+)\.tasks\.(\d+)\.due_on$/', $attribute, $m)) {
            $si = (int) $m[1];
            $ti = (int) $m[2];

            if (isset($sections[$si])) {
                $sectionName = $sections[$si]['name'] ?? "Section #" . ($si + 1);
                if (isset($sections[$si]['tasks'][$ti])) {
                    $taskName = $sections[$si]['tasks'][$ti]['name'] ?? "Tâche #" . ($ti + 1);
                }
            }
        }

        return [$taskName, $sectionName];
    }
}
