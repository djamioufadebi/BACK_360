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
        if ($this->has('department_uuid') ) {
            // On récupère les IDs des employés en fonction des UUIDs fournis
            $department = Department::whereIn('uuid', $this->department_uuid)
                ->pluck('id')
                ->toArray();

            $this->merge([
                'department_id' => $department,

            ]);
        }

        if ($this->has('parent_uuid') ) {
            // On récupère les IDs des employés en fonction des UUIDs fournis
            $folders = Folder::whereIn('uuid', $this->parent_uuid)
                ->pluck('id')
                ->toArray();

            $this->merge([
                'parent_id' => $folders,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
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