<?php

namespace Modules\AdministrativeManagement\Http\Requests\Event;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddParticipantsRequest extends FormRequest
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
            'employees' => ['required', 'array', 'exists:employees,id'],
            'employees.*' => ['integer', 'exists:employees,id'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'employees.required' => 'La liste des employés est requise.',
            'employees.array' => 'Les employés doivent être fournis sous forme de tableau.',
            'employees.exists' => 'Un ou plusieurs employés n\'existent pas.',
            'employees.*.integer' => 'Chaque employé doit être un entier.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param \Illuminate\Contracts\Validation\Validator $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Les données fournies ne sont pas valides.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
