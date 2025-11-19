<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UpdateClientFromAdmin extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'status' => filter_var($this->status, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules(): array
    {
        $client = $this->route('client');
        $ignore_id = $client ? $client->id : null;
        return [
            'last_name' => 'required|string|max:30',
            'first_name' => 'required|string|max:50',
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:100',
                Rule::unique('clients', 'email')->ignore($ignore_id),
            ],
            'phone1' => 'required|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'type_client' => ['required', Rule::in(['STANDARD', 'PARTNER'])],
            'ifu' => 'nullable|string|max:20',
            'rccm' => 'nullable|string|max:25',
            'country' => 'nullable|string|max:5',
            'social_reason' => 'nullable|string|max:50',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category' => 'required|string',
            'status' => 'nullable|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'last_name.required' => 'Le nom est obligatoire.',
            'last_name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'last_name.max' => 'Le nom doit contenir au plus 30 caractères.',
            'last_name.string' => 'Le nom doit être une chaine de caractères.',
            'first_name.required' => 'Le prénom est obligatoire.',
            'first_name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'first_name.max' => 'Le nom doit contenir au plus 30 caractères.',
            'first_name.string' => 'Le prénom doit être une chaine de caractères.',
            'phone1.required' => 'Le numéro de téléphone principal est obligatoire.',
            'phone1.min' => 'Le numéro de téléphone doit contenir au moins 10 caractères.',
            'phone1.max' => 'Le numéro de téléphone doit contenir au plus 20 caractères.',
            'phone2.min' => 'Le numéro de téléphone doit contenir au moins 10 caractères.',
            'phone2.max' => 'Le numéro de téléphone doit contenir au plus 20 caractères.',
            'email.required' => 'Adresse mail obligatoire.',
            'email.email' => 'L\'adresse mail doit être valide.',
            'email.unique' => 'L\'adresse mail est déjà utilisée.',
            'type_client.required' => 'Le type de client obligatoire.',
            'type_client.in' => 'Le type de client doit être soit STANDARD, soit PARTNER.',
            'category.required' => 'Précisez si le client est une personne physique ou une personne morale.',
        ];
    }
}