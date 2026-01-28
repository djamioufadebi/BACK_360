<?php

namespace Modules\TaskManagement\Http\Requests;

use Closure;
use Carbon\Carbon;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class InsertAllRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à faire cette requête.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prépare les données pour la validation en convertissant les UUID en ID.
     */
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
            unset($planningData['owner_uuid']);
        }

        $this->merge(['planning' => $planningData]);

        $sections = $this->input('sections', []);

        foreach ($sections as $sectionIndex => $sectionData) {
            if (isset($sectionData['tasks']) && is_array($sectionData['tasks'])) {
                foreach ($sectionData['tasks'] as $taskIndex => $taskData) {
                    if (isset($taskData['parent_uuid'])) {
                        $parentTask = Task::where('uuid', $taskData['parent_uuid'])->first();
                        $sections[$sectionIndex]['tasks'][$taskIndex]['parent_id'] = $parentTask ? $parentTask->id : null;
                        unset($sections[$sectionIndex]['tasks'][$taskIndex]['parent_uuid']);
                    }

                    if (isset($taskData['assignee_uuids']) && is_array($taskData['assignee_uuids'])) {
                        $assigneeUserIds = Employee::whereIn('uuid', $taskData['assignee_uuids'])->pluck('id')->toArray();
                        $sections[$sectionIndex]['tasks'][$taskIndex]['assignee_ids'] = $assigneeUserIds;
                        unset($sections[$sectionIndex]['tasks'][$taskIndex]['assignee_uuids']);
                    }
                }
            }
        }

        $this->merge(['sections' => $sections]);
    }

    /**
     * Validation supplémentaire après les règles standards (poids total ≤ 100%).
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $sections = $this->input('sections', []);
            $totalWeight = 0.0;

            foreach ($sections as $sectionIndex => $section) {
                $tasks = $section['tasks'] ?? [];

                foreach ($tasks as $taskIndex => $task) {
                    $weight = $task['weight'] ?? 0;

                    if (is_string($weight)) {
                        $weight = trim($weight);
                        $weight = str_replace(['%', ' '], '', $weight);
                        $weight = str_replace(',', '.', $weight);
                    }

                    $weightValue = is_numeric($weight) ? (float) $weight : 0.0;
                    $totalWeight += $weightValue;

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

            $totalWeight = round($totalWeight, 2);

            if ($totalWeight > 100) {
                $planningName = $this->input('planning.name', 'Planning sans nom');
                $validator->errors()->add(
                    'planning.weight_total',
                    "La somme totale des poids des tâches du planning « {$planningName} » est de {$totalWeight}%. Elle ne doit pas dépasser 100%."
                );
            }
        });
    }

    /**
     * Règles de validation.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'planning.name' => 'required|string|unique:task_plannings,name',
            'planning.description' => 'nullable|string',
            'planning.start_date' => 'nullable|date|after_or_equal:today',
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

            'sections.*.tasks' => 'nullable|array',
            'sections.*.tasks.*.name' => 'required|string',
            'sections.*.tasks.*.description' => 'nullable|string',

            // Validation complète pour start_on
            'sections.*.tasks.*.start_on' => [
                'nullable',
                'date',
                'after_or_equal:planning.start_date',
                function (string $attribute, $value, Closure $fail) {
                    if (!$value) {
                        return;
                    }

                    try {
                        $start = Carbon::parse($value);
                    } catch (\Throwable $e) {
                        return;
                    }

                    // start_on ≤ due_on (même tâche)
                    $dueOnAttribute = str_replace('start_on', 'due_on', $attribute);
                    $dueOn = $this->input($dueOnAttribute);

                    if ($dueOn) {
                        try {
                            $due = Carbon::parse($dueOn);
                            if ($start->gt($due)) {
                                [$taskName, $sectionName] = $this->extractNamesFromAttribute($attribute);
                                $fail("La date de début de la tâche « {$taskName} » (section « {$sectionName} ») ne peut pas être postérieure à sa date d’échéance.");
                            }
                        } catch (\Throwable $e) {
                            // due_on invalide → géré par sa propre règle
                        }
                    }

                    // start_on ≤ planning.due_date
                    $planningEnd = $this->input('planning.due_date');
                    if ($planningEnd) {
                        try {
                            $planningDue = Carbon::parse($planningEnd);
                            if ($start->gt($planningDue)) {
                                [$taskName, $sectionName] = $this->extractNamesFromAttribute($attribute);
                                $fail("La date de début de la tâche « {$taskName} » (section « {$sectionName} ») ne peut pas être postérieure à la date de fin du planning.");
                            }
                        } catch (\Throwable $e) {
                            // planning.due_date invalide → déjà géré
                        }
                    }
                },
            ],

            // Validation pour due_on (inchangée mais conservée pour cohérence)
            'sections.*.tasks.*.due_on' => [
                'nullable',
                'date',
                function (string $attribute, $value, Closure $fail) {
                    if (!$value) {
                        return;
                    }

                    try {
                        $due = Carbon::parse($value);
                    } catch (\Throwable $e) {
                        return;
                    }

                    $planningStart = $this->input('planning.start_date') ? Carbon::parse($this->input('planning.start_date')) : null;
                    $planningEnd   = $this->input('planning.due_date')   ? Carbon::parse($this->input('planning.due_date'))   : null;

                    [$taskName, $sectionName] = $this->extractNamesFromAttribute($attribute);

                    if ($planningStart && $due->lt($planningStart)) {
                        $fail("La date d’échéance de la tâche « {$taskName} » (section « {$sectionName} ») ne peut pas être antérieure à la date de début du planning.");
                    }

                    if ($planningEnd && $due->gt($planningEnd)) {
                        $fail("La date d’échéance de la tâche « {$taskName} » (section « {$sectionName} ») ne peut pas être postérieure à la date de fin du planning.");
                    }
                },
            ],

            'sections.*.tasks.*.parent_id' => 'nullable|exists:tasks,id',
            'sections.*.tasks.*.is_completed' => 'nullable|boolean',
            'sections.*.tasks.*.completed_at' => 'nullable',
            'sections.*.tasks.*.priority' => 'nullable|in:low,medium,high,urgent',
            'sections.*.tasks.*.order' => 'nullable|integer',
            'sections.*.tasks.*.weight' => 'required',

            'sections.*.tasks.*.assignee_ids' => 'required|array',
            'sections.*.tasks.*.assignee_ids.*' => 'exists:employees,id',
        ];
    }

    /**
     * Messages d'erreur personnalisés.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'planning.name.required' => 'Le nom du planning est obligatoire.',
            'planning.name.unique' => 'Un planning avec ce nom existe déjà.',
            'planning.start_date.date' => 'La date de début du planning doit être une date valide.',
            'planning.start_date.after_or_equal' => 'La date de début du planning ne peut pas être antérieure à aujourd\'hui.',
            'planning.due_date.date' => 'La date de fin du planning doit être une date valide.',
            'planning.due_date.after_or_equal' => 'La date de fin du planning ne peut pas être antérieure à la date de début.',
            'planning.completed_at.date' => 'La date de complétion du planning doit être une date valide.',
            'planning.completed_at.after_or_equal' => 'La date de complétion du planning ne peut pas être antérieure à la date de début.',
            'planning.department_id.exists' => 'Le département spécifié pour le planning n\'existe pas.',
            'planning.owner_id.exists' => 'L\'employé propriétaire du planning n\'existe pas.',
            'planning.is_private.boolean' => 'Le statut privé du planning doit être un booléen.',
            'planning.is_active.boolean' => 'Le statut actif du planning doit être un booléen.',
            'planning.is_completed.boolean' => 'Le statut terminé du planning doit être un booléen.',
            'planning.weight_total' => 'La somme totale des poids des tâches du planning est de :value%. Elle ne doit pas dépasser 100%.',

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
            'sections.*.tasks.*.start_on.date' => 'La date de début de la tâche doit être une date valide.',
            'sections.*.tasks.*.start_on.after_or_equal' => 'La date de début de la tâche ne peut pas être antérieure à la date de début du planning.',
            'sections.*.tasks.*.parent_id.exists' => 'La tâche parente spécifiée n\'existe pas.',
            'sections.*.tasks.*.is_completed.boolean' => 'Le statut de complétion de la tâche doit être un booléen.',
            'sections.*.tasks.*.completed_at.date' => 'La date de complétion de la tâche doit être une date valide.',
            'sections.*.tasks.*.priority.in' => 'La priorité de la tâche doit être "low", "medium", "high" ou "urgent".',
            'sections.*.tasks.*.order.integer' => 'L\'ordre de la tâche doit être un entier.',
            'sections.*.tasks.*.weight.required' => 'Le poids de la tâche est obligatoire.',
            'sections.*.tasks.*.assignee_ids.array' => 'Les assignés de la tâche doivent être fournis sous forme de tableau.',
            'sections.*.tasks.*.assignee_ids.*.exists' => 'Un ou plusieurs employés assignés n\'existent pas.',
            'sections.*.tasks.*.assignee_ids.*.required' => 'Au moins un employé doit être assigné à la tâche.',
        ];
    }

    /**
     * Extrait le nom de la tâche et de la section à partir de l'attribut pour les messages d'erreur.
     *
     * @param string $attribute
     * @return array
     */
    private function extractNamesFromAttribute(string $attribute): array
    {
        $sections = $this->input('sections', []);
        $sectionName = 'Section';
        $taskName = 'Tâche';

        if (preg_match('/sections\.(\d+)\.tasks\.(\d+)\.(start_on|due_on)$/', $attribute, $m)) {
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
