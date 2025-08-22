<?php

namespace Modules\AdministrativeManagement\Http\Requests\MailItem;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMailItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject' => 'required|string',
            'reference_code' => 'required|string',
            'mail_type' => 'required|string',
            'priority' => 'required|string',
            'confidentiality' => 'required|string',
            'sender_id' => 'required|integer',
            'recipient_id' => 'required|integer',
            'date_sent' => 'required|date',
            'date_received' => 'required|date',
            'content' => 'required|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'assigned_to' => 'nullable|integer',
            'status' => 'nullable|string',
            'deadline' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'subject.required' => 'Le champ Sujet est obligatoire.',
            'reference_code.required' => 'Le champ Code de Référence est obligatoire.',
            'mail_type.required' => 'Le champ Type de Courriel est obligatoire.',
            'priority.required' => 'Le champ Priorité est obligatoire.',
            'confidentiality.required' => 'Le champ Confidentialité est obligatoire.',
            'sender_id.required' => 'Le champ Envoyé par est obligatoire.',
            'recipient_id.required' => 'Le champ Reçu par est obligatoire.',
            'date_sent.required' => 'Le champ Date d\'envoi est obligatoire.',
            'date_received.required' => 'Le champ Date de réception est obligatoire.',
            'content.required' => 'Le champ Contenu est obligatoire.',
            'attachments.required' => 'Le champ Attachments est obligatoire.',
            'assigned_to.required' => 'Le champ Attribué à est obligatoire.',
            'status.required' => 'Le champ Statut est obligatoire.',
            'deadline.required' => 'Le champ Date limite est obligatoire.',
        ];
    }
}
