<?php

namespace Modules\TaskManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     * Ensure booleans have default values if not provided.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'report_type' => $this->report_type ?? 'detailed',
            'include_subtasks' => filter_var($this->include_subtasks ?? true, FILTER_VALIDATE_BOOLEAN),
            'include_comments' => filter_var($this->include_comments ?? false, FILTER_VALIDATE_BOOLEAN),
            'include_blocking_dependencies' => filter_var($this->include_blocking_dependencies ?? false, FILTER_VALIDATE_BOOLEAN),
            'sort_by' => $this->sort_by ?? 'created_at',
            'sort_direction' => $this->sort_direction ?? 'asc',
        ]);
    }

    public function rules(): array
    {
        return [
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'status' => ['nullable', 'array'],
            'status.*' => ['string', Rule::in(['pending', 'in_progress', 'completed', 'archived', 'cancelled'])], // Ajoutez 'cancelled' si applicable
            'assignee_ids' => ['nullable', 'array'],
            'assignee_ids.*' => ['integer', 'exists:users,id'],
            'creator_id' => ['nullable', 'integer', 'exists:users,id'],
            'planning_id' => ['nullable', 'integer', 'exists:task_plannings,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:task_tags,id'], // Assurez-vous que votre table de tags est 'task_tags'
            'priority' => ['nullable', 'array'],
            'priority.*' => ['string', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'report_type' => ['nullable', 'string', Rule::in(['summary', 'detailed'])],
            'include_subtasks' => ['nullable', 'boolean'],
            'include_comments' => ['nullable', 'boolean'],
            'include_blocking_dependencies' => ['nullable', 'boolean'],
            'sort_by' => ['nullable', 'string', Rule::in(['due_date', 'priority', 'created_at', 'name'])],
            'sort_direction' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
        ];
    }
}