<?php

namespace Modules\MailManagement\Http\Requests\MailComment;

use Illuminate\Foundation\Http\FormRequest;

class StoreMailCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        if ($this->has('parent_uuid')) {
            $parentModel = MailComment::where('uuid', $this->parent_uuid)->first();
            $this->merge([
                'parent_id' => $parentModel ? $parentModel->id : null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'comment' => 'required|string|min:2',
            // Permet de répondre à un autre commentaire
            'parent_id' => 'nullable|exists:mail_comments,id',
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