<?php

namespace Modules\ProductManagement\Http\Requests\Stock;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;

class SupplyRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $employee_uuid = $this->input('employee_id');

        $employee_id = null;
        if ($employee_uuid) {
            $employee = Employee::where('uuid', $employee_uuid)->first();

            if (!$employee) {
                throw new ModelNotFoundException('Employé non trouvé');
            }
            $employee_id = $employee->id;
        }

        $this->merge([
            'employee_id' => $employee_id,
        ]);
    }

    public function rules(): array
    {
        return [
            'subject' => 'required|max:255',
            'description' => 'required',
            'employee_id' => 'required|exists:employees,id',
            'status' => 'nullable|string|max:50|in:PENDING,IN_TREATMENT,COMPLETED', 
        ];
    }

    public function messages(): array
    {
        return [
            'subject.required' => 'Le sujet est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'employee_id.exists' => 'Le demandeur sélectionné n\'existe pas.',
            'status.in' => 'Le statut sélectionné n\'est pas valide.',

        ];
    }
}
