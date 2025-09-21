<?php

namespace Modules\MailManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTreatmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'comment' => 'required|string|min:10',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:pdf,docx,doc,jpg,jpeg,png|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'comment.required' => 'Le commentaire est obligatoire.',
            'comment.min' => 'Le commentaire doit contenir au moins 10 caractères.',
            'attachments.*.file' => 'Le fichier doit être un fichier valide.',
            'attachments.*.mimes' => 'Le fichier doit être un fichier PDF, DOCX, DOC, JPG, JPEG ou PNG.',
            'attachments.*.max' => 'Le fichier ne peut pas excéder 10MB.',
        ];
    }
}