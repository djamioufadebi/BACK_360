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
        //On va faire employee_visited_uuid 
        if ($this->has('employee_visited_uuid')) {
            // On récupère l'ID de l'employé en fonction de l'UUID fourni
            $employee_visited = Employee::where('uuid', $this->employee_visited_uuid)->first();

            $this->merge([
                'employee_visited_id' => $employee_visited->id,
            ]);
        }

        if ($this->has('visitor_uuid') && is_array($this->visitor_uuid) ) {
            // On récupère l'ID du visiteur en fonction de l'UUID fourni
            $visitor = Visitor::whereIn('uuid', $this->visitor_uuid)->pluck('id')->toArray();

            $this->merge([
                'visitor_id' => $visitor,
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
            'visitor_id' => 'nullable|array',
            'visitor_id.*' => 'nullable|exists:visitors,id',
            'employee_visited_id' => 'nullable|exists:employees,id',
            'badge_id' => 'nullable|exists:badges,id',
            'purpose' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'checkin_time' => 'nullable',
            'checkout_time' => 'nullable|after_or_equal:checkin_time',
            'status' => 'nullable',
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