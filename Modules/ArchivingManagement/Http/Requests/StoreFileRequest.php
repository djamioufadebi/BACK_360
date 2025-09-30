<?php

namespace Modules\ArchivingManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File as FileRule;
use Modules\ArchivingManagement\Entities\Folder;

class StoreFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    protected function prepareForValidation()
    {
        if ($this->has('folder_uuid') ) {
            $folder = Folder::where('uuid', $this->folder_uuid)->first();

            $this->merge([
                'folder_id' => $folder ? $folder->id : null,
            ]);
        }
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