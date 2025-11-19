<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AppointmentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {

        $this->merge([
            'generate_prospecting' => filter_var($this->generate_prospecting, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules(): array
    {
        return [
            'generate_prospecting' => 'required|boolean',
            'prospect_date' => 'required_if:generate_prospecting,true',
            'client_type' => 'required_if:generate_prospecting,true|string|max:40',
            'company_name' => 'required_if:generate_prospecting,true|string|max:255',
            'company_ifu' => 'nullable|string|max:30',
            'company_phone' => 'required_if:generate_prospecting,true|string|max:20',
            'company_email' => 'required_if:generate_prospecting,true|email|max:100',
            'company_address' => 'required_if:generate_prospecting,true|string|max:255',
            'activity_sector' => 'required_if:generate_prospecting,true|string|max:255',
            'representative_last_name' => 'required_if:generate_prospecting,true|string|max:30',
            'representative_first_name' => 'required_if:generate_prospecting,true|string|max:50',
            'representative_phone' => 'required_if:generate_prospecting,true|string|max:20',
            'discussed_topics' => 'required_if:generate_prospecting,true|string',
            'conclusion' => 'required_if:generate_prospecting,true',
            'follow_up' => 'nullable',
            'follow_up_date' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'client_type.required_if' => 'Le type de client est obligatoire.',
            'company_name.required_if' => 'Le nom de l\'entreprise est obligatoire.',
            'company_phone.required_if' => 'Le numéro de téléphone de l\'entreprise est obligatoire.',
            'company_email.required_if' => 'L\'adresse email de l\'entreprise est obligatoire.',
            'company_email.email' => 'L\'adresse email de l\'entreprise doit être une adresse valide.',
            'company_address.required_if' => 'L\'adresse de l\'entreprise est obligatoire.',
            'activity_sector.required_if' => 'Le secteur d\'activité est obligatoire.',
            'representative_last_name.required_if' => 'Le nom du représentant est obligatoire.',
            'representative_first_name.required_if' => 'Le prénom du représentant est obligatoire.',
            'representative_phone.required_if' => 'Le numéro de téléphone du représentant est obligatoire.',
            'discussed_topics.required_if' => 'Les sujets discutés sont obligatoires.',
            'conclusion.required_if' => 'La conclusion est obligatoire.'
        ];
    }
}
