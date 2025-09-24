<?php

namespace Modules\MailManagement\Http\Requests\MailAssignment;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class StoreMailAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        //On va faire assign_to_uuid 
        if ($this->has('assign_to_uuid') || $this->has('processing_department_uuid')) {
            // On récupère l'ID de l'employé en fonction de l'UUID fourni
            $assign_to = Employee::where('uuid', $this->assign_to_uuid)->first()->id;

            $department_id = Department::where('uuid', $this->input('processing_department_uuid'))->value('id');

            if (!$department_id) {
                throw new ModelNotFoundException("Le département n'a pas été trouvé");
            }

            $this->merge([
                'assigned_to' => $assign_to,
                'processing_department_id' => $department_id,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'assigned_to' => 'nullable|exists:employees,id',
            'processing_department_id' => 'nullable|exists:departments,id',
            'instructions' => 'nullable|string',
            'priority' => 'nullable|string',
            'status' => 'nullable',
            'deadline' => 'nullable',
            'remarks' => 'nullable|string',
            'reference_code' => 'nullable|string',
            'mail_date' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'assigned_to.required' => 'Lemployé est obligatoire.',
            'processing_department_id.required' => 'Le département est obligatoire.',
            'assigned_to.exists' => 'Lemployé n\'existe pas.',
            'processing_department_id.exists' => 'Le département n\'existe pas.',
            'instructions.required' => 'Les instructions sont obligatoires.',
            'priority.required' => 'La priorité est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
            'deadline.required' => 'La date limite est obligatoire.',
            'remarks.required' => 'Les remarques sont obligatoires.',
            'reference_code.required' => 'Le code de référence est obligatoire.',
            'mail_date.required' => 'La date du courrier est obligatoire.',
        ];
    }
}