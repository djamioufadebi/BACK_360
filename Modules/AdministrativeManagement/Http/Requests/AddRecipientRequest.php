<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddRecipientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_uuids' => ['required', 'array'],
            'employee_uuids.*' => ['exists:employees,uuid'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_uuids.required' => 'Le champ des identifiants des employés est requis.',
            'employee_uuids.array' => 'Les identifiants des employés doivent être un tableau.',
            'employee_uuids.*.exists' => 'L\'identifiant de l\'employé spécifié n\'existe pas.',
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
