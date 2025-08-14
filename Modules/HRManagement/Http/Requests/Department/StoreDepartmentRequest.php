<?php

namespace Modules\HRManagement\Http\Requests\Department;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreDepartmentRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à faire cette demande.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true; // À ajuster avec un middleware ou une logique de rôle (ex. admin)
    }

    /**
     * Obtient les règles de validation qui s'appliquent à la demande.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100|unique:departments,name',
            'description' => 'nullable|string',
            'department_manager' => 'nullable|string|max:100',
        ];
    }

    /**
     * Obtient les messages d'erreur personnalisés pour les règles de validation.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du département est obligatoire.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'name.max' => 'Le nom ne doit pas dépasser 100 caractères.',
            'name.unique' => 'Ce nom de département est déjà utilisé.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'department_manager.string' => 'Le gestionnaire doit être une chaîne de caractères.',
            'department_manager.max' => 'Le nom du gestionnaire ne doit pas dépasser 100 caractères.',
            'created_by.exists' => 'L\'utilisateur créateur n\'existe pas.',
            'updated_by.exists' => 'L\'utilisateur modificateur n\'existe pas.',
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
