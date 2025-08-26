<?php

namespace Modules\AdministrativeManagement\Http\Requests\Note;

use Modules\HRManagement\Entities\Employee;
use Illuminate\Foundation\Http\FormRequest;

class RemoveRecipientFromNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->has('employees') && is_array($this->employees)) {
            // On récupère les IDs des employés en fonction des UUIDs fournis
            $employees = Employee::whereIn('uuid', $this->employees)
                ->pluck('id')
                ->toArray();

            $this->merge([
                'employees' => $employees,
            ]);
        }
    }

    public function rules(): array  
    {
        return [
            'employees' => 'required|array',
            'employees.*' => 'required|exists:employees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'employees.required' => 'Les employés sont requis.',
            'employees.array' => 'Les employés doivent être un tableau.',
            'employees.*.required' => 'Chaque employé est requis.',
            'employees.*.exists' => 'Chaque employé doit être une UUID valide.',
        ];
    }

    public function attributes(): array
    {
        return [
            'employees' => 'Employés',
            'employees.*' => 'Employés',
        ];
    }


}
