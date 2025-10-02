<?php

namespace Modules\VisitorManagement\Http\Requests\Badge;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Enums\BadgeStatus;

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
                'visit_id' => $visit ? $visit->id : null,
            ]);
        }

        // AJOUT : Définir la valeur par défaut pour 'status'
        if (!$this->has('status')) {
            $badge = $this->route('badge');
            $this->merge([
                'status' => $badge->status,
            ]);
        }
    }

    public function rules(): array
    {
        $badge = $this->route('badge');
        $ignore_id = $badge ? $badge->id : null;
        return [
            'badge_code' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('badges')->ignore($ignore_id),
            ],
            'status' => [
                'nullable',
                Rule::in(array_column(BadgeStatus::cases(), 'value')),
            ],
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'issued_at' => ['nullable', ],
            'expired_at' => ['nullable', 'after_or_equal:issued_at'],
            'visit_id' => 'nullable|exists:visits,id',
        ];
    }

    public function messages()
    {
        return [
            'badge_code.unique' => 'Ce code de badge existe déjà.',
            'issued_at.after_or_equal' => 'La date de délivrance doit être antérieure ou égale à la date d\'expiration.',
            'expired_at.after_or_equal' => 'La date d\'expiration doit être antérieure ou égale à la date de délivrance.',
        ];
    }
}