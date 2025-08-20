<?php

namespace Modules\AdministrativeManagement\Http\Requests\Discussion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreDiscussionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ajustez selon votre logique d'autorisation
    }

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'employee_uuids' => ['required', 'array', 'min:1'],
            'employee_uuids.*' => ['required', 'string', 'uuid', 'exists:employees,uuid'], // Changé de 'id' à 'uuid'
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Le titre de la discussion est requis.',
            'title.string' => 'Le titre doit être une chaîne de caractères.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'employee_uuids.required' => 'Au moins un employé doit être sélectionné.',
            'employee_uuids.array' => 'Les UUIDs des employés doivent être fournis sous forme de tableau.',
            'employee_uuids.min' => 'Au moins un employé doit être spécifié.',
            'employee_uuids.*.required' => 'Chaque UUID d\'employé est requis.',
            'employee_uuids.*.string' => 'Chaque UUID d\'employé doit être une chaîne.',
            'employee_uuids.*.uuid' => 'Chaque UUID d\'employé doit être un UUID valide.',
            'employee_uuids.*.exists' => 'Un ou plusieurs employés spécifiés n\'existent pas.',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => true,
            'message' => 'Erreur de validation',
            'errorsList' => $validator->errors(),
        ]));
    }
}
