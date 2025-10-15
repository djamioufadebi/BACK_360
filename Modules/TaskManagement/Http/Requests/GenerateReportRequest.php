<?php

namespace Modules\TaskManagement\Http\Requests;

use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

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
             'period' => $this->period ?? 'custom',
            'report_type' => $this->report_type ?? 'detailed',
            'include_subtasks' => filter_var($this->include_subtasks ?? true, FILTER_VALIDATE_BOOLEAN),
            'include_comments' => filter_var($this->include_comments ?? false, FILTER_VALIDATE_BOOLEAN),
            'include_blocking_dependencies' => filter_var($this->include_blocking_dependencies ?? false, FILTER_VALIDATE_BOOLEAN),
            'sort_by' => $this->sort_by ?? 'created_at',
            'sort_direction' => $this->sort_direction ?? 'asc',
        ]);
    }

    // Nouvelle méthode pour définir les dates
    protected function setDatesFromPeriod()
    {
        $now = Carbon::now();
        $startDate = null;
        $endDate = null;

        switch ($this->period) {
            case 'weekly':
                $startDate = $now->copy()->startOfWeek(); // Début de la semaine courante
                $endDate = $now->copy()->endOfWeek();     // Fin de la semaine courante
                break;
            case 'monthly':
                $startDate = $now->copy()->startOfMonth(); // Début du mois courant
                $endDate = $now->copy()->endOfMonth();     // Fin du mois courant
                break;
            case 'quarterly': // Trimestriel
                $startDate = $now->copy()->startOfQuarter(); // Début du trimestre courant
                $endDate = $now->copy()->endOfQuarter();     // Fin du trimestre courant
                break;
            case 'yearly':
                $startDate = $now->copy()->startOfYear();  // Début de l'année courante
                $endDate = $now->copy()->endOfYear();      // Fin de l'année courante
                break;
            case 'custom':
            default:
                // Si 'custom' ou aucune période spécifiée, on utilise les dates fournies par l'utilisateur
                // Si non fournies, elles restent null et les rapports peuvent couvrir "tout" ou des plannings spécifiques.
                $startDate = $this->start_date ? Carbon::parse($this->start_date) : null;
                $endDate = $this->end_date ? Carbon::parse($this->end_date) : null;
                break;
        }

        // Si les dates ont été calculées, les formater et les fusionner
        if ($startDate) {
            $this->merge(['start_date' => $startDate->format('Y-m-d')]);
        }
        if ($endDate) {
            $this->merge(['end_date' => $endDate->format('Y-m-d')]);
        }
    }

    public function rules(): array
    {
        return [
            'period' => ['nullable', 'string', Rule::in(['daily', 'weekly', 'monthly', 'quarterly', 'yearly', 'custom'])],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'status' => ['nullable', 'array'],
            'status.*' => ['string', Rule::in(['assigned', 'in_progress', 'completed', 'overdue', 'archived', 'cancelled'])],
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