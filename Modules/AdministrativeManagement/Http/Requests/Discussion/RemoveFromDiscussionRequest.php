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
            'employees' => 'required|array|min:1',
            'employees.*' => ['exists:employees,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'employees.required' => 'Au moins un employé doit être sélectionné.',
            'employees.array' => 'Les UUIDs des employés doivent être un tableau.',
            'employees.min' => 'Au moins un UUID d\'employé est requis.',
            'employees.exists' => 'Un ou plusieurs employés spécifiés n\'existent pas.',
        ];
    }
}
