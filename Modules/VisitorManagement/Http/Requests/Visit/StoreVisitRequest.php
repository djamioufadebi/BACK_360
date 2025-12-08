<?php

namespace Modules\VisitorManagement\Http\Requests\Visit;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Entities\Visitor;
use Modules\VisitorManagement\Enums\VisitStatus;

class StoreVisitRequest extends FormRequest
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

        if ($this->has('visitor_uuid') && is_array($this->visitor_uuid)) {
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
                'badge_id' => $badge ? $badge->id : null
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'visitor_id' => 'required|array',
            'visitor_id.*' => 'required|exists:visitors,id',
            'employee_visited_id' => 'required|exists:employees,id',
            'badge_id' => 'nullable|exists:badges,id',
            'purpose' => 'required|string',
            'notes' => 'nullable|string',
            'checkin_time' => 'nullable',
            'checkout_time' => 'nullable|after_or_equal:checkin_time',
            'status' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'visitor_id.required' => 'Le visiteur est requis.',
            'visitor_id.exists' => 'Le visiteur n\'existe pas.',
            'employee_visited_id.required' => 'L\'employé visité est requis.',
            'employee_visited_id.exists' => 'L\'employé visité n\'existe pas.',
            'badge_id.exists' => 'Le badge n\'existe pas.',
            'purpose.required' => 'Le but de la visite est requis.',
            
            'notes.string' => 'Les notes doivent être une chaîne de caractères.',
            'checkin_time.after_or_equal' => 'La date d\'entrée doit être antérieure ou égale à la date de sortie.',
            'checkout_time.after_or_equal' => 'La date de sortie doit être antérieure ou égale à la date d\'entrée.',
        ];
    }
}