<?php

namespace Modules\TaskManagement\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class UpdateTaskPlanningRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $department_id = Department::where('uuid', $this->input('department_uuid'))->value('id');
        $owner_id = Employee::where('uuid', $this->input('owner_uuid'))->value('id');
        $this->merge([
            'department_id' => $department_id,
            'owner_id' => $owner_id,
        ]);
    }

    public function rules(): array
    {
        $task_planning = $this->route('task_planning');
        $ignore_id = $task_planning ? $task_planning->id : null;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('task_plannings')->ignore($ignore_id),
            ],
            'description' => 'nullable|string',
            'start_date' => 'nullable',
            'due_date' => 'nullable',
            'status' => 'nullable|string',
            'color' => 'nullable|string',
            'is_private' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'is_completed' => 'nullable|boolean',
            'completed_at' => 'nullable',
            'department_id' => 'nullable|exists:departments,id',
            'owner_id' => 'nullable|exists:employees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est requis.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'start_date.date' => 'La date de début doit être une date.',
            'due_date.date' => 'La date de fin doit être une date.',
            'status.string' => 'Le statut doit être une chaîne de caractères.',
            'color.string' => 'La couleur doit être une chaîne de caractères.',
            'is_private.boolean' => 'Le statut privé doit être un booléen.',
            'is_active.boolean' => 'Le statut actif doit être un booléen.',
            'is_completed.boolean' => 'Le statut terminé doit être un booléen.',
            'completed_at.date' => 'La date de terminaison doit être une date.',
            'department_id.exists' => 'Le département doit exister.',
            'owner_id.exists' => 'Le propriétaire doit exister.',
        ];
    }
}