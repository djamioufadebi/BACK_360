<?php

namespace Modules\TaskManagement\Http\Requests;

use App\Models\User;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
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

        // Seulement si parent_id est fourni et est une chaîne (potentiellement un UUID)
        if ($parent_uuid_from_request !== null && is_string($parent_uuid_from_request)) {

            $task = Task::where('uuid', $parent_uuid_from_request)->first();

                // Si le département est trouvée
                $this->merge([
                    'parent_id' => $task->id ?? null,
                ]);

        }

        if ($this->has('assignee_uuids') && is_array($this->assignee_uuids)) {

            $employees = Employee::whereIn('uuid', $this->assignee_uuids)->get();

            $assignee_id = [];
            //foreach
            foreach ($employees as $employee) {

                $assignee_id[] = $employee->user->id;
            }

            $this->merge([
                'assignee_id' => $assignee_id,
            ]);

        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'start_on' => 'nullable',
            'due_on' => 'nullable',
            'due_date' => 'required',
            'weight' => 'nullable',
            'assignee_id' => 'required',
            'assignee_id.*' => 'exists:users,id',
            'parent_id' => 'nullable|exists:tasks,id',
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
            'assignee_id.*exists' => 'L\'assigné doit exister.',
            'parent_id.exists' => 'Le parent doit exister.',
            'is_completed.boolean' => 'Le statut doit être un booléen.',
            'priority.in' => 'La priorité doit être une valeur parmi : low, medium, high, urgent.',
            'order.integer' => 'L\'ordre doit être un entier.',
            'due_date.required' => 'La date d\'échéance est obligatoire.',
        ];
    }

}
