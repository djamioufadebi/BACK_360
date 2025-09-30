<?php

namespace Modules\ArchivingManagement\Http\Requests;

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
                    ->max(500 * 1024) 
                    ->mimes(['zip', 'rar', 'tar', 'gz']), 
            ],
        ];
    }
}