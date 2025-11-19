<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:FAQ,NEWS',
            'title' => 'required_if:type,NEWS',
            'content' => 'required',
            'summary' => 'nullable',
            'tags' => 'nullable|array',
            'status' => 'required|in:DRAFT,PUBLISHED,ARCHIVED',
            'views_count' => 'nullable|integer',
            'image' => 'required_if:type,NEWS',
            'url_link' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Le type est obligatoire.',
            'type.in' => 'Le type doit être FAQ ou NEWS.',
            'title.required_if' => 'Le titre est obligatoire pour les news.',
            'content.required' => 'Le contenu est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut doit être DRAFT, PUBLISHED ou ARCHIVED.',
            'views_count.integer' => 'Le nombre de vues doit être un entier.',
            'image.required_if' => 'L\'image est obligatoire pour les news.',
        ];
    }
}