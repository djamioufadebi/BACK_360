<?php

namespace Modules\MailManagement\Http\Requests\MailItem;

use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;

class StoreMailRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        // On vérifie si au moins un des UUIDs est présent
        if ($this->has('sender_uuid') || $this->has('recipient_uuid')) {
            
            // Pour l'expéditeur (sender)
            $senderModel = $this->has('sender_uuid') ? Contact::where('uuid', $this->sender_uuid)->first() : null;
            
            // Pour le destinataire (recipient)
            $recipientModel = $this->has('recipient_uuid') ? Contact::where('uuid', $this->recipient_uuid)->first() : null;

            

            // On fusionne les IDs seulement si les modèles ont été trouvés
            $this->merge([
                'sender_id' => $senderModel ? $senderModel->id : null,
                'recipient_id' => $recipientModel ? $recipientModel->id : null,
                    
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'subject' => 'required|string',
            'reference_code' => 'nullable|string|unique:mail_items,reference_code',
            'mail_type' => 'required|string|in:outgoing,incoming',
            'priority' => 'required|string',
            'confidentiality' => 'nullable|string',
            'sender_id' => 'nullable|exists:contacts,id',
            'recipient_id' => 'nullable|exists:contacts,id',
            'mail_date' => 'nullable',
            'date_sent' => 'nullable',
            'date_received' => 'nullable',
            'content' => 'required|string',
            'attachments' => 'nullable',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'subject.required' => 'Le Sujet est obligatoire.',
            'mail_type.required' => 'Le Type de Courriel est obligatoire.',
            'mail_type.in' => 'Le Type de Courriel doit être entrant ou sortant.',
            'reference_code.unique' => 'Ce Code de Référence est déjà utilisé.',
            'priority.required' => 'La Priorité est obligatoire.',
            'priority.in' => 'La Priorité doit être low, medium ou high.',
            'confidentiality.required' => 'La Confidentialité est obligatoire.',
            'confidentiality.in' => 'La Confidentialité doit être official ou confidential.',
            'content.required' => 'Le Contenu est obligatoire.',
            'sender_id.exists' => 'L\'expéditeur est obligatoire.',
            'recipient_id.exists' => 'Le destinataire est obligatoire.',
            'attachments.required' => 'Le Attachments est obligatoire.',
        ];
    }

}
