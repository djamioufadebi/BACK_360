<?php

namespace Modules\AdministrativeManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RemoveRecipientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_uuids' => 'required|array',
            'employee_uuids.*' => 'exists:employees,uuid',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_uuids.required' => 'Le champ des employés est requis.',
            'employee_uuids.array' => 'Le champ des employés doit être un tableau.',
            'employee_uuids.*.exists' => 'L\'employé sélectionné n\'existe pas.',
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
