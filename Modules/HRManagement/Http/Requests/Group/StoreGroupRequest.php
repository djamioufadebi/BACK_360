<?php

namespace Modules\HRManagement\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class StoreGroupRequest extends FormRequest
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
            'name' => 'required|string|unique:groups,name',
            'description' => 'nullable|string',
            'employees' => 'nullable|array',
            'employees.*' => 'nullable|integer|exists:employees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du groupe est requis.',
            'name.string' => 'Le nom du groupe doit être une chaîne de caractères.',
            'name.max' => 'Le nom du groupe ne peut pas dépasser 100 caractères.',
            'name.unique' => 'Ce groupe existe déjà.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'employees.*.exists' => 'L\'un des employés sélectionnés n\'existe pas.',
            'employees.*.integer' => 'Les employés doivent être des entiers.',
            'employees.*.required' => 'Les employés sont requis.',
        ];
    }
}
