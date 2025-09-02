<?php

namespace Modules\VisitorManagement\Http\Requests\Visit;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;

class UpdateVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        //On va faire visit_uuid 
        if ($this->has('employee_visited_uuid')) {
            // On récupère l'ID de l'employé en fonction de l'UUID fourni
            $employee_visited = Employee::where('uuid', $this->employee_visited_uuid)->first();

            $this->merge([
                'employee_visited_id' => $employee_visited->id,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'employee_visited_id' => 'sometimes|required|exists:employees,id',
            'purpose' => 'sometimes|required|string|max:255',
            'checkin_time' => 'sometimes|nullable|date',
            'checkout_time' => 'sometimes|nullable|date|after_or_equal:checkin_time',
            'status' => 'sometimes|nullable',
        ];
    }
}