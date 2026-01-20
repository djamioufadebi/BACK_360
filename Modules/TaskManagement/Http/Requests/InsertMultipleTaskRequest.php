<?php

namespace Modules\TaskManagement\Http\Requests;

use Illuminate\Support\Carbon;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class InsertMultipleTaskRequest extends FormRequest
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
            $planningData['department_id'] = $department?->id;
            unset($planningData['department_uuid']);
        }

        if (isset($planningData['owner_uuid'])) {
            $owner = Employee::where('uuid', $planningData['owner_uuid'])->first();
            $planningData['owner_id'] = $owner?->id;
            unset($planningData['owner_uuid']);
        }

        $this->merge(['planning' => $planningData]);

        $sections = $this->input('sections', []);

        foreach ($sections as $sectionIndex => $sectionData) {
            if (isset($sectionData['tasks']) && is_array($sectionData['tasks'])) {
                foreach ($sectionData['tasks'] as $taskIndex => $taskData) {
                    if (isset($taskData['parent_uuid'])) {
                        $parentTask = Task::where('uuid', $taskData['parent_uuid'])->first();
                        $sections[$sectionIndex]['tasks'][$taskIndex]['parent_id'] = $parentTask?->id;
                        unset($sections[$sectionIndex]['tasks'][$taskIndex]['parent_uuid']);
                    }

                    if (isset($taskData['assignee_uuids']) && is_array($taskData['assignee_uuids'])) {
                        $assigneeIds = Employee::whereIn('uuid', $taskData['assignee_uuids'])->pluck('id')->toArray();
                        $sections[$sectionIndex]['tasks'][$taskIndex]['assignee_ids'] = $assigneeIds;
                        unset($sections[$sectionIndex]['tasks'][$taskIndex]['assignee_uuids']);
                    }
                }
            }
        }

        $this->merge(['sections' => $sections]);
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $sections = $this->input('sections', []);
            $planningStart = $this->input('planning.start_date') ? Carbon::parse($this->input('planning.start_date')) : null;
            $planningEnd = $this->input('planning.due_date') ? Carbon::parse($this->input('planning.due_date')) : null;

            $totalWeight = 0.0;

            foreach ($sections as $sectionIndex => $section) {
                $tasks = $section['tasks'] ?? [];

                foreach ($tasks as $taskIndex => $task) {
                    $taskName = $task['name'] ?? "Tâche #" . ($taskIndex + 1);
                    $sectionName = $section['name'] ?? "Section #" . ($sectionIndex + 1);

                    // === Validation du poids ===
                    $weight = $task['weight'] ?? 0;
                    if (is_string($weight)) {
                        $weight = trim($weight);
                        $weight = str_replace(['%', ' ', ','], ['', '', '.'], $weight);
                    }
                    $weightValue = is_numeric($weight) ? (float) $weight : 0.0;
                    $totalWeight += $weightValue;

                    if ($weightValue < 0) {
                        $validator->errors()->add(
                            "sections.{$sectionIndex}.tasks.{$taskIndex}.weight",
                            "Le poids de la tâche « {$taskName} » dans « {$sectionName} » ne peut pas être négatif."
                        );
                    }

                    // === Validation des dates de tâche (start_on et due_on) ===
                    $taskStart = isset($task['start_on']) ? Carbon::parse($task['start_on']) : null;
                    $taskDue = isset($task['due_on']) ? Carbon::parse($task['due_on']) : null;

                    if ($taskStart && $planningStart && $taskStart->lt($planningStart)) {
                        $validator->errors()->add(
                            "sections.{$sectionIndex}.tasks.{$taskIndex}.start_on",
                            "La date de début de la tâche « {$taskName} » ne peut pas être antérieure à la date de début du planning."
                        );
                    }

                    if ($taskDue && $planningEnd && $taskDue->gt($planningEnd)) {
                        $validator->errors()->add(
                            "sections.{$sectionIndex}.tasks.{$taskIndex}.due_on",
                            "La date d’échéance de la tâche « {$taskName} » ne peut pas être postérieure à la date de fin du planning."
                        );
                    }

                    if ($taskStart && $taskDue && $taskStart->gt($taskDue)) {
                        $validator->errors()->add(
                            "sections.{$sectionIndex}.tasks.{$taskIndex}.start_on",
                            "La date de début de la tâche « {$taskName} » ne peut pas être postérieure à sa date d’échéance."
                        );
                    }

                    // === Validation anti-chevauchement par employé ===
                    $assigneeIds = $task['assignee_ids'] ?? [];

                    if (!empty($assigneeIds) && $taskStart && $taskDue) {
                        $conflictingTasks = Task::whereHas('assignees', function ($q) use ($assigneeIds) {
                            $q->whereIn('employees.id', $assigneeIds);
                        })
                        ->where(function ($q) use ($taskStart, $taskDue) {
                            $q->where(function ($sub) use ($taskStart, $taskDue) {
                                $sub->whereNotNull('start_on')
                                    ->whereNotNull('due_on')
                                    ->where('start_on', '<=', $taskDue)
                                    ->where('due_on', '>=', $taskStart);
                            });
                        })
                        ->with(['assignees.user', 'section.planning'])
                        ->get();

                        foreach ($conflictingTasks as $conflict) {
                            foreach ($conflict->assignees as $employee) {
                                if (in_array($employee->id, $assigneeIds)) {
                                    $conflictTaskName = $conflict->name;
                                    $conflictPeriod = $conflict->start_on->format('d/m/Y') . ' → ' . $conflict->due_on->format('d/m/Y');

                                    $validator->errors()->add(
                                        "sections.{$sectionIndex}.tasks.{$taskIndex}.assignee_ids",
                                        "L'employé {$employee->full_name} est déjà assigné à la tâche « {$conflictTaskName} » du {$conflictPeriod}, ce qui chevauche la période de cette tâche."
                                    );
                                }
                            }
                        }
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
            'sections.*.tasks.*.start_on' => 'nullable|date',
            'sections.*.tasks.*.due_on' => 'nullable|date',
            'sections.*.tasks.*.parent_id' => 'nullable|exists:tasks,id',
            'sections.*.tasks.*.is_completed' => 'nullable|boolean',
            'sections.*.tasks.*.completed_at' => 'nullable|date',
            'sections.*.tasks.*.priority' => 'nullable|in:low,medium,high,urgent',
            'sections.*.tasks.*.order' => 'nullable|integer',
            'sections.*.tasks.*.weight' => 'required|numeric|min:0',

            'sections.*.tasks.*.assignee_ids' => 'required|array',
            'sections.*.tasks.*.assignee_ids.*' => 'exists:employees,id',
        ];
    }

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
            'sections.*.tasks.*.parent_id.exists' => 'La tâche parente spécifiée n\'existe pas.',
            'sections.*.tasks.*.is_completed.boolean' => 'Le statut de complétion de la tâche doit être un booléen.',
            'sections.*.tasks.*.completed_at.date' => 'La date de complétion de la tâche doit être une date valide.',
            'sections.*.tasks.*.priority.in' => 'La priorité de la tâche doit être "low", "medium", "high" ou "urgent".',
            'sections.*.tasks.*.order.integer' => 'L\'ordre de la tâche doit être un entier.',
            'sections.*.tasks.*.weight.required' => 'Le poids de la tâche est obligatoire.',

            'sections.*.tasks.*.start_on.date' => 'La date de début doit être une date valide.',
            'sections.*.tasks.*.due_on.date' => 'La date d\'échéance doit être une date valide.',
            'sections.*.tasks.*.weight.required' => 'Le poids de chaque tâche est obligatoire.',
            'sections.*.tasks.*.weight.numeric' => 'Le poids doit être un nombre.',
            'sections.*.tasks.*.weight.min' => 'Le poids ne peut pas être négatif.',
            'sections.*.tasks.*.assignee_ids.required' => 'Les assignés sont obligatoires.',
            'sections.*.tasks.*.assignee_ids.array' => 'Les assignés doivent être un tableau.',
            'sections.*.tasks.*.assignee_ids.*.exists' => 'Un des employés assignés n\'existe pas.',
        ];
    }
}