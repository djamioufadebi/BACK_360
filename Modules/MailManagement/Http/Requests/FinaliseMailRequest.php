<?php

namespace Modules\MailManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FinaliseMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivery_document' => ['required','file','mimes:pdf,jpg,jpeg,png'],
            'delivery_document_ref'      => ['nullable','max:255'],
            'delivery_document_date'     => ['nullable','date'],
            'delivery_document_note'     => ['nullable','max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'delivery_document.required' => 'La décharge est requise.',
            'delivery_document.file'     => 'La décharge doit être un fichier.',
            'delivery_document.mimes'    => 'La décharge doit être un fichier PDF, JPG, JPEG ou PNG.',
            'delivery_document_ref.max'       => 'Le numéro de décharge ne peut pas excéder 255 caractères.',
            'delivery_document_date.date'     => 'La date de décharge doit être une date valide.',
            'delivery_document_note.max'          => 'Le commentaire ne peut pas excéder 500 caractères.',
        ];
    }

}