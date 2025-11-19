<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'status' => filter_var($this->status, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'title'    => 'required|string|max:255',
            'type'     => 'required|string|max:40',
            'location' => 'required|string|max:40',
            'content'  => 'required|json',
            'status'   => 'required|boolean',
        ];

        $rules['image'] = [
            'sometimes',
            'nullable',
            function ($attribute, $value, $fail) {
                if ($value instanceof UploadedFile) {
                    $validator = validator(
                        [$attribute => $value],
                        [$attribute => 'mimes:jpeg,png,gif,svg,webp']
                    );
                    if ($validator->fails()) {
                        $fail($validator->errors()->first($attribute));
                    }
                } elseif (is_string($value)) {
                    if (!filter_var($value, FILTER_VALIDATE_URL)) {
                        $fail("L'attribut {$attribute} doit être un fichier valide ou une URL.");
                    }
                }
            },
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'Le titre est obligatoire.',
            'title.string'      => 'Le titre doit être une chaîne de caractères valide.',
            'type.required'     => 'Le type est obligatoire.',
            'type.string'       => 'Le type doit être une chaîne de caractères valide.',
            'location.required' => 'L\'emplacement est obligatoire.',
            'content.required'  => 'Le contenu de la bannière est obligatoire.',
            'status.required'   => 'Le statut de la bannière est obligatoire.',
            'image.file'  => 'Le fichier fourni doit être une image.',
            'image.mimes' => 'Le format de l\'image doit être de type JPG, PNG, GIF, SVG ou WebP.',
        ];
    }
}
