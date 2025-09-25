<?php

namespace Modules\MailManagement\Http\Requests\MailAssignment;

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
    }

    public function rules(): array
    {
        return [
            'employees' => 'nullable',
            'employees.*' => 'nullable|exists:employees,id',
            'departments' => 'nullable',
            'departments.*' => 'nullable|exists:departments,id',
            'instructions' => 'nullable|string',
            'priority' => 'nullable|string',
            'action' => 'nullable|string',
            'status' => 'nullable|string',
            'deadline' => 'nullable',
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
            'employees.*.exists' => 'Les employés n\'existent pas.',
            'departments.*.exists' => 'Les départements n\'existent pas.',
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