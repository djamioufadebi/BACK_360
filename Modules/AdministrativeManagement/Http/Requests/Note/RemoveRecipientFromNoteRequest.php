<?php

namespace Modules\AdministrativeManagement\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RemoveRecipientFromNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'uuid' => 'required|uuid',
            'employee_uuids' => 'required|array',
            'employee_uuids.*' => 'required|uuid',
        ];
    }

    public function messages(): array
    {
        return [
            'uuid.required' => 'L\'UUID est requis.',
            'uuid.uuid' => 'L\'UUID doit être une UUID valide.',
            'employee_uuids.required' => 'Les UUID des employés sont requis.',
            'employee_uuids.array' => 'Les UUID des employés doivent être un tableau.',
            'employee_uuids.*.required' => 'Chaque UUID des employés est requis.',
            'employee_uuids.*.uuid' => 'Chaque UUID des employés doit être une UUID valide.',
        ];
    }

    public function attributes(): array
    {
        return [
            'uuid' => 'UUID de la note',
            'employee_uuids' => 'UUID des employés',
            'employee_uuids.*' => 'UUID des employés',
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
