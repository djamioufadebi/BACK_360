<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Modules\ClientManagement\Entities\Prospecting;

class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $prospecting_id = null;
        if (!empty($this->input('prospecting_uuid'))) {
            $prospecting = Prospecting::where('uuid', $this->input('prospecting_uuid'))->first();
            if (!$prospecting) {
                throw new ModelNotFoundException("Prospection non trouvée");
            }
            $prospecting_id = $prospecting->id;
        }

        $this->merge([
            'prospecting_id' => $prospecting_id
        ]);
    }

    public function rules(): array
    {
        return [
            'appointment_date' => 'required',
            'place' => 'required|min:2|max:255',
            'subject' => 'required|min:2|max:255',
            'prospecting_id' => 'nullable|integer|exists:prospectings,id',
        ];
    }

    public function messages(): array
    {
        return [
            'appointment_date.required' => 'La date du rendez-vous est obligatoire.',
            'place.required' => 'Le lieu est obligatoire.',
            'place.min' => 'Le lieu doit contenir au moins 2 caractères',
            'place.max' => 'Le lieu doit contenir au plus 255 caractères',
            'subject.required' => 'L\'objet est obligatoire.',
            'subject.min' => 'L\'objet doit contenir au moins 2 caractères',
            'subject.max' => 'L\'objet doit contenir au plus 255 caractères',
            'prospecting_id.exists' => 'L\'identifiant de prospection sélectionné est invalide.',
        ];
    }
}
