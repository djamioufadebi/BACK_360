<?php

namespace Modules\TaskManagement\Http\Requests;

use App\Models\User;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Foundation\Http\FormRequest;
use Modules\TaskManagement\Entities\Section;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $parent_uuid_from_request = $this->input('parent_uuid');
        $assignee_uuid_from_request = $this->input('assignee_uuid');
        $section_uuid_from_request = $this->input('section_uuid');

        // Seulement si parent_id est fourni et est une chaîne (potentiellement un UUID)
        if ($parent_uuid_from_request !== null && is_string($parent_uuid_from_request)) {

            $task = Task::where('uuid', $parent_uuid_from_request)->first();
            
            if ($task) {
                // Si le département est trouvée
                $this->merge([
                    'parent_id' => $task->id,
                ]);
            } else {
                // Si l'UUID n'existe pas dans la base de données,
                $this->merge([
                    'parent_id' => 0,
                ]);
            }
        }

        // Seulement si assignee_id est fourni et est une chaîne (potentiellement un UUID)
        if ($assignee_uuid_from_request !== null && is_string($assignee_uuid_from_request)) {

            $user = User::where('uuid', $assignee_uuid_from_request)->first();
            
            if ($user) {
                // Si le département est trouvée
                $this->merge([
                    'assignee_id' => $user->id,
                ]);
            } else {
                // Si l'UUID n'existe pas dans la base de données,
                $this->merge([
                    'assignee_id' => 0,
                ]);
            }
        }      

        // Seulement si section_id est fourni et est une chaîne (potentiellement un UUID)
        if ($section_uuid_from_request !== null && is_string($section_uuid_from_request)) {

            $section = Section::where('uuid', $section_uuid_from_request)->first();
            
            if ($section) {
                // Si le département est trouvée
                $this->merge([
                    'section_id' => $section->id,
                ]);
            } else {
                // Si l'UUID n'existe pas dans la base de données,
                $this->merge([
                    'section_id' => 0,
                ]);
            }
        }      
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'due_on' => 'nullable',
            'assignee_id' => 'nullable|exists:users,id',
            'parent_id' => 'nullable|exists:tasks,id',
            'section_id' => 'nullable|exists:sections,id',
            'is_completed' => 'nullable|boolean',
            'completed_at' => 'nullable',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'order' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la tâche est obligatoire.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'assignee_id.exists' => 'L\'assigné doit exister.',
            'parent_id.exists' => 'Le parent doit exister.',
            'section_id.exists' => 'La section doit exister.',
            'is_completed.boolean' => 'Le statut doit être un booléen.',
            'priority.in' => 'La priorité doit être une valeur parmi : low, medium, high, urgent.',
            'order.integer' => 'L\'ordre doit être un entier.',
        ];
    }
}