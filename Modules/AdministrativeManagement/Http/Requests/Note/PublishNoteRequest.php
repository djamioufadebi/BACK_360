<?php

namespace Modules\AdministrativeManagement\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PublishNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_uuids' => ['nullable', 'array'],
            'employee_uuids.*' => ['exists:employees,uuid'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_uuids.*.exists' => 'L\'employé spécifié n\'existe pas.',
            'expiration_date.after_or_equal' => 'La date d\'expiration doit être postérieure ou égale à aujourd\'hui.',
        ];
    }

    public function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => "Erreur de validation",
            'errorsList' => $validator->errors(),
        ]));
    }
}
