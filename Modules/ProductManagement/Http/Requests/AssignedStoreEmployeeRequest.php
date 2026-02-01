<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class AssignedStoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
         if ($this->has('assignee_uuids') && is_array($this->assignee_uuids)) {

            $employeeIds = Employee::whereIn('uuid', $this->assignee_uuids)->pluck('id')->toArray();
            
            $this->merge([
                'employee_id' => $employeeIds,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'nullable',
            'employee_id.*' => 'exists:employees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.*.exists' => 'Un des employés sélectionnés n\'existe pas.',
        ];
    }
}
