<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\AbsenceManagement\Entities\AbsenceType;

class StoreAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        // On vérifie si au moins un des UUIDs est présent
        if ($this->has('absence_type_uuid')) {
            
            $recipientModel = AbsenceType::where('uuid', $this->absence_type_uuid)->first();

            $this->merge([
                'absence_type_id' => $recipientModel ? $recipientModel->id : null,
            ]);
        }

        if ($this->has('employee_uuid')) {
            $employeeModel = Employee::where('uuid', $this->employee_uuid)->first();
            $this->merge([
                'employee_id' => $employeeModel ? $employeeModel->id : null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'employee_id'      => ['nullable','exists:employees,id'],
            'absence_type_id'  => ['required','exists:absence_types,id'],
            'start_date'       => ['required_without:periods','date'],
            'end_date'         => ['required_without:periods','date','after_or_equal:start_date'],
            'periods'          => ['nullable','array'],
            'periods.*.start'  => ['required_with:periods'],
            'periods.*.end'    => ['required_with:periods','after_or_equal:periods.*.start'],

            'reason'           => ['nullable'],
            'comment'          => ['nullable'],
            'contact_phone'    => ['nullable'],
            'destination'      => ['nullable'],
            'address_during_absence' => ['nullable'],

            'attachments'      => ['nullable','array'],
            'attachments.*'    => ['file','mimes:pdf,jpg,jpeg,png,doc,docx','max:10240'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function($v){
            $type = AbsenceType::find($this->input('absence_type_id'));
            if (!$type) return;

            // règles spécifiques
            if ($type->code === 'SICK' && $type->justification_policy !== 'none') {
                $v->errors()->add('justification_required','Le justificatif est obligatoire.');
            }

            if ($type->code === 'ANNUAL') {
                $v->errors()->add('periods','Ce type ne permet pas le fractionnement.');
            }

            if ($type->code === 'PATERNITY' && !$type->allow_fraction && $this->filled('periods')) {
                $v->errors()->add('periods','Ce type ne permet pas le fractionnement.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'employee_id.exists' => 'L\'employé spécifié n\'existe pas.',
            'absence_type_id.exists'     => 'Le type d\'absence spécifié n\'existe pas.',
            'start_date.date'    => 'La date de début doit être une date valide.',
            'end_date.date'      => 'La date de fin doit être une date valide.',
            'end_date.after_or_equal' => 'La date de fin doit être après ou égale à la date de début.',
            'periods.*.start.date' => 'La date de début de la période doit être une date valide.',
            'periods.*.end.date'   => 'La date de fin de la période doit être une date valide.',
            'periods.*.end.after_or_equal' => 'La date de fin de la période doit être après ou égale à la date de début de la période.',
            'reason.max'         => 'Le motif doit contenir au maximum 255 caractères.',
            'comment.max'        => 'Le commentaire doit contenir au maximum 255 caractères.',
            'contact_phone.max'  => 'Le numéro de téléphone doit contenir au maximum 30 caractères.',
            'destination.max'    => 'Le lieu doit contenir au maximum 255 caractères.',
            'address_during_absence.max' => 'L\'adresse doit contenir au maximum 255 caractères.',
            'attachments.*.file'  => 'Le fichier doit être un fichier valide.',
            'attachments.*.mimes' => 'Le fichier doit être un fichier PDF, JPG, JPEG, PNG, DOC ou DOCX.',
            'attachments.*.max'   => 'Le fichier doit peser au maximum 10 Mo.',
        ];
    }
}