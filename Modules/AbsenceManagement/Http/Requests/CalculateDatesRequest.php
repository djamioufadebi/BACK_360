<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Modules\AbsenceManagement\Entities\AbsenceType;

class CalculateDatesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        if ($this->filled('absence_type_uuid')) {
            $type = AbsenceType::where('uuid', $this->input('absence_type_uuid'))->first();
            $this->merge(['absence_type_id' => $type?->id]);
        }
    }

    public function rules(): array
    {
        return [
            'start_date'      => ['required', 'date'],
            'requested_days'  => ['required', 'integer', 'min:1', 'max:365'],
            'absence_type_id' => ['required', 'exists:absence_types,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.required'      => 'La date de début est obligatoire.',
            'start_date.date'          => 'La date de début doit être au format AAAA-MM-JJ.',
            'requested_days.required'  => 'Le nombre de jours est obligatoire.',
            'requested_days.integer'   => 'Le nombre de jours doit être un entier.',
            'requested_days.min'       => 'Le nombre de jours doit être au moins 1.',
            'requested_days.max'       => 'Le nombre de jours doit être au maximum 365.',
            'absence_type_id.required' => 'Le type d\'absence est obligatoire.',
            'absence_type_id.exists'   => 'Le type d\'absence n\'existe pas.',
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $type = AbsenceType::find($this->absence_type_id);
            //si le type d'absence a un max_days_per_request et que le nombre de jours est supérieur, on ajoute une erreur
            if ($type && $type->max_days_per_request && $this->requested_days > $type->max_days_per_request) {
                $validator->errors()->add('requested_days', 'Le nombre de jours dépasse le maximum autorisé.');
            }
        });
    }
}
