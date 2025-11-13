<?php

namespace Modules\MailManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddAttachmentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'groups' => 'required|array|min:1',
            'groups.*.attachment_type'       => 'nullable|string|max:50',
            'groups.*.attachment_type_name'  => 'nullable|string|max:100',
            'groups.*.attachment'            => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:51200',
        ];
    }

    public function messages(): array
    {
        return [
            'groups.required' => 'Au moins un groupe de pièces jointes est requis.',
            'groups.*.attachment_type.required' => 'Le type technique est obligatoire.',
            'groups.*.attachment_type_name.required' => 'Le nom de la pièce est obligatoire.',
            'groups.*.attachment.required' => 'Au moins un fichier est requis.',
            'groups.*.attachment.mimes' => 'Format accepté : PDF, JPG, PNG, DOC, DOCX.',
            'groups.*.attachment.max' => 'Fichier trop volumineux (max 50 Mo).',
        ];
    }
}