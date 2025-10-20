<?php

namespace Modules\MailManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\MailNature;

class StoreMailNatureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'nullable|string|max:255|unique:mail_natures,code',
            'name' => 'required|string|max:255',
            'default_sla_hours' => 'required|integer',
            'is_active' => 'required|boolean',
            'position' => 'required|integer',
            'description' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Le code est requis.',
            'code.string' => 'Le code doit être une chaîne de caractères.',
            'code.max' => 'Le code doit contenir au maximum 255 caractères.',
            'code.unique' => 'Le code doit être unique.',
            'name.required' => 'Le nom est requis.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'name.max' => 'Le nom doit contenir au maximum 255 caractères.',
            'default_sla_hours.required' => 'Les heures SLA par défaut sont requises.',
            'default_sla_hours.integer' => 'Les heures SLA par défaut doivent être un entier.',
            'is_active.required' => 'L\'actif est requis.',
            'is_active.boolean' => 'L\'actif doit être un booléen.',
            'position.required' => 'La position est requise.',
            'position.integer' => 'La position doit être un entier.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'description.max' => 'La description doit contenir au maximum 255 caractères.',
        ];
    }
}