<?php

namespace Modules\ArchivingManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\ArchivingManagement\Entities\Folder;
use Illuminate\Validation\Rules\File as FileRule;

class UploadStructureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
                'folder_name' => 'nullable|string',
                'files' => 'nullable|array|min:1',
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
            'folder_name.string' => 'Le nom du dossier doit être une chaîne de caractères.',
            'files.array' => 'Les fichiers doivent être un tableau.',
            'files.min' => 'Au moins un fichier est requis.',
            'files.*.file' => 'Les fichiers doivent être des fichiers.',
            'files.*.max' => 'Les fichiers doivent avoir une taille inférieure à 50 Mo.',
            'files.*.types' => 'Les fichiers doivent être des fichiers zip, rar, tar, gz, pdf, docx, xlsx, jpg, jpeg, png, gif, bmp, svg, webp.',
        ];
    }
}