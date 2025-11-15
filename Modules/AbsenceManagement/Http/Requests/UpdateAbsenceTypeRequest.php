<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAbsenceTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
         $type = $this->route('type');
        $ignore_id = $type ? $type->id : null;
        return [
            'name'  => ['sometimes'],
            'code'  => ['sometimes', Rule::unique('absence_types')->ignore($ignore_id)],
            'description' => ['nullable'],
            'requires_manager_approval' => ['sometimes','boolean'],
            'requires_hr_approval'      => ['sometimes','boolean'],
            'requires_replacement'      => ['sometimes','boolean'],
            'justification_policy'      => ['sometimes','in:none,optional,required,required_after_h'],
            'justification_threshold_hours' => ['nullable','integer','min:0'],
            'affects_leave_balance' => ['sometimes','boolean'],
            'allow_fraction'        => ['sometimes','boolean'],
            'exclude_weekends'      => ['sometimes','boolean'],
            'exclude_holidays'      => ['sometimes','boolean'],
            'justify_required'            => ['sometimes','boolean'],
            'default_duration_days' => ['nullable','integer','min:1'],
            'max_days_per_request'  => ['nullable','integer','min:1'],
            'max_days_per_year'     => ['nullable','integer','min:1'],
            'is_active'             => ['sometimes','boolean'],
            'metadata'              => ['nullable','array'],
            'attachments_natures'   => ['nullable','array'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'code.required' => 'Le code est obligatoire.',
            'code.unique' => 'Le code doit être unique.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'requires_manager_approval.boolean' => 'La validation par le manager doit être un booléen.',
            'requires_hr_approval.boolean' => 'La validation par le HR doit être un booléen.',
            'requires_replacement.boolean' => 'La validation par le HR doit être un booléen.',
            'justification_policy.in' => 'La politique de justification doit être une des valeurs suivantes : none, optional, required, required_after_h.',
            'justification_threshold_hours.min' => 'Le seuil de justification doit être supérieur ou égal à 0.',
            'affects_leave_balance.boolean' => 'La modification du solde de congé doit être un booléen.',
            'allow_fraction.boolean' => 'La fractionnement est obligatoire.',
            'exclude_weekends.boolean' => 'L\'exclusion des week-ends doit être un booléen.',
            'exclude_holidays.boolean' => 'L\'exclusion des jours fériés doit être un booléen.',
            'default_duration_days.integer' => 'La durée par défaut doit être un entier.',
            'default_duration_days.min' => 'La durée par défaut doit être supérieure ou égale à 1.',
            'max_days_per_request.integer' => 'Le nombre maximum de jours par demande doit être un entier.',
            'max_days_per_request.min' => 'Le nombre maximum de jours par demande doit être supérieur ou égal à 1.',
            'max_days_per_year.integer' => 'Le nombre maximum de jours par année doit être un entier.',
            'max_days_per_year.min' => 'Le nombre maximum de jours par année doit être supérieur ou égal à 1.',
            'is_active.boolean' => 'L\'activité doit être un booléen.',
            'metadata.array' => 'Les métadonnées doivent être un tableau.',

        ];
    }


}