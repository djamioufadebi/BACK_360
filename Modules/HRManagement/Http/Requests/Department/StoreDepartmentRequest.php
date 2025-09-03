<?php

namespace Modules\HRManagement\Http\Requests\Department;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\HRManagement\Entities\Department;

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

    protected function prepareForValidation()
    {
        $parent_uuid_from_request = $this->input('parent_uuid');

        // Seulement si parent_id est fourni et est une chaîne (potentiellement un UUID)
        if ($parent_uuid_from_request !== null && is_string($parent_uuid_from_request)) {

            // Cherche le département par son UUID
            $department = Department::where('uuid', $parent_uuid_from_request)->first();
            
            if ($department) {
                // Si le département est trouvée
                $this->merge([
                    'parent_id' => $department->id,
                ]);
            } else {
                // Si l'UUID n'existe pas dans la base de données,
                $this->merge([
                    'parent_id' => 0,
                ]);
            }
        }
    }

    /**
     * Obtient les règles de validation qui s'appliquent à la demande.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:255|unique:departments,name',
            'description' => 'nullable|string',
            'code' => 'required|string|max:100|unique:departments,code',
            'parent_id' => 'nullable|integer|exists:departments,id',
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
            'name.min' => 'Le nom ne doit pas contenir au moins :min caractères.',
            'name.max' => 'Le nom ne doit pas dépasser :max caractères.',
            'name.unique' => 'Ce nom de département est déjà utilisé.',

            'description.nullable' => 'La description est facultative.',
            'description.string' => 'La description doit être une chaîne de caractères.',

            'code.required' => 'Le code du département est obligatoire.',
            'code.string' => 'Le code doit être une chaîne de caractères.',
            'code.max' => 'Le code ne doit pas dépasser 100 caractères.',
            'code.unique' => 'Ce code de département est déjà utilisé.',

            'parent_id.exists' => 'Le département parent sélectionné n\'est pas valide.',
        ];
    }
}
