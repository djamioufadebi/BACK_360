<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Modules\ClientManagement\Entities\Client;

class TestimonialRequest extends FormRequest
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
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|min:2|string',
            'last_name' => 'required|string|min:2|max:30',
            'first_name' => 'required|string|min:2|max:40',
            'enterprise' => 'nullable|string|min:2|max:80',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', 
        ];

    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre du témoignage est obligatoire.',
            'title.string' => 'Le titre doit être une chaîne de caractères.',
            'title.min' => 'Le titre doit avoir au moins :min caractères.',
            'title.max' => 'Le titre ne doit pas dépasser :max caractères.',

            'content.required' => 'Le message du témoignage est obligatoire.',
            'content.string' => 'Le message doit être une chaîne de caractères.',
            'content.min' => 'Le message doit avoir au moins :min caractères.',

            'last_name.required' => 'Le nom de famille est obligatoire.',
            'last_name.string' => 'Le nom de famille doit être une chaîne de caractères.',
            'last_name.min' => 'Le nom doit avoir au moins :min caractères.',
            'last_name.max' => 'Le nom de famille ne doit pas dépasser :max caractères.',
            
            'first_name.required' => 'Le prénom est obligatoire.',
            'first_name.string' => 'Le prénom doit être une chaîne de caractères.',
            'first_name.min' => 'Le prénom doit avoir au moins :min caractères.',
            'first_name.max' => 'Le prénom ne doit pas dépasser :max caractères.',
            
            'enterprise.string' => "Le nom de l'entreprise doit être une chaîne de caractères.",
            'first_name.min' => 'Le nom de l\'entreprise doit avoir au moins :min caractères.',
            'enterprise.max' => "Le nom de l'entreprise ne doit pas dépasser :max caractères.",

            'status.required' => 'Le statut de publication est obligatoire.',
            'status.boolean' => 'Le statut doit être une valeur booléenne (vrai ou faux).',

            'picture.image' => 'Le fichier doit être une image.',
            'picture.mimes' => 'Le format de l\'image doit être JPG, PNG, GIF, ou WebP.',
            'picture.max' => 'La taille de l\'image ne doit pas dépasser :max kilo-octets.',
        ];
    }
}
