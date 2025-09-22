<?php

namespace Modules\VisitorManagement\Http\Requests\Visit;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\VisitorManagement\Entities\Visitor;

class StoreVisitRequest extends FormRequest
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

        if ($this->has('visitor_uuid')) {
            // On récupère l'ID du visiteur en fonction de l'UUID fourni
            $visitor = Visitor::where('uuid', $this->visitor_uuid)->first();

            $this->merge([
                'visitor_id' => $visitor->id,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'visitor_id' => 'required|exists:visitors,id',
            'employee_visited_id' => 'required|exists:employees,id',
            'purpose' => 'required|string|max:255',
            'checkin_time' => 'nullable',
            'checkout_time' => 'nullable|after_or_equal:checkin_time',
            'status' => 'nullable',
        ];
    }
}