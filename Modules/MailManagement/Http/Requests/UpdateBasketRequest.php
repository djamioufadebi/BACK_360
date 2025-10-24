<?php

namespace Modules\MailManagement\Http\Requests;


use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBasketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

     public function rules(): array
    {
        $basketId = $this->route('basket')?->id;

        return [
            'code'         => ['nullable','string','max:100', Rule::unique('baskets','code')->ignore($basketId)],
            'label'        => ['sometimes','string','max:255'],
            'description'  => ['nullable','string'],
            'color'        => ['nullable','string','max:100'],
            'icon'         => ['nullable','string','max:100'],
            'type'         => ['sometimes','in:system,shared,personal'],
            'owner_id'     => ['nullable','exists:users,id'],
            'scope'        => ['sometimes','in:current,history,both'],
            'filter_mode'  => ['sometimes','in:json,sql'],
            'filter_json'  => ['nullable','array'],
            'filter_sql'   => ['nullable','string'],
            'options'      => ['nullable','array'],
            'is_active'    => ['boolean'],
            'order_index'  => ['nullable','integer'],

            'visibilities'             => ['nullable','array'],
            'visibilities.*.type'      => ['required_with:visibilities','string'],
            'visibilities.*.id'        => ['required_with:visibilities','integer'],
            'visibilities.*.permission'=> ['nullable','in:view,edit,own'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Le code de la bannette doit être unique.',
            'label.required' => 'Le libellé de la bannette est obligatoire.',
            'scope.required' => 'Le scope de la bannette est obligatoire.',
            'filter_mode.required' => 'Le mode de filtrage de la bannette est obligatoire.',
            'filter_json.array' => 'Le filtre JSON doit être un tableau.',
            'filter_sql.string' => 'Le filtre SQL doit être une chaîne de caractères.',
            'options.array' => 'Les options doivent être un tableau.',
            'visibilities.array' => 'Les visibilités doivent être un tableau.',
            'visibilities.*.type.required_with' => 'Le type de visibilité est obligatoire.',
            'visibilities.*.id.required_with' => 'L\'identifiant de visibilité est obligatoire.',
            'visibilities.*.permission.in' => 'La permission de visibilité doit être view, edit ou own.',
        ];
    }
}