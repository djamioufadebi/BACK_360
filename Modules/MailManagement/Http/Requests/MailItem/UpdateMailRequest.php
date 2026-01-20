<?php

namespace Modules\MailManagement\Http\Requests\MailItem;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailNature;
use Modules\MailManagement\Support\DocumentTypes;

class UpdateMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prépare les données pour la validation.
     * Convertit les UUIDs en IDs de manière sécurisée.
     */
    protected function prepareForValidation()
    {
        if ($this->has('sender_uuid')) {
            $senderModel = Contact::where('uuid', $this->sender_uuid)->first();
            $this->merge([
                'sender_id' => $senderModel ? $senderModel->id : null,
            ]);
        }

        if ($this->has('recipient_uuid')) {
            $recipientModel = Contact::where('uuid', $this->recipient_uuid)->first();
            $this->merge([
                'recipient_id' => $recipientModel ? $recipientModel->id : null,
            ]);
        }

        
        if ($this->has('mail_nature_uuid') ) {
            

            // On récupère le modèle
            $mailNatureModel = MailNature::where('uuid', $this->mail_nature_uuid)->first();

            // On fusionne les IDs seulement si les modèles ont été trouvés
            $this->merge([
                'mail_nature_id' => $mailNatureModel ? $mailNatureModel->id : null,
            ]);
        }

        if ($this->has('in_response_to_uuid')) {
            $inResponseToModel = MailItem::where('uuid', $this->in_response_to_uuid)->first();
            $this->merge([
                'in_response_to_mail_id' => $inResponseToModel ? $inResponseToModel->id : null,
            ]);
        }
    
    }

    public function rules(): array
    {
        $mail_item = $this->route('mail-item');
        $ignore_id = $mail_item ? $mail_item->id : null;
        return [
            'subject' => 'required|string',
            'reference_code' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('mail_items')->ignore($ignore_id),
            ],
            'mail_type' => 'required|string|in:outgoing,incoming',
            'priority' => 'nullable|string|in:normal,urgent,important,very_important,urgent_and_important',
            'confidentiality' => 'nullable|string|in:official,confidential',
            'sender_id' => 'nullable|exists:contacts,id|required_if:mail_type,incoming',
            'recipient_id' => 'nullable|exists:contacts,id|required_if:mail_type,outgoing',
            'mail_nature_id' => 'nullable|exists:mail_natures,id',
            'in_response_to_mail_id' => 'nullable|exists:mail_items,id',
            'date_sent' => 'nullable',
            'mail_date' => 'nullable',
            'date_received' => 'nullable',
            'content' => 'nullable|string',
            'attachments' => 'nullable',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx|max:50240',
            'status' => 'nullable|string',
            'deadline' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [    
            'subject.required' => 'Le Sujet est obligatoire.',
            'reference_code.required' => 'Le Code de Référence est obligatoire.',
            'reference_code.unique' => 'Ce Code de Référence est déjà utilisé.',
            'mail_type.required' => 'Le Type de Courriel est obligatoire.',
            'mail_type.in' => 'Le Type de Courriel doit être entrant ou sortant.',
            'priority.required' => 'La Priorité est obligatoire.',
            'confidentiality.required' => 'La Confidentialité est obligatoire.',
            'sender_id.required' => 'Le expéditeur est obligatoire.',
            'recipient_id.required' => 'Le destinataire est obligatoire.',
            'mail_nature_id.required' => 'La Nature du Courriel est obligatoire.',
            'sender_id.required_if'  => 'L\'expéditeur est obligatoire si c\'est courrier arrivé',
            'recipient_id.required_if'  => 'Le destinateur est obligatoire si c\'est courrier départ',
            'date_sent.required' => 'Le Date d\'envoi est obligatoire.',
            'date_received.required' => 'Le Date de réception est obligatoire.',
            'priority.in' => 'La Priorité doit être normal, urgent, important, très important ou urgent et important.',
            'confidentiality.in' => 'La Confidentialité doit être officielle ou confidentielle.',
            'in_response_to_mail_id.exists' => 'Le Courriel auquel on répond est obligatoire.',
        ];
    }
}
