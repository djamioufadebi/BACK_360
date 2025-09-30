<?php

namespace Modules\ArchivingManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Department;
use Modules\ArchivingManagement\Entities\Folder;

class StoreFolderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->has('department_uuid') && $this->department_uuid !== null ) {
            $department = Department::where('uuid', $this->department_uuid)->first();

            $this->merge([
                'department_id' => $department ? $department->id : null,
            ]);
        }

        if ($this->has('parent_uuid') && $this->parent_uuid !== null ) {
            $folder = Folder::where('uuid', $this->parent_uuid)->first();

            $this->merge([
                'parent_id' => $folder ? $folder->id : null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'parent_id' => 'nullable|exists:folders,id',
            'department_id' => 'nullable|exists:departments,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du dossier est obligatoire.',
            'name.string' => 'Le nom du dossier doit être une chaîne.',
            'name.max' => 'Le nom du dossier ne doit pas dépasser 255 caractères.',
            'parent_id.exists' => 'Le dossier parent spécifié n\'existe pas.',
            'department_id.exists' => 'Le département spécifié n\'existe pas.',
        ];
    }
}