<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Modules\ClientManagement\Entities\Client;
use Modules\ClientManagement\Entities\Segment;
use Modules\MailManagement\Entities\Contact;

class MessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $segment_id = null;
        if (!empty($this->input('segment_uuid'))) {
            $segment = Segment::where('uuid', $this->input('segment_uuid'))->first();
            if (!$segment) {
                throw new ModelNotFoundException("Segment non trouvé");
            }
            $segment_id = $segment->id;
        }

        $recipients = $this->input('recipients');
        if (is_array($recipients)) {
            $recipient_uuids = array_unique(array_filter($recipients));
            if (!empty($recipient_uuids)) {
                $clients = Contact::whereIn('uuid', $recipient_uuids)->get(['id', 'uuid']);
                if ($clients->count() !== count($recipient_uuids)) {
                    $found_uuids = $clients->pluck('uuid')->toArray();
                    $missing_uuids = array_diff($recipient_uuids, $found_uuids);
                    throw new ModelNotFoundException("Certains destinataires n'ont pas été trouvés : " . implode(', ', $missing_uuids));
                }
                $transformed_recipients = $clients->pluck('id')->toArray();
                $this->merge([
                    'recipients' => $transformed_recipients
                ]);
            } else {
                $this->merge([
                    'recipients' => []
                ]);
            }
        }

        $this->merge([
            'segment_id' => $segment_id,
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'object' => 'required|string|max:255',
            'content' => 'required|string',
            'recipients' => 'nullable|array',
            'recipients.*' => 'exists:contacts,id',
            'segment_id' => 'nullable|integer|exists:segments,id',
            'attachments' => 'nullable',
            'attachments.*' => 'file|mimes:pdf,doc,docx,jpeg,png',
        ];
        return $rules;
    }

    public function withValidator($validator)
    {
        if ($this->isMethod('post')) {
            $validator->after(function ($validator) {
                if (empty($this->input('recipients')) && empty($this->input('segment_id'))) {
                    $validator->errors()->add('recipients', 'Veuillez spécifier une liste de destinataires ou un segment.');
                    $validator->errors()->add('segment_id', 'Veuillez spécifier une liste de destinataires ou un segment.');
                }
            });
        }
    }

    public function messages(): array
    {
        return [
            'object.required' => 'L\'objet du message est obligatoire.',
            'content.required' => 'Le contenu du message est obligatoire.',
            'attachments.*.mimes' => 'Le fichier doit être au format PDF, Word, JPEG ou PNG.',
        ];
    }
}
