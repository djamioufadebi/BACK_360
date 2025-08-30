<?php

namespace Modules\MailManagement\Http\Requests\MailItem;

use Modules\MailManagement\Entities\Contact;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        //On va faire sender_uuid ou recipient_uuid 
        if ($this->has('sender_uuid') || $this->has('recipient_uuid')) {
            // On récupère les IDs des contacts en fonction des UUIDs fournis
            $sender = $this->has('sender_uuid') ? Contact::where('uuid', $this->sender_uuid)->first()->id : null;
            $recipient = $this->has('recipient_uuid') ? Contact::where('uuid', $this->recipient_uuid)->first()->id : null;

            $this->merge([
                'sender_id' => $sender,
                'recipient_id' => $recipient
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'subject' => 'required|string',
            'reference_code' => 'required|string',
            'mail_type' => 'required|string',
            'priority' => 'nullable|string',
            'confidentiality' => 'nullable|string',
            'sender_id' => 'nullable|integer',
            'recipient_id' => 'nullable|integer',
            'date_sent' => 'nullable',
            'date_received' => 'nullable',
            'content' => 'required|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'status' => 'nullable|string',
            'deadline' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'subject.required' => 'Le Sujet est obligatoire.',
            'reference_code.required' => 'Le Code de Référence est obligatoire.',
            'mail_type.required' => 'Le Type de Courriel est obligatoire.',
            'priority.required' => 'La Priorité est obligatoire.',
            'confidentiality.required' => 'La Confidentialité est obligatoire.',
            'sender_id.required' => 'Le expéditeur est obligatoire.',
            'recipient_id.required' => 'Le destinataire est obligatoire.',
            'date_sent.required' => 'Le Date d\'envoi est obligatoire.',
            'date_received.required' => 'Le Date de réception est obligatoire.',
            'content.required' => 'Le Contenu est obligatoire.',
            'attachments.required' => 'Le Attachments est obligatoire.',
            'status.required' => 'Le Statut est obligatoire.',
            'deadline.required' => 'La Date limite est obligatoire.',
        ];
    }
}
