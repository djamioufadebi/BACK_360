<?php

namespace Modules\InvoiceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\HRManagement\Entities\Employee;

class CashBoxRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->has('employees') && is_array($this->employees)) {
            // On récupère les IDs des employés en fonction des UUIDs fournis
            $employees = Employee::whereIn('uuid', $this->employees)
                                   ->pluck('id')
                                   ->toArray();

            $this->merge([
                'employees' => $employees,
            ]);
        }
    }

    public function rules(): array
    {
        $uuid = $this->route('cash_box');

        return [
            'name' => [
                'required',
                'string',
                'max:70',
                Rule::unique('cash_boxes', 'name')
                    ->where(fn ($query) => $query->where('country', $this->country))
                    ->ignore($uuid, 'uuid'),
            ],
            'balance' => 'required|integer|min:0',
            'type' => 'required|string|max:50|in:FACTURATION,STANDARD', 
            'country' => 'required|string|max:5',
            'status' => 'boolean',
            'employees' => 'nullable',
            'employees.*' => 'required|integer|exists:employees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le champ "nom" est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 70 caractères.',
            'name.unique' => 'Le nom de caisse est déjà utilisé. Veuillez en choisir un autre.',

            'type.required' => 'Le type de caisse est obligatoire.',
            'type.string' => 'Le type doit être une chaîne de caractères.',
            'type.max' => 'Le type ne doit pas dépasser 50 caractères.',
            'type.in' => 'Le type de caisse sélectionné n\'est pas valide.',

            'country.required' => 'Le champ pays est obligatoire.',
            'country.string' => 'Le pays doit être une chaîne de caractères.',
            'country.max' => 'Le code pays ne doit pas dépasser 5 caractères.',

            'assignment.array' => 'Le champ affectations doit être un tableau.',

            'status.boolean' => 'Le champ statut doit être une valeur booléenne (vrai ou faux).',

            'employees.*.exists' => 'L\'un des employés sélectionnés n\'existe pas.',
        ];
    }
}
