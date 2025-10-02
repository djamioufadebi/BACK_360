<?php

namespace Modules\TaskManagement\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class AssigneeTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $assignee_uuid_from_request = $this->input('assignee_uuid');

         // Seulement si assignee_uuid est fourni et est une chaîne (potentiellement un UUID)
         if ($assignee_uuid_from_request !== null && is_string($assignee_uuid_from_request)) {

            $assignee = User::where('uuid', $assignee_uuid_from_request)->first();
            
          
                // Si le département est trouvée
                $this->merge([
                    'assignee_id' => $assignee->id,
                ]);
          
        }
    }

    public function rules(): array
    {
        return [
            'assignee_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'assignee_id.required' => 'L\'assigné est requis.',
            'assignee_id.exists' => 'L\'assigné n\'existe pas.',
        ];
    }
}