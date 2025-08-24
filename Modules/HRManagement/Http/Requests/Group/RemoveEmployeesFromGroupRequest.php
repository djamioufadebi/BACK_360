<?php

namespace Modules\HRManagement\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class RemoveEmployeesFromGroupRequest extends FormRequest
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
            'employees.*' => 'required|integer|exists:employees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'employees.required' => 'L\'identifiant des employés est requis.',
            'employees.array' => 'L\'identifiant des employés doit être un tableau.',
            'employees.*.required' => 'L\'identifiant des employés est requis.',
            'employees.*.integer' => 'L\'identifiant des employés doit être un entier.',
            'employees.*.exists' => 'L\'identifiant des employés doit exister.',
        ];
    }

    public function attributes(): array
    {
        return [
            'employees' => 'identifiant des employés',
        ];
    }
}
