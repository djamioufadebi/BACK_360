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

    protected function prepareForValidation()
    {
        if ($this->has('employees') && is_array($this->employees)) {
            $employees = Employee::whereIn('uuid', $this->employees)->pluck('id')->toArray();
            $this->merge(['employees' => $employees ?? []]);
        }   
        if ($this->has('departments') && is_array($this->departments)) {
            $departments = Department::whereIn('uuid', $this->departments)->pluck('id')->toArray();
            $this->merge(['departments' => $departments ?? []]);
        }
        if ($this->has('groups') && is_array($this->groups)) {
            $groups = Group::whereIn('uuid', $this->groups)->pluck('id')->toArray();
            $this->merge(['groups' => $groups ?? []]);
        }
    }


    public function rules(): array
    {
        return [
            'decision' => 'nullable|string',
            'return_to_president' => 'nullable|boolean',
            'employees' => 'nullable|array',
            'employees.*' => 'exists:employees,id',
            'departments' => 'nullable|array',
            'departments.*' => 'exists:departments,id',
            'groups' => 'nullable|array',
            'groups.*' => 'exists:groups,id',
            'destination_required' => [
                'sometimes', 
                function ($attribute, $value, $fail) {
                    if (!$this->input('return_to_president') && 
                        empty($this->input('employees')) && 
                        empty($this->input('departments')) && 
                        empty($this->input('groups'))
                    ) {
                        $fail('Vous devez spécifier une destination (employé, département, groupe) ou choisir de retourner au président.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.string' => 'Le champ décision doit être une chaîne de caractères.',
            'return_to_president.boolean' => 'Le champ "return_to_president" doit être un booléen.',
            'employees.*' => 'Le champ "employees" doit être un tableau.',
            'departments.*' => 'Le champ "departments" doit être un tableau.',
            'groups.*' => 'Le champ "groups" doit être un tableau.',
            'destination_required' => 'Vous devez spécifier une destination (employé, département, groupe) ou choisir de retourner au président.',
        ];
    }
}