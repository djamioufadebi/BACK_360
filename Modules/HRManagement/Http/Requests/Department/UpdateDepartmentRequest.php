<?php

namespace Modules\HRManagement\Http\Requests\Department;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $parent_uuid_from_request = $this->input('parent_uuid');

        $responsible_uuid_from_request = $this->input('responsible_uuid');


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

            Log::info('Parent department found: ' . $department);
        }

           // Seulement si parent_id est fourni et est une chaîne (potentiellement un UUID)
           if ($responsible_uuid_from_request !== null && is_string($responsible_uuid_from_request)) {

            // Cherche le département par son UUID
            $employee = Employee::where('uuid', $responsible_uuid_from_request)->first();
            
            if ($employee) {
                // Si le département est trouvée
                $this->merge([
                    'responsible_id' => $employee->id,
                ]);
            } else {
                // Si l'UUID n'existe pas dans la base de données,
                $this->merge([
                    'responsible_id' => 0,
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
                    Log::info('Checking for circular dependency: ' . $value . ' - ' . $ignore_id);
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
            'responsible_id' => 'nullable|exists:employees,id',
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

    private function checkIfIsCircular(?int $parent_id, string $current_id): bool
    {
        while ($parent_id) {
            if ($parent_id === $current_id) {
                // boucle détectée
                return true;
            }

            $parent = Department::where('id', $parent_id)->first();
            if (!$parent) break;
            // remonter à l’ancêtre suivant
            $parent_id = $parent->parent_id;
        }

        return false;
    }
}
