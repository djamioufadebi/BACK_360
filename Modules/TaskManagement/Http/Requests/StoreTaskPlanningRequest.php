<?php

namespace Modules\TaskManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class StoreTaskPlanningRequest extends FormRequest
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
        return [
            'name' => 'required|string|unique:task_plannings,name',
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
            'name.unique' => 'Un planning de ce nom existe deja.',
        ];
    }

}