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
            'employee_ids' => ['required', 'array'],
            'employee_ids.*' => ['exists:employees,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_ids.required' => 'Le champ des identifiants des employés est requis.',
            'employee_ids.array' => 'Les identifiants des employés doivent être un tableau.',
            'employee_ids.*.exists' => 'L\'identifiant de l\'employé spécifié n\'existe pas.',
        ];
    }

     public function failedValidation(Validator $validator){
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => "Erreur de validation",
            'errorsList' => $validator->errors(),
        ]));
    }

}
