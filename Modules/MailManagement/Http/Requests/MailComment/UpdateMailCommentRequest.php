<?php

namespace Modules\MailManagement\Http\Requests\MailComment;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMailCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Ajoute tes règles ici
        ];
    }
}