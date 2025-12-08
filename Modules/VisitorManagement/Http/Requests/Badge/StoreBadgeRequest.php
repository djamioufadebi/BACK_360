<?php

namespace Modules\VisitorManagement\Http\Requests\Badge;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Enums\BadgeStatus;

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
                'visit_id' => $visit ? $visit->id : null,
            ]);
        }

        // AJOUT : Définir la valeur par défaut pour 'status'
        if (!$this->has('status')) {
            $this->merge([
                'status' => BadgeStatus::ACTIVE,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'visit_id' => 'nullable|exists:visits,id',
            'badge_code' => 'required|string|unique:badges,badge_code',
            'description' => 'nullable|string',
            'is_active' => 'nullable',
            'issued_at' => ['nullable', ],
            'expired_at' => ['nullable', 'after_or_equal:today'],
            'status' => [
                'nullable',
                Rule::in(array_column(BadgeStatus::cases(), 'value')),
            ],
        ];
    }

    public function messages()
    {
        return [
            'badge_code.unique' => 'Le code du badge existe déjà.',
            'expired_at.after_or_equal' => 'La date d\'expiration doit être supérieure ou égale à aujourd\'hui.',
        ];
    }
}