<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAbsenceTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'  => ['required'],
            'code'  => ['required','unique:absence_types,code'],
            'description' => ['nullable'],
            'requires_manager_approval' => ['boolean'],
            'requires_replacement' => ['boolean'],
            'requires_hr_approval'      => ['boolean'],
            'justification_policy'      => ['nullable','in:none,optional,required,required_after_h'],
            'justification_threshold_hours' => ['nullable','min:0'],
            'affects_leave_balance' => ['boolean'],
            'allow_fraction'        => ['boolean'],
            'exclude_weekends'      => ['boolean'],
            'exclude_holidays'      => ['boolean'],
            'justify_required'            => ['boolean'],
            //minimum 1 day
            'default_duration_days' => ['nullable','min:1'],
            //minimum 1 day
            'max_days_per_request'  => ['nullable','min:1' ],
            //minimum 1 day
            'max_days_per_year'     => ['nullable','min:1'],
            'is_active'             => ['boolean'],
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
            'requires_replacement.boolean' => 'La validation par le HR doit être un booléen.',
            'requires_hr_approval.boolean' => 'La validation par le HR doit être un booléen.',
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