<?php

namespace Modules\HRManagement\Http\Requests\Department;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Modules\HRManagement\Entities\Department;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $parent_id_from_request = $this->input('parent_id');

        // Seulement si parent_id est fourni et est une chaîne (potentiellement un UUID)
        if ($parent_id_from_request !== null && is_string($parent_id_from_request)) {

            // Cherche le département par son UUID
            $department = Department::where('uuid', $parent_id_from_request)->first();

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

    public function rules(): array
    {
        $department = $this->route('department');
        $ignore_id = $department ? $department->id : null;


        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('departments')->ignore($ignore_id),
            ],

            'description' => 'nullable|string',
            'code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('departments')->ignore($ignore_id),
            ],

            'parent_id' => [
                'nullable',
                'integer',
                'exists:departments,id', // Le parent_id doit exister dans la table departments
                // Règle personnalisée pour empêcher les boucles récursives
                function ($attribute, $value, $fail) use ($ignore_id) {
                    if ($value === null) {
                        return; // Si pas de parent, pas de problème
                    }

                    if ((int) $value === $ignore_id) {
                        $fail('Le départment ne peut pas être sa propre parente.');
                        return;
                    }

                    if ($this->checkIfIsCircular($value, $ignore_id)) {
                        $fail("Récursivité circulaire détectée.");
                    }
                },
            ],
        ];
    }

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

    private function checkIfIsCircular(?string $parent_uuid, string $current_uuid): bool
    {
        while ($parent_uuid) {
            if ($parent_uuid === $current_uuid) {
                // boucle détectée
                return true;
            }

            $parent = Department::where('uuid', $parent_uuid)->first();
            if (!$parent) break;
            // remonter à l’ancêtre suivant
            $parent_uuid = $parent->parent_id;
        }

        return false;
    }
}
