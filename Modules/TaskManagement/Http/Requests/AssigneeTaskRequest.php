<?php

namespace Modules\TaskManagement\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class AssigneeTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
         if ($this->has('assignee_uuids') && is_array($this->assignee_uuids)) {

            $assignee = Employee::whereIn('uuid', $this->assignee_uuids)->pluck('id')->toArray();
            
            $this->merge([
                'assignee_id' => $assignee,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'assignee_id' => 'required|array',
            'assignee_id.*' => 'exists:employees,id',
        ];
    }

    public function messages(): array
    {
        return [
            'assignee_id.required' => 'L\'utilisateur à assigner est requis.',
            'assignee_id.*.exists' => 'L\'utilisateur à assigner n\'existe pas.',
        ];
    }
}