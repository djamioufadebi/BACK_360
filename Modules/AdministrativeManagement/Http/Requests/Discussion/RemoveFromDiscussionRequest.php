<?php

namespace Modules\AdministrativeManagement\Http\Requests\Discussion;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RemoveFromDiscussionRequest extends FormRequest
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
            'employees' => 'required|array|min:1|exists:employees,uuid',
            'employees.*' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'employees.required' => 'Les UUIDs des employés sont requis.',
            'employees.array' => 'Les UUIDs des employés doivent être un tableau.',
            'employees.min' => 'Au moins un UUID d\'employé est requis.',
            'employees.exists' => 'Un ou plusieurs employés n\'existent pas.',
            'employees.*.required' => 'Un UUID d\'employé est requis.',
            'employees.*.string' => 'Les UUIDs d\'employé doivent être une chaîne de caractères.',
        ];
    }
}
