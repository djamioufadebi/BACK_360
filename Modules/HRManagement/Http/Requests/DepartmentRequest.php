<?php

namespace Modules\HRManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:100',
            'description' => 'nullable|min:5|max:300',
            'department_manager' => 'nullable|string',
        ];
    }
}
