<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class ReturnEquipmentAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $returner_uuid = $this->input('returner_uuid');
        $this->merge([
            'returned_at' => $this->input('returned_at', now()),
            'returned_by' => $returner_uuid ? Employee::where('uuid', $returner_uuid)->value('id') : null,
        
        ]);
    }

    public function rules(): array
    {
        return [
            'returned_by' => 'nullable|exists:employees,id',
            'returned_at' => 'nullable',
            'notes' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'returned_by.exists' => 'Le retourneur n\'existe pas.',
            'returned_at.required' => 'La date de retour est obligatoire.',
        ];
    }
}