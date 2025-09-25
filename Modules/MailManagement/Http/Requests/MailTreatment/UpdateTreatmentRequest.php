<?php

namespace Modules\MailManagement\Http\Requests\MailTreatment;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTreatmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'comment' => 'required|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:pdf,docx,doc,jpg,jpeg,png|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'comment.required' => 'Le commentaire est obligatoire.',
            'attachments.*.file' => 'Le fichier doit être un fichier valide.',
            'attachments.*.mimes' => 'Le fichier doit être un fichier PDF, DOCX, DOC, JPG, JPEG ou PNG.',
            'attachments.*.max' => 'Le fichier ne peut pas excéder 10MB.',
        ];
    }
}