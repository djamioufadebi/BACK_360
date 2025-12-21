<?php

namespace Modules\MailManagement\Http\Requests\MailAssignment;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class MailReAssignmentRequest extends FormRequest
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
    }

    public function rules(): array
    {
        return [
            'employees' => 'nullable',
            'employees.*' => 'nullable|exists:employees,id',
            'instructions' => 'nullable|string',
            'priority' => 'nullable|string',
            'action' => 'nullable|string',
            'status' => 'nullable|string',
            'deadline' => 'nullable',
            'delay_hours' => 'nullable',
            'remarks' => 'nullable|string',
            'reference_code' => 'nullable|string',
            'mail_date' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'employees.*.required' => 'Les employés sont obligatoires.',
            'employees.*.exists' => 'Les employés n\'existent pas.',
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