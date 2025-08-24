<?php

namespace Modules\AdministrativeManagement\Http\Requests\Discussion;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class StoreDiscussionRequest extends FormRequest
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

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'employees' => ['required', 'array', 'min:1'],
            'employees.*' => ['required', 'integer', 'exists:employees,id'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Le titre de la discussion est requis.',
            'title.string' => 'Le titre doit être une chaîne de caractères.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'employees.required' => 'Au moins un employé doit être sélectionné.',
            'employees.array' => 'Les employés doivent être fournis sous forme de tableau.',
            'employees.min' => 'Au moins un employé doit être spécifié.',
            'employees.*.required' => 'Chaque employé est requis.',
            'employees.*.integer' => 'Chaque employé doit être un entier.',
            'employees.*.exists' => 'Un ou plusieurs employés n\'existent pas.',
        ];
    }
}
