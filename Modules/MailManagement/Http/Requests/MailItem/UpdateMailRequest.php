<?php

namespace Modules\MailManagement\Http\Requests\MailItem;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;

class UpdateMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        // On vérifie si au moins un des UUIDs est présent
        if ($this->has('sender_uuid') || $this->has('recipient_uuid') || $this->has('assigne_to_uuid')) {
            
            // Pour l'expéditeur (sender)
            $senderModel = $this->has('sender_uuid') ? Contact::where('uuid', $this->sender_uuid)->first() : null;
            
            // Pour le destinataire (recipient)
            $recipientModel = $this->has('recipient_uuid') ? Contact::where('uuid', $this->recipient_uuid)->first() : null;

            // Pour l'agent assigné (assigne_to)
            $assigneeModel = $this->has('assigne_to_uuid') ? Employee::where('uuid', $this->assigne_to_uuid)->first() : null;

            // On fusionne les IDs seulement si les modèles ont été trouvés
            $this->merge([
                'sender_id' => $senderModel ? $senderModel->id : null,
                'recipient_id' => $recipientModel ? $recipientModel->id : null,
                'assigne_to_id' => $assigneeModel ? $assigneeModel->id : null,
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
            'sender_id' => 'nullable|exists:contacts,id',
            'recipient_id' => 'nullable|exists:contacts,id',
            'assigne_to_id' => 'nullable|exists:employees,id|required_if:confidentiality,confidential',
            'date_sent' => 'nullable',
            'date_received' => 'nullable',
            'content' => 'required|string',
            'attachments' => 'nullable',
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
            'assigne_to_id.required' => 'L\'assigné à est obligatoire.',
            'date_sent.required' => 'Le Date d\'envoi est obligatoire.',
            'date_received.required' => 'Le Date de réception est obligatoire.',
            'content.required' => 'Le Contenu est obligatoire.',
            'attachments.required' => 'Le Attachments est obligatoire.',
            'status.required' => 'Le Statut est obligatoire.',
            'deadline.required' => 'La Date limite est obligatoire.',
        ];
    }
}
