<?php

namespace Modules\ArchivingManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\ArchivingManagement\Entities\Folder;
use Illuminate\Validation\Rules\File as FileRule;

class UploadFilesRequest extends FormRequest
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
            'folder_id' => 'nullable|exists:folders,id',
            'files' => 'required|array',
            'files.*' => [
                'required',
                'file',
                FileRule::default()
                    ->max(50 * 1024) 
                    ->types(['zip', 'rar', 'tar', 'gz', 'pdf', 'docx', 'xlsx', 'jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp']), 
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'folder_id.required' => 'Le dossier est requis.',
            'folder_id.exists' => 'Le dossier n\'existe pas.',
            'files.required' => 'Les fichiers sont requis.',
            'files.max' => 'Les fichiers doivent avoir une taille maximale de :max ko.',
            'files.mimes' => 'Les fichiers doivent être des fichiers zip, rar, tar ou gz.',
        ];
    }
}