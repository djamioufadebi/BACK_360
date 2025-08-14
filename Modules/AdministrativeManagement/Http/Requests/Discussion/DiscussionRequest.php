<?php

namespace Modules\AdministrativeManagement\Http\Requests\Discussion;

use Illuminate\Foundation\Http\FormRequest;

class DiscussionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            //ajouter des validations de fichiers
            'content' => ['required', 'string', 'max:1000'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['string', 'max:255', 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf,docx', 'max:2048'],
        ];
    }

    public function messages()
    {
        return [
            'content.required' => 'Le contenu du message est requis.',
            'attachments.*.mimes' => 'Les fichiers joints doivent être de type : jpg, jpeg, png, pdf, docx.',
            'attachments.*.max' => 'La taille d\'une pièce jointe ne doit pas dépasser 2 Mo.',

        ];
    }
}
