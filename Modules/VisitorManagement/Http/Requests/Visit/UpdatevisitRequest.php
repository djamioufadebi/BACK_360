<?php

namespace Modules\VisitorManagement\Http\Requests\Visit;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Entities\Visitor;
use Modules\VisitorManagement\Enums\VisitStatus;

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

        if ($this->has('visitor_uuid')) {
            // On récupère l'ID du visiteur en fonction de l'UUID fourni
            $visitor = Visitor::where('uuid', $this->visitor_uuid)->first();

            $this->merge([
                'visitor_id' => $visitor->id,
            ]);
        }

        if ($this->has('badge_uuid')) {
            // On récupère l'ID du badge en fonction de l'UUID fourni
            $badge = Badge::where('uuid', $this->badge_uuid)->first();

            $this->merge([
                'badge_id' => $badge->id,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'visitor_id' => 'sometimes|required|exists:visitors,id',
            'employee_visited_id' => 'sometimes|required|exists:employees,id',
            'badge_id' => 'sometimes|required|exists:badges,id',
            'purpose' => 'sometimes|required|string|max:255',
            'notes' => 'sometimes|required|string',
            'checkin_time' => 'sometimes|nullable|date',
            'checkout_time' => 'sometimes|nullable|date|after_or_equal:checkin_time',
            'status' => [
                'sometimes',
                'nullable',
                Rule::in(array_column(VisitStatus::cases(), 'value')),
                'default' => VisitStatus::SCHEDULED->value,
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'visitor_id.required' => 'Le visiteur est requis',
            'employee_visited_id.required' => 'L\'employé visité est requis',
            'badge_id.required' => 'Le badge est requis',
            'purpose.required' => 'Le motif est requis',
            'notes.required' => 'Les notes sont requises',
            'checkin_time.required' => 'La date d\'arrivée est requise',
            'checkout_time.required' => 'La date de départ est requise',
            'status.required' => 'Le statut est requis',
        ];
    }
}