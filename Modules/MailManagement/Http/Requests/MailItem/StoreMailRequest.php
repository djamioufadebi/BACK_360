<?php

namespace Modules\MailManagement\Http\Requests\MailItem;

use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailNature;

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

        if ($this->has('mail_nature_uuid')) {

            // On récupère le modèle
            $mailNatureModel = MailNature::where('uuid', $this->mail_nature_uuid)->first();

            // On fusionne les IDs seulement si les modèles ont été trouvés
            $this->merge([
                'mail_nature_id' => $mailNatureModel ? $mailNatureModel->id : null,
            ]);
        }

        // in_response_to_uuid
        if ($this->has('in_response_to_uuid')) {

            // On récupère le modèle
            $inResponseToModel = MailItem::where('uuid', $this->in_response_to_uuid)->first();

            // On fusionne les IDs seulement si les modèles ont été trouvés
            $this->merge([
                'in_response_to_mail_id' => $inResponseToModel ? $inResponseToModel->id : null,
            ]);
        }

    }

    public function rules(): array
    {
        return [
            'subject' => 'required|string',
            'reference_code' => 'nullable|string|unique:mail_items,reference_code',
            'mail_type' => 'required|string|in:outgoing,incoming',
            'priority' => 'nullable|string|in:normal,urgent,important,very_important,urgent_and_important',
            'confidentiality' => 'nullable|string|in:official,confidential',
            'sender_id' => 'nullable|exists:contacts,id|required_if:mail_type,incoming',
            'recipient_id' => 'nullable|exists:contacts,id|required_if:mail_type,outgoing',
            'mail_nature_id' => 'required|exists:mail_natures,id',
            'in_response_to_mail_id' => 'nullable|exists:mail_items,id',
            'mail_date' => 'nullable',
            'date_sent' => 'nullable',
            'date_received' => 'nullable',
            'content' => 'nullable|string',
            'attachments' => 'required',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx|max:50240',
        ];
    }

    public function messages(): array
    {
        return [
            'subject.required' => 'Le Sujet est obligatoire.',
            'mail_type.required' => 'Le Type de Courriel est obligatoire.',
            'mail_type.in' => 'Le Type de Courriel doit être entrant ou sortant.',
            'reference_code.unique' => 'Ce Code de Référence est déjà utilisé.',
            'priority.in' => 'La Priorité doit être normal, urgent, important, très important ou urgent et important.',
            'confidentiality.in' => 'La Confidentialité doit être officielle ou confidentielle.',
            'sender_id.exists' => 'L\'expéditeur choisi n\'existe pas ',
            'sender_id.required_if'  => 'L\'expéditeur est obligatoire si c\'est courrier arrivé',
            'recipient_id.required_if'  => 'Le destinateur est obligatoire si c\'est courrier départ',
            'recipient_id.exists' => 'Le destinataire est obligatoire.',
            'mail_nature_id.exists' => 'La Nature du Courriel est obligatoire.',
            'mail_nature_id.required' => 'La Nature du Courriel est obligatoire.',
            'in_response_to_mail_id.exists' => 'Le Courriel auquel on répond est obligatoire.',
            'attachments.required' => 'Un fichier est obligatoire.',
        ];
    }
}
