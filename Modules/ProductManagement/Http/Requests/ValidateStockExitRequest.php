<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidateStockExitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'decision' => 'nullable|string',
            'status' => 'nullable|string|in:approved,rejected',
            'rejection_reason' => 'nullable|string|required_if:status,rejected',
        ];
    }

    
    public function messages(): array
    {
        return [
            'status.in' => 'Le status doit être soit "approuvé" soit "refusé".',
            'rejection_reason.required_if' => 'Le motif de rejet est requis si la demande est "refusée".',
        ];
    }
    
}