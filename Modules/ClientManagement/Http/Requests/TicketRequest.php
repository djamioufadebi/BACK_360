<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Department;

class TicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $department = Department::where('uuid', $this->input('department_uuid'))->first();
        if (!$department) {
            throw new ModelNotFoundException("Département non trouvée");
        }
        $department_id = $department->id;

        $this->merge([
            'department_id' => $department_id
        ]);
    }

    public function rules(): array
    {
        return [
            'priority' => 'required|in:HIGH,MEDIUM,LOW',
            'department_id' => 'required|exists:departments,id',
            'object' => 'required|string|max:255',
            'description' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'priority.required' => 'La priorité du ticket est obligatoire.',
            'priority.in' => 'La priorité doit être "Elevé", "Moyen" ou "Faible".',

            'department_id.required' => 'Le service de destination est obligatoire.',
            'department_id.exists' => 'Le service sélectionné n\'existe pas.',

            'object.required' => 'L\'objet du ticket est obligatoire.',
            'object.string' => 'L\'objet doit être une chaîne de caractères.',
            'object.max' => 'L\'objet ne doit pas dépasser :max caractères.',

            'description.required' => 'La description du ticket est obligatoire.',
            'description.string' => 'La description doit être une chaîne de caractères.',
        ];
    }
}
