<?php

namespace Modules\ClientManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\MailManagement\Entities\Contact;

class StoreSegmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->has('clients') && is_array($this->clients)) {
            $clients = Contact::whereIn('uuid', $this->clients)
                                   ->pluck('id')
                                   ->toArray();

            $this->merge([
                'clients' => $clients,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'title'             => ['required', 'string', 'max:200', 'unique:segments,title'],
            'description'       => ['nullable', 'string'],
            'clients' => ['required', 'array'],
            'clients.*' => ['required', 'numeric', 'exists:contacts,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'            => 'Le titre du segment est obligatoire.',
            'title.string'              => 'Le titre doit être une chaîne de caractères.',
            'title.max'                 => 'Le titre ne peut pas dépasser 200 caractères.',
            'title.unique'              => 'Ce titre de segment existe déjà. Veuillez en choisir un autre.',
            
            'clients.required'  => 'Le segment doit avoir au moins un client concerné.',
            'clients.array'     => 'Les clients concernés doivent être fournis dans un tableau.',
            'clients.*.required'  => 'Chaque client concerné doit avoir un ID.',
            'clients.*.numeric'   => 'L\'ID d\'un client doit être un nombre.',
            'clients.*.exists'    => 'Un ou plusieurs IDs de clients fournis n\'existent pas.',
        ];
    }
}