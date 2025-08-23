<?php

namespace Modules\HRManagement\Http\Requests\Group;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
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
            'employee_uuids' => 'nullable|array',
            'employee_uuids.*' => 'exists:employees,uuid',
        ];
    }

    public function messages(): array
    {

        return [
            'name.string' => 'Le nom du groupe doit être une chaîne de caractères.',
            'name.max' => 'Le nom du groupe ne peut pas dépasser 100 caractères.',
            'name.unique' => 'Ce groupe existe déjà.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'employee_uuids.array' => 'Les identifiants des employés doivent être un tableau.',
            'employee_uuids.*.exists' => 'Un des identifiants des employés n\'existe pas.',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => "Erreur de validation",
            'errorsList' => $validator->errors(),
        ]));
    }
}
