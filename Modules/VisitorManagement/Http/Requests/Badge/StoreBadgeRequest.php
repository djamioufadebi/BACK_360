<?php

namespace Modules\VisitorManagement\Http\Requests\Badge;

use Illuminate\Foundation\Http\FormRequest;
use Modules\VisitorManagement\Entities\Visit;

class StoreBadgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    
    protected function prepareForValidation()
    {
        //On va faire visit_uuid 
        if ($this->has('visit_uuid')) {
            // On récupère l'ID de l'employé en fonction de l'UUID fourni
            $visit = Visit::where('uuid', $this->visit_uuid)->first();

            $this->merge([
                'visit_id' => $visit->id,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'badge_code' => 'required|string|unique:badges,badge_code',
            'name' => 'nullable|string',
            'visit_id' => 'required|exists:visits,id',
            'issued_at' => 'nullable',
            'status' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'visit_id.exists' => 'Le visiteur n\'existe pas.',
            'badge_code.unique' => 'Le code du badge existe déjà.',
        ];
    }
}