<?php

namespace Modules\AdministrativeManagement\Http\Requests\Archiving;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File as FileRule;

class StoreFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'folder_id' => 'required|exists:folders,id',
            'archive_file' => [
                'required', 
                FileRule::default()
                    ->max(500 * 1024) // Ex: 500MB max
                    ->mimes(['zip', 'rar', 'tar', 'gz']), // Types d'archives
            ],
        ];
    }
}