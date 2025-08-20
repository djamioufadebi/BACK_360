<?php

namespace Modules\AdministrativeManagement\Http\Requests\Discussion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RemoveFromDiscussionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_uuids' => 'required|array|min:1|exists:employees,uuid',
            'employee_uuids.*' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_uuids.required' => 'Les UUIDs des employés sont requis.',
            'employee_uuids.array' => 'Les UUIDs des employés doivent être un tableau.',
            'employee_uuids.min' => 'Au moins un UUID d\'employé est requis.',
            'employee_uuids.exists' => 'Un ou plusieurs employés n\'existent pas.',
            'employee_uuids.*.required' => 'Un UUID d\'employé est requis.',
            'employee_uuids.*.string' => 'Les UUIDs d\'employé doivent être une chaîne de caractères.',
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
