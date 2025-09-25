<?php

namespace Modules\MailManagement\Http\Requests\MailItem;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;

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
            $this->merge(['sender_id' => $senderModel ? $senderModel->id : null]);
        }

        if ($this->has('recipient_uuid')) {
            $recipientModel = Contact::where('uuid', $this->recipient_uuid)->first();
            $this->merge(['recipient_id' => $recipientModel ? $recipientModel->id : null]);
        }
        
        if ($this->has('assigne_to_uuid')) {
            $assigneeModel = Employee::where('uuid', $this->assigne_to_uuid)->first();
            $this->merge(['assigne_to_id' => $assigneeModel ? $assigneeModel->id : null]);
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
            'mail_type' => 'required|string',
            'priority' => 'nullable|string',
            'confidentiality' => 'nullable|string',
            'sender_id' => 'nullable|exists:contacts,id',
            'recipient_id' => 'nullable|exists:contacts,id',
            'assigne_to_id' => 'nullable|exists:employees,id|required_if:confidentiality,confidential',
            'date_sent' => 'nullable',
            'mail_date' => 'nullable',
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
            'reference_code.unique' => 'Ce Code de Référence est déjà utilisé.',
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
