<?php

namespace Modules\TaskManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'due_on' => 'nullable',
            'assignee_id' => 'nullable|exists:users,id',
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
            'assignee_id.exists' => 'L\'assigné doit exister.',
            'parent_id.exists' => 'Le parent doit exister.',
            'is_completed.boolean' => 'Le statut doit être un booléen.',
            'priority.in' => 'La priorité doit être une valeur parmi : low, medium, high, urgent.',
            'order.integer' => 'L\'ordre doit être un entier.',
        ];
    }
}