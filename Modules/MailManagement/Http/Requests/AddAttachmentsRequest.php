<?php

namespace Modules\MailManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddAttachmentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'attachment_type_name' => 'nullable|string',
            'attachment_type' => 'nullable|string',
            'attachments' => 'required|array',
            'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:50240',
        ];
    }

    public function messages(): array
    {
        return [
            'attachment_type_name.required' => 'Le nom du type de pièce jointe est obligatoire.',
            'attachment_type_uuid.required' => 'Le UUID du type de pièce jointe est obligatoire.',
            'attachments.required' => 'Au moins une pièce jointe est requise.',
            'attachments.*.required' => 'Une pièce jointe est requise.',
            'attachments.*.file' => 'Le fichier doit être un fichier.',
            'attachments.*.mimes' => 'Le fichier doit être un PDF, JPG, JPEG ou PNG.',
            'attachments.*.max' => 'Le fichier ne peut pas excéder 50 Mo.',
        ];
    }

}