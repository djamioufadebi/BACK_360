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
        //On va faire sender_uuid ou recipient_uuid 
        if ($this->has('sender_uuid') || $this->has('recipient_uuid') || $this->has('assigne_to_uuid')) {
            // On récupère les IDs des contacts en fonction des UUIDs fournis
            $sender = $this->has('sender_uuid') ? Contact::where('uuid', $this->sender_uuid)->first()->id : null;
            $recipient = $this->has('recipient_uuid') ? Contact::where('uuid', $this->recipient_uuid)->first()->id : null;
            $assigne_to = $this->has('assigne_to_uuid') ? Employee::where('uuid', $this->assigne_to_uuid)->first()->id : null;

            $this->merge([
                'sender_id' => $sender,
                'recipient_id' => $recipient,
                'assigne_to_id' => $assigne_to,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'subject' => 'required|string',
            'reference_code' => 'nullable|string',
            'mail_type' => 'required|string|in:outgoing,incoming',
            'priority' => 'required|string',
            'confidentiality' => 'nullable|string',
            'sender_id' => 'nullable|exists:contacts,id',
            'recipient_id' => 'nullable|exists:contacts,id',
            'date_sent' => 'nullable',
            'date_received' => 'nullable',
            'content' => 'required|string',
            'attachments' => 'nullable|array',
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
            'priority.required' => 'La Priorité est obligatoire.',
            'priority.in' => 'La Priorité doit être low, medium ou high.',
            'confidentiality.required' => 'La Confidentialité est obligatoire.',
            'confidentiality.in' => 'La Confidentialité doit être public ou confidential.',
            'content.required' => 'Le Contenu est obligatoire.',
            'attachments.required' => 'Le Attachments est obligatoire.',
            'assigne_to_id.exists' => 'L\'assigné à est obligatoire.',
            'assigne_to_id.required_if' => 'L\'assigné à est obligatoire si la courrier est confidentiel.',
        ];
    }


}
