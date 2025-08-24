<?php

namespace Modules\AdministrativeManagement\Http\Requests\Event;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class PublishEventRequest extends FormRequest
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
            'employees.*' => 'required|string|exists:employees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'employees.required' => 'La liste des employés est requise.',
            'employees.array' => 'Les employés doivent être fournis sous forme de tableau.',
            'employees.*.string' => 'Chaque employé doit être une chaîne de caractères.',
            'employees.*.exists' => 'Un ou plusieurs employés n\'existent pas.',
        ];
    }

    public function attributes(): array
    {
        return [
            'employees' => 'Liste des employés',
        ];
    }
}
