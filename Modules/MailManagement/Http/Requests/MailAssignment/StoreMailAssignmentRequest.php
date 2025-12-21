<?php

namespace Modules\MailManagement\Http\Requests\MailAssignment;

use Modules\HRManagement\Entities\Group;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class StoreMailAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    protected function prepareForValidation()
    {
        // Gérer le tableau d'UUIDs pour les employés
        if ($this->has('employees') && is_array($this->employees)) {
            // Utilise whereIn pour trouver tous les employés correspondants en une seule requête
            // pluck('id') récupère uniquement leurs IDs
            $employees = Employee::whereIn('uuid', $this->employees)->pluck('id')->toArray();
            
            // On fusionne le tableau d'IDs dans la requête pour la validation
            $this->merge(['employees' => $employees]);
        }

        // Gérer le tableau d'UUIDs pour les départements
        if ($this->has('departments') && is_array($this->departments)) {
            $departments = Department::whereIn('uuid', $this->departments)->pluck('id')->toArray();
            $this->merge(['departments' => $departments]);
        }

         // Gérer le tableau d'UUIDs pour les groupes
         if ($this->has('groups') && is_array($this->groups)) {
            $groups = Group::whereIn('uuid', $this->groups)->pluck('id')->toArray();
            $this->merge(['groups' => $groups]);
        }

    }

    public function rules(): array
    {
        return [
            'employees' => 'nullable',
            'employees.*' => 'nullable|exists:employees,id',
            'departments' => 'nullable',
            'departments.*' => 'nullable|exists:departments,id',
            'groups' => 'nullable',
            'groups.*' => 'nullable|exists:groups,id',
            'instructions' => 'nullable|string',
            'priority' => 'nullable|string|in:normal,urgent,important,very_important,urgent_important',
            'action' => 'nullable|string',
            'status' => 'nullable|string',
            'deadline' => 'nullable',
            'delay_hours' => 'nullable',
            'sla_hours' => 'nullable|integer|min:1|max:2160', 
            'remarks' => 'nullable|string',
            'reference_code' => 'nullable|string',
            'mail_date' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'employees.*.required' => 'Les employés sont obligatoires.',
            'departments.*.required' => 'Les départements sont obligatoires.',
            'groups.*.required' => 'Les groupes sont obligatoires.',
            'employees.*.exists' => 'Les employés n\'existent pas.',
            'departments.*.exists' => 'Les départements n\'existent pas.',
            'groups.*.exists' => 'Les groupes n\'existent pas.',
            'instructions.required' => 'Les instructions sont obligatoires.',
            'priority.required' => 'La priorité est obligatoire.',
            'action.required' => 'Laction est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
            'deadline.required' => 'La date limite est obligatoire.',
            'remarks.required' => 'Les remarques sont obligatoires.',
            'reference_code.required' => 'Le code de référence est obligatoire.',
            'mail_date.required' => 'La date du courrier est obligatoire.',
        ];
    }
}