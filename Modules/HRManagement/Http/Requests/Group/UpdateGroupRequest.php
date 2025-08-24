<?php

namespace Modules\HRManagement\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Modules\HRManagement\Entities\Employee;

class UpdateGroupRequest extends FormRequest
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
        $group = $this->route('group');
        $ignore_id = $group ? $group->id : null;
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('groups')->ignore($ignore_id),
            ],
            'description' => 'nullable|string',
            'employees' => 'nullable|array',
            'employees.*' => 'required|integer|exists:employees,id',
        ];
    }

    public function messages(): array
    {

        return [
            'name.string' => 'Le nom du groupe doit être une chaîne de caractères.',
            'name.max' => 'Le nom du groupe ne peut pas dépasser 100 caractères.',
            'name.unique' => 'Ce groupe existe déjà.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'employees.*.exists' => 'L\'un des employés sélectionnés n\'existe pas.',
        ];
    }


}
