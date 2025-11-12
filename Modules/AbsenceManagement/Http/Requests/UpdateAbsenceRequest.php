<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\AbsenceManagement\Entities\AbsenceType;

class UpdateAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        if ($this->has('absence_type_uuid')) {
            $recipientModel = AbsenceType::where('uuid', $this->absence_type_uuid)->first();

            $this->merge([
                'absence_type_id' => $recipientModel ? $recipientModel->id : null,
            ]);
        }

        if ($this->has('replacement_uuid')) {
            $type = Employee::where('uuid', $this->replacement_uuid)->first();
            $this->merge(['replacement_id' => $type?->id]);
        }

        if ($this->has('employee_uuid')) {
            $employeeModel = Employee::where('uuid', $this->employee_uuid)->first();
            $this->merge([
                'employee_id' => $employeeModel ? $employeeModel->id : null,
            ]);
        }

        //prendre l'employé connecté
        if (!$this->filled('employee_uuid') && !$this->filled('employee_id')) {
            $emp = Auth::user()->target_id ?? null;
            $this->merge(['employee_id' => $emp]);
        }
    }

    public function rules(): array
    {
        return [
            'absence_type_id'  => ['sometimes', 'exists:absence_types,id'],
            'replacement_id'   => ['nullable', 'exists:employees,id'],
            'start_date'       => ['sometimes', 'date'],
            'end_date'         => ['sometimes', 'date', 'after_or_equal:start_date'],
            'periods'          => ['nullable', 'array'],
            'periods.*.start'  => ['required_with:periods'],
            'periods.*.end'    => ['required_with:periods', 'after_or_equal:periods.*.start'],
            'reason'           => ['nullable'],
            'comment'          => ['nullable'],
            'contact_phone'    => ['nullable'],
            'destination'      => ['nullable'],
            'address_during_absence' => ['nullable'],
            'attachments'      => ['nullable', 'array'],
            'attachments.*'    => ['file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:30240'],
        ];
    }



    public function messages(): array
    {
        return [
            'absence_type_id.exists' => 'Le type d\'absence spécifié n\'existe pas.',
            'start_date.date'        => 'La date de début doit être une date valide.',
            'end_date.date'          => 'La date de fin doit être une date valide.',
            'end_date.after_or_equal' => 'La date de fin doit être après ou égale à la date de début.',
            'periods.*.start'    => 'La date de début de la période doit être une date valide.',
            'periods.*.end'      => 'La date de fin de la période doit être une date valide.',
            'periods.*.end.after_or_equal' => 'La date de fin de la période doit être après ou égale à la date de début de la période.',
            'reason.max'             => 'Le motif doit contenir au maximum 255 caractères.',
            'comment.max'            => 'Le commentaire doit contenir au maximum 255 caractères.',
            'contact_phone.max'      => 'Le numéro de téléphone doit contenir au maximum 30 caractères.',
            'destination.max'        => 'Le lieu doit contenir au maximum 255 caractères.',
            'address_during_absence.max' => 'L\'adresse doit contenir au maximum 255 caractères.',
            'attachments.*.file'      => 'Le fichier doit être un fichier valide.',
            'attachments.*.mimes'     => 'Le fichier doit être un fichier PDF, JPG, JPEG, PNG, DOC ou DOCX.',
            'attachments.*.max'       => 'Le fichier doit peser au maximum 10 Mo.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $typeId = $this->input('absence_type_id');
            if (!$typeId) {
                return; // la règle exists se chargera du message si nécessaire
            }

            $type = AbsenceType::find($typeId);
            if (!$type) {
                return;
            }

            // Détecter s’il y a des periods soumis (fractionnement)
            $periods = $this->input('periods', []);
            $hasPeriods = is_array($periods) && count($periods) > 0;

            // 1) Si periods fournis, valider chaque entrée (format & cohérence)
            if ($hasPeriods) {
                foreach ($periods as $idx => $p) {
                    $start = Arr::get($p, 'start');
                    $end   = Arr::get($p, 'end');

                    if (!$start) {
                        $v->errors()->add("periods.$idx.start", 'La date de début de la période est obligatoire.');
                        continue;
                    }
                    if (!$end) {
                        $v->errors()->add("periods.$idx.end", 'La date de fin de la période est obligatoire.');
                        continue;
                    }

                    // Formats YYYY-MM-DD
                    if (!$this->isYmdDate($start)) {
                        $v->errors()->add("periods.$idx.start", 'Format de date invalide (YYYY-MM-DD requis).');
                    }
                    if (!$this->isYmdDate($end)) {
                        $v->errors()->add("periods.$idx.end", 'Format de date invalide (YYYY-MM-DD requis).');
                    }

                    // end >= start
                    if ($this->isYmdDate($start) && $this->isYmdDate($end)) {
                        if (Carbon::parse($end)->lt(Carbon::parse($start))) {
                            $v->errors()->add("periods.$idx.end", 'La date de fin doit être postérieure ou égale à la date de début.');
                        }
                    }
                }
            }

            // 2) Interdire le fractionnement si le type ne l’autorise pas
            if ($hasPeriods && !$type->allow_fraction) {
                $v->errors()->add('periods', 'Ce type ne permet pas le fractionnement.');
            }

            //si le type a besoin de remplacement
            if ($type->requires_replacement && !$this->input('replacement_id')) {
                $v->errors()->add('replacement_id', 'Le remplacement est obligatoire.');
            }

            // 3) (Optionnel) Durcir la politique de justificatif
            // BLOQUER la création quand un justificatif est requis

            $needsAttachments = false;
            if ($type->justification_policy === 'required') {
                $needsAttachments = true;
            } elseif ($type->justification_policy === 'required_after_h') {
                [$s, $e] = $this->resolveStartEndFromPayload();
                if ($s && $e) {
                    $hours = Carbon::parse($s)->diffInHours(Carbon::parse($e));
                    $threshold = (int)($type->justification_threshold_hours ?? 0);
                    $needsAttachments = $hours >= $threshold;
                }
            }

            if ($needsAttachments && empty($this->file('attachments'))) {
                $v->errors()->add('attachments', 'Un justificatif est obligatoire pour ce type d’absence.');
            }
        });
    }

    private function isYmdDate(?string $value): bool
    {
        if (!$value) return false;
        try {
            return Carbon::hasFormat($value, 'Y-m-d');
        } catch (\Throwable $e) {
            return false;
        }
    }


    private function resolveStartEndFromPayload(): array
    {
        $s = $this->input('start_date');
        $e = $this->input('end_date');

        $periods = $this->input('periods', []);
        if ((!$s || !$e) && is_array($periods) && count($periods) > 0) {
            $s = $s ?: Arr::get($periods, '0.start');
            $e = $e ?: Arr::get($periods, (count($periods) - 1) . '.end');
        }

        return [$s, $e];
    }
}
