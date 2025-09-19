<?php

namespace Modules\AdministrativeManagement\Http\Requests\Discussion;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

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


    public function rules()
    {
        return [
            'employees' => ['required', 'array', 'min:1'],
            'employees.*' => ['exists:employees,id'],
        ];
    }

    public function messages()
    {
        return [
            'employees.required' => 'Au moins un employé doit être sélectionné.',
            'employees.*.exists' => 'Un ou plusieurs employés spécifiés n\'existent pas.',
        ];
    }

}
