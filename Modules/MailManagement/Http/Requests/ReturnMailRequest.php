<?php

namespace Modules\MailManagement\Http\Requests;

use Modules\HRManagement\Entities\Group;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class ReturnMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prépare les données pour la validation (convertit les UUIDs en IDs).
     */
    protected function prepareForValidation()
    {
        if ($this->has('employees') && is_array($this->employees)) {
            $this->merge(['employee_ids' => Employee::whereIn('uuid', $this->employees)->pluck('id')->toArray()]);
        }
        if ($this->has('departments') && is_array($this->departments)) {
            
            $this->merge(['department_ids' => Department::whereIn('uuid', $this->departments)->pluck('id')->toArray()]);
        }
        if ($this->has('groups') && is_array($this->groups)) {
            $this->merge(['group_ids' => Group::whereIn('uuid', $this->groups)->pluck('id')->toArray()]);
        }
    }


    public function rules(): array
    {
        return [
            'decision' => 'nullable|string',
            'return_to_president' => 'nullable|boolean',
            'employee_ids' => 'nullable',
            'employee_ids.*' => 'exists:employees,id',
            'department_ids' => 'nullable',
            'department_ids.*' => 'exists:departments,id',
            'group_ids' => 'nullable',
            'group_ids.*' => 'exists:groups,id',
        ];
    }

    public function messages(): array
    {
        return [
            'decision.string' => 'Le champ décision doit être une chaîne de caractères.',
            'return_to_president.boolean' => 'Le champ "return_to_president" doit être un booléen.',
            'employee_ids.*' => 'Le champ "employee_ids" doit être un tableau.',
            'department_ids.*' => 'Le champ "department_ids" doit être un tableau.',
            'group_ids.*' => 'Le champ "group_ids" doit être un tableau.',
        ];
    }
}