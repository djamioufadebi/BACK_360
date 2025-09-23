<?php

namespace Modules\VisitorManagement\Http\Requests;

use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Entities\AccessZone;
use Illuminate\Foundation\Http\FormRequest;

class StoreAccessLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        //On va faire visit_uuid -> visit_id et zone_uuid -> zone_id
        if ($this->has('visit_uuid') && $this->has('zone_uuid')) {
            // On récupère l'ID de la visite en fonction de l'UUID fourni
            $visit = Visit::where('uuid', $this->visit_uuid)->first();
            $zone = AccessZone::where('uuid', $this->zone_uuid)->first();

            $this->merge([
                'visit_id' => $visit->id,
                'zone_id' => $zone->id,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'visit_id' => 'required|exists:visits,id',
            'zone_id' => 'required|exists:access_zones,id',
            'accessed_at' => 'nullable|date',
            'authorized_by' => 'nullable|exists:users,id',
        ];
    }

    public function messages()
    {
        return [
            'visit_id.required' => 'La visite est obligatoire',
            'zone_id.required' => 'La zone est obligatoire',
            'accessed_at.date' => 'La date d\'accès doit être une date',
            'authorized_by.exists' => 'L\'utilisateur autorisant n\'existe pas',
        ];  
    }
}