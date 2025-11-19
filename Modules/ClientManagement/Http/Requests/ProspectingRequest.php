<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProspectingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prospect_date' => 'required',
            'client_type' => 'required|string|max:40',
            'company_name' => 'required|string|max:255',
            'company_ifu' => 'nullable|string|max:30',
            'company_phone' => 'required|string|max:20',
            'company_email' => 'required|email|max:100',
            'company_address' => 'required|string|max:255',
            'activity_sector' => 'required|string|max:255',
            'representative_last_name' => 'required|string|max:30',
            'representative_first_name' => 'required|string|max:50',
            'representative_phone' => 'required|string|max:20',
            'discussed_topics' => 'required|string',
            'conclusion' => 'required',
            'follow_up' => 'nullable',
            'follow_up_date' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'prospect_date.required' => 'La date de prospection est obligatoire',
            'client_type.required' => 'Le type de client est obligatoire.',
            'company_name.required' => 'Le nom de la compagnie est obligatoire.',
            'company_phone.required' => 'Le numéro de téléphone de la compagnie est obligatoire.',
            'company_email.required' => 'L\'adresse email de la compagnie est obligatoire.',
            'company_email.email' => 'L\'adresse email de la compagnie doit être une adresse valide.',
            'company_address.required' => 'L\'adresse de la compagnie est obligatoire.',
            'activity_sector.required' => 'Le secteur d\'activité est obligatoire.',
            'representative_last_name.required' => 'Le nom du représentant est obligatoire.',
            'representative_first_name.required' => 'Le prénom du représentant est obligatoire.',
            'representative_phone.required' => 'Le numéro de téléphone du représentant est obligatoire.',
            'discussed_topics.required' => 'Les sujets discutés sont obligatoires.',
            'conclusion.required' => 'La conclusion est obligatoire.',
        ];
    }
}
