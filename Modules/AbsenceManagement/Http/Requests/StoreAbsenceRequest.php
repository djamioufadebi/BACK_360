<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\AbsenceManagement\Entities\AbsenceType;

class StoreAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        if ($this->filled('absence_type_uuid')) {
            $type = AbsenceType::where('uuid', $this->input('absence_type_uuid'))->first();
            $this->merge(['absence_type_id' => $type?->id]);
        }

        if ($this->filled('replacement_uuid')) {
            $type = Employee::where('uuid', $this->input('replacement_uuid'))->first();
            $this->merge(['replacement_id' => $type?->id]);
        }

        if ($this->filled('employee_uuid')) {
            $emp = Employee::where('uuid', $this->input('employee_uuid'))->first();
            $this->merge(['employee_id' => $emp?->id]);
        }
        //prendre l'employé connecté
        if ( !$this->filled('employee_uuid') && !$this->filled('employee_id')) {
            $emp = Auth::user()->target_id ?? null;
            $this->merge(['employee_id' => $emp]);    
        }

        // Normalisation douce : strings vides -> null
        foreach (['reason','comment','contact_phone','destination','address_during_absence'] as $k) {
            if ($this->has($k) && $this->input($k) === '') {
                $this->merge([$k => null]);
            }
        }
    }

    public function rules(): array
    {
        return [
            // Identifiants
            'employee_id'      => ['nullable', 'exists:employees,id'],
            'absence_type_id'  => ['required', 'exists:absence_types,id'],
            'replacement_id'   => ['nullable', 'exists:employees,id'],
            // Deux modes exclusifs : dates simples OU periods
            'start_date'       => ['required_without:periods', 'date'],
            'end_date'         => ['required_without:periods', 'date', 'after_or_equal:start_date'],

            'periods'          => ['nullable', 'array'],
            // Métadonnées
            'reason'                 => ['nullable'],
            'comment'                => ['nullable'],
            'contact_phone'          => ['nullable'],
            'destination'            => ['nullable'],
            'address_during_absence' => ['nullable'],
            // Pièces jointes
            'attachments'      => ['nullable', 'array'],
            'attachments.*'    => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:50240'],
        ];
    }



    public function messages(): array
    {
        return [
            'employee_id.exists'             => 'L’employé spécifié n’existe pas.',
            'absence_type_id.required'       => 'Le type d’absence est obligatoire.',
            'absence_type_id.exists'         => 'Le type d’absence spécifié n’existe pas.',

            'start_date.required_without'    => 'La date de début est obligatoire si aucun fractionnement n’est utilisé.',
            'start_date.date'                => 'La date de début doit être une date valide.',
            'start_date.date_format'         => 'La date de début doit être au format YYYY-MM-DD.',
            'end_date.required_without'      => 'La date de fin est obligatoire si aucun fractionnement n’est utilisé.',
            'end_date.date'                  => 'La date de fin doit être une date valide.',
            'end_date.date_format'           => 'La date de fin doit être au format YYYY-MM-DD.',
            'end_date.after_or_equal'        => 'La date de fin doit être après ou égale à la date de début.',

            'reason.max'                     => 'Le motif doit contenir au maximum 255 caractères.',
            'comment.max'                    => 'Le commentaire doit contenir au maximum 255 caractères.',
            'contact_phone.max'              => 'Le numéro de téléphone doit contenir au maximum 30 caractères.',
            'destination.max'                => 'Le lieu doit contenir au maximum 255 caractères.',
            'address_during_absence.max'     => 'L’adresse doit contenir au maximum 255 caractères.',

            'attachments.*.file'             => 'Chaque pièce jointe doit être un fichier valide.',
            'attachments.*.mimes'            => 'Formats autorisés : pdf, jpg, jpeg, png, doc, docx.',
            'attachments.*.max'              => 'Chaque fichier doit peser au maximum 50 Mo.',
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
                $v->errors()->add('replacement_id', 'Le remplacement est obligatoire pour ce type d’absence.');
            }

            //justify_required
            if ($type->justify_required && (!$this->input('attachments') || count($this->input('attachments')) === 0)) {
                $v->errors()->add('attachments', 'Le justificatif est obligatoire pour ce type d’absence.');
            }

            // 3) (Optionnel) Durcir la politique de justificatif
            // BLOQUER la création quand un justificatif est requis
            
            // $needsAttachments = false;
            // if ($type->justification_policy === 'required') {
            //     $needsAttachments = true;
            // } elseif ($type->justification_policy === 'required_after_h') {
            //     [$s, $e] = $this->resolveStartEndFromPayload();
            //     if ($s && $e) {
            //         $hours = Carbon::parse($s)->diffInHours(Carbon::parse($e));
            //         $threshold = (int)($type->justification_threshold_hours ?? 0);
            //         $needsAttachments = $hours >= $threshold;
            //     }
            // }

            // if ($needsAttachments && empty($this->file('attachments'))) {
            //     $v->errors()->add('attachments', 'Un justificatif est obligatoire pour ce type d’absence.');
            // }
            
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

    /**
     * Déduit start/end globaux depuis start_date/end_date
     * ou à défaut depuis periods (1ère/dernière période).
     */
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
