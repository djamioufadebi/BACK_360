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
            // Décharge (scan/photo du reçu) – obligatoire
            'document' => ['required','file','mimes:pdf,jpg,jpeg,png','max:10240'],

            // Métadonnées optionnelles
            'ack_ref'      => ['nullable','string','max:255'],   // N° de décharge ou référence de remise
            'ack_date'     => ['nullable','date'],               // Date de décharge si différente de now()
            'note'         => ['nullable','string','max:500'],   // Commentaire court
        ];
    }

    public function messages(): array
    {
        return [
            'document.required' => 'La décharge est requise.',
            'document.file'     => 'La décharge doit être un fichier.',
            'document.mimes'    => 'La décharge doit être un fichier PDF, JPG, JPEG ou PNG.',
            'document.max'      => 'La décharge ne peut pas excéder 10 Mo.',
            'ack_ref.max'       => 'Le numéro de décharge ne peut pas excéder 255 caractères.',
            'ack_date.date'     => 'La date de décharge doit être une date valide.',
            'note.max'          => 'Le commentaire ne peut pas excéder 500 caractères.',
        ];
    }

    public function attributes(): array
    {
        return [
            'document' => 'Document',
            'ack_ref'  => 'N° de décharge',
            'ack_date' => 'Date de décharge',
            'note'     => 'Commentaire',
        ];
    }
}