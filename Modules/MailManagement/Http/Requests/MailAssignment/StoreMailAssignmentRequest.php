<?php

namespace Modules\MailManagement\Http\Requests\MailAssignment;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class StoreMailAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        //On va faire assign_to_uuid 
        if ($this->has('assign_to_uuid')) {
            // On récupère les IDs des contacts en fonction des UUIDs fournis
            $assign_to = $this->has('assign_to_uuid') ? Employee::where('uuid', $this->assign_to_uuid)->first()->id : null;

            $this->merge([
                'assigned_to' => $assign_to,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            // 'mail_id' => 'required|exists:mail_items,id',
            'assigned_to' => 'required|exists:employees,id',
            'instructions' => 'nullable|string',
            'priority' => 'nullable|string',
            'status' => 'nullable',
            'deadline' => 'nullable',
            'remarks' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            // 'mail_id.required' => 'Le champ ID du courriel est obligatoire.',
            'assigned_to.required' => 'Lemployé est obligatoire.',
            'instructions.required' => 'Les instructions sont obligatoires.',
            'priority.required' => 'La priorité est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
            'deadline.required' => 'La date limite est obligatoire.',
            'remarks.required' => 'Les remarques sont obligatoires.',
        ];
    }
}