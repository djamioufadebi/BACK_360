<?php

namespace Modules\MailManagement\Http\Requests\MailItem;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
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
            'reference_code' => 'nullable|string|unique:mail_items,reference_code|required_if:confidentiality,official',
            'mail_type' => 'required|string|in:outgoing,incoming',
            'priority' => 'required|string',
            'confidentiality' => 'nullable|string',
            'sender_id' => 'nullable|exists:contacts,id|required_if:mail_type,incoming',
            'recipient_id' => 'nullable|exists:contacts,id|required_if:mail_type,outgoing',
            'mail_date' => 'nullable',
            'date_sent' => 'nullable',
            'date_received' => 'nullable',
            'content' => 'required|string',
            'attachments' => 'nullable',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'assigne_to_id' => 'nullable|exists:employees,id|required_if:confidentiality,confidential',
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
            'reference_code.required_if' => 'Le Code de Référence est obligatoire si la courrier est officielle.',
            'content.required' => 'Le Contenu est obligatoire.',
            'sender_id.required_if' => 'L\'expéditeur est obligatoire si le type de courriel est entrant.',
            'recipient_id.required_if' => 'Le destinataire est obligatoire si le type de courriel est sortant.',
            'attachments.required' => 'Le Attachments est obligatoire.',
            'assigne_to_id.exists' => 'L\'assigné à est obligatoire.',
            'assigne_to_id.required_if' => 'L\'assigné à est obligatoire si la courrier est confidentiel.',
        ];
    }

}
