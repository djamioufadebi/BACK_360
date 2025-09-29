<?php

namespace Modules\MailManagement\Http\Requests\Contact;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'function' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'type' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Le nom complet est requis.',
            'type.required' => 'Le type est requis.',
            'function.required' => 'La fonction est requise.',
            'organization.required' => 'L\'organisation est requise.',
            'phone.required' => 'Le téléphone est requis.',
            'email.required' => 'L\'email est requis.',
            'address.required' => 'L\'adresse est requise.',
            'city.required' => 'La ville est requise.',
            'country.required' => 'Le pays est requis.',
            'notes.required' => 'Les notes sont requises.',
            ];
    }
}
