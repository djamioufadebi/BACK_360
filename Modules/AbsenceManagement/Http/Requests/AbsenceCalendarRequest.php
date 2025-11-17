<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AbsenceManagement\Entities\AbsenceType;

class AbsenceCalendarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {

        if($this->input('department_uuid')){
        $department_id = Department::where('uuid', $this->input('department_uuid'))->value('id');

            if (!$department_id) {
                throw new ModelNotFoundException("Département non trouvé");
            }

            $this->merge([
                'department_id' => $department_id?:null,
            ]);
        }

        if($this->input('absence_type_uuid')){
            $type_id = AbsenceType::where('uuid', $this->input('absence_type_uuid'))->value('id');
            if (!$type_id) {
                throw new ModelNotFoundException("Type d'absence non trouvé");
            }
            $this->merge([
                'type_id' => $type_id?:null
            ]);
        }
    }   

    public function rules(): array
    {
        return [
        'start_date' => 'nullable|date',
        'end_date'   => 'nullable|date|after_or_equal:start_date',
        'department_id' => 'nullable|exists:departments,id',
        'type_id' => 'nullable|exists:absence_types,id',
        
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.date' => 'La date de début est obligatoire.',
            'end_date.date'   => 'La date de fin est obligatoire.',
            'end_date.after_or_equal' => 'La date de fin doit être supérieure ou égale à la date de début.',
        ];
    }
}