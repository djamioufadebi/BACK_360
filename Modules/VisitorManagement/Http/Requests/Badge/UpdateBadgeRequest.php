<?php

namespace Modules\VisitorManagement\Http\Requests\Badge;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;
use Modules\VisitorManagement\Entities\Visit;

class UpdateBadgeRequest extends FormRequest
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
        
        $badge = $this->route('badge');
        $ignore_id = $badge ? $badge->id : null;
        return [
            'badge_code' => 'required|string|unique:badges,badge_code,' . ($ignore_id ?? 'NULL') . ',id',
            'status' => 'nullable',
            'issued_at' => 'nullable',
            'visit_id' => 'sometimes|exists:visits,id'
        ];
    }

    public function messages()
    {
        return [
            'badge_code.unique' => 'Ce code de badge existe déjà.',
            'visit_id.exists' => 'Le visiteur n\'existe pas.'
        ];
    }
}