<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\AbsenceManagement\Entities\AbsenceType;
use Modules\AbsenceManagement\Services\HolidayService;

class StoreAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        // === Résolution des UUID en ID ===
        if ($this->filled('absence_type_uuid')) {
            $type = AbsenceType::where('uuid', $this->input('absence_type_uuid'))->first();
            $this->merge(['absence_type_id' => $type?->id]);
        }

        if ($this->filled('replacement_uuid')) {
            $employee = Employee::where('uuid', $this->input('replacement_uuid'))->first();
            $this->merge(['replacement_id' => $employee?->id]);
        }

        if ($this->filled('employee_uuid')) {
            $emp = Employee::where('uuid', $this->input('employee_uuid'))->first();
            $this->merge(['employee_id' => $emp?->id]);
        }

        if (!$this->filled('employee_uuid') && !$this->filled('employee_id')) {
            $this->merge(['employee_id' => Auth::user()->target_id ?? null]);
        }

        // Normalisation des champs vides
        foreach (['reason', 'comment', 'contact_phone', 'destination', 'address_during_absence'] as $k) {
            if ($this->has($k) && $this->input($k) === '') {
                $this->merge([$k => null]);
            }
        }

        // === AJUSTEMENT INTELLIGENT DES DATES (1 jour calendaire = 1 jour ouvré) ===
        $this->adjustEndDateToMatchCalendarDaysAsBusinessDays();
    }

    public function rules(): array
    {
        return [
            'employee_id'      => ['nullable', 'exists:employees,id'],
            'absence_type_id'  => ['required', 'exists:absence_types,id'],
            'replacement_id'   => ['nullable', 'exists:employees,id'],
            'start_date'       => ['required_without:periods', 'date'],
            'end_date'         => ['required_without:periods', 'date', 'after_or_equal:start_date'],
            'periods'          => ['nullable', 'array'],
            'reason'           => ['nullable', 'string'],
            'comment'          => ['nullable', 'string'],
            'contact_phone'    => ['nullable', 'string'],
            'destination'      => ['nullable', 'string'],
            'address_during_absence' => ['nullable', 'string'],
            'attachments'      => ['nullable', 'array'],
            'attachments.*'    => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:50240'],
        ];
    }

    public function messages(): array
    {
        return [
            'absence_type_id.required' => 'Le type d’absence est obligatoire.',
            'absence_type_id.exists'   => 'Le type d’absence spécifié n’existe pas.',
            'start_date.required_without' => 'La date de début est obligatoire si aucun fractionnement n’est utilisé.',
            'end_date.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
            'attachments.*.mimes' => 'Formats autorisés : pdf, jpg, jpeg, png, doc, docx.',
            'attachments.*.max'   => 'Chaque fichier doit peser au maximum 50 Mo.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $typeId = $this->input('absence_type_id');
            if (!$typeId) return;

            $type = AbsenceType::find($typeId);
            if (!$type) return;

            $periods = $this->input('periods', []);
            $hasPeriods = is_array($periods) && count($periods) > 0;

            // 1. Fractionnement interdit
            if ($hasPeriods && !$type->allow_fraction) {
                $validator->errors()->add('periods', 'Ce type d’absence ne permet pas le fractionnement.');
            }

            // 2. Remplaçant obligatoire
            if ($type->requires_replacement && !$this->input('replacement_id')) {
                $validator->errors()->add('replacement_id', 'Un remplaçant est obligatoire pour ce type d’absence.');
            }

            // 3. Justificatif obligatoire
            if ($type->justify_required && empty($this->file('attachments'))) {
                $validator->errors()->add('attachments', 'Un justificatif est obligatoire pour ce type d’absence.');
            }

            // 4. Validation des periods (format, cohérence)
            if ($hasPeriods) {
                foreach ($periods as $idx => $p) {
                    $start = Arr::get($p, 'start');
                    $end   = Arr::get($p, 'end');

                    if (!$start || !$end) {
                        $validator->errors()->add("periods.$idx.start", 'Les dates de début et fin sont obligatoires.');
                        continue;
                    }

                    if (!$this->isValidDate($start) || !$this->isValidDate($end)) {
                        $validator->errors()->add("periods.$idx.start", 'Format de date invalide (YYYY-MM-DD requis).');
                        continue;
                    }

                    if (Carbon::parse($end)->lt(Carbon::parse($start))) {
                        $validator->errors()->add("periods.$idx.end", 'La date de fin doit être ≥ à la date de début.');
                    }
                }
            }
        });
    }


    private function adjustEndDateToMatchCalendarDaysAsBusinessDays(): void
    {
        $typeId = $this->input('absence_type_id');
        if (!$typeId) return;

        $type = AbsenceType::find($typeId);
        if (!$type) return;

        $excludeWeekends = (bool) $type->exclude_weekends;
        $excludeHolidays = (bool) $type->exclude_holidays;

        if (!$excludeWeekends && !$excludeHolidays) return;

        if (!$this->has('start_date') || !$this->has('end_date')) return;

        $originalStart = Carbon::parse($this->input('start_date'));
        $originalEnd   = Carbon::parse($this->input('end_date'));

        $calendarDays = $originalStart->diffInDays($originalEnd) + 1;
        if ($calendarDays <= 0) return;

        $holidayService = app(HolidayService::class);

        $adjustedStart = $this->moveToNextBusinessDayIfInvalid($originalStart, $excludeWeekends, $excludeHolidays, $holidayService);
        $newEnd = $this->findEndDateWithExactBusinessDaysCount($adjustedStart, $calendarDays, $excludeWeekends, $excludeHolidays, $holidayService);

        $corrected = false;

        if (!$adjustedStart->eq($originalStart)) {
            $this->merge(['start_date' => $adjustedStart->toDateString()]);
            $corrected = true;
        }

        if (!$newEnd->eq($originalEnd)) {
            $this->merge(['end_date' => $newEnd->toDateString()]);
            $corrected = true;
        }

        if ($corrected) {
            $this->merge([
                '_date_adjusted' => true,
                '_adjustment_message' => "Votre période a été étendue automatiquement pour vous donner $calendarDays jour" . ($calendarDays > 1 ? 's' : '') . " ouvré" . ($calendarDays > 1 ? 's' : '') . ".",
                '_original_period' => $originalStart->format('d/m/Y') . ' → ' . $originalEnd->format('d/m/Y'),
                '_adjusted_period' => $adjustedStart->format('d/m/Y') . ' → ' . $newEnd->format('d/m/Y'),
            ]);
        }
    }

    // === Méthodes utilitaires (inchangées) ===
    private function moveToNextBusinessDayIfInvalid(Carbon $date, bool $ew, bool $eh, HolidayService $hs): Carbon
    {
        $current = $date->copy();
        $attempts = 0;
        while ($attempts < 30) {
            $isWeekend = in_array($current->dayOfWeekIso, [6, 7]);
            $isHoliday = $eh && $hs->isHoliday($current);
            if ((!$ew || !$isWeekend) && !$isHoliday) return $current;
            $current->addDay();
            $attempts++;
        }
        return $current;
    }

    private function findEndDateWithExactBusinessDaysCount(
        Carbon $start,
        int $desiredCount,
        bool $excludeWeekends,
        bool $excludeHolidays,
        HolidayService $holidayService
    ): Carbon {
        $current = $start->copy();
        $counted = $this->isBusinessDay($current, $excludeWeekends, $excludeHolidays, $holidayService) ? 1 : 0;

        while ($counted < $desiredCount) {
            $current->addDay();
            if ($this->isBusinessDay($current, $excludeWeekends, $excludeHolidays, $holidayService)) {
                $counted++;
            }
        }

        return $current;
    }

    private function isBusinessDay(Carbon $date, bool $ew, bool $eh, HolidayService $hs): bool
    {
        $isWeekend = in_array($date->dayOfWeekIso, [6, 7]);
        $isHoliday = $eh && $hs->isHoliday($date);
        return (!$ew || !$isWeekend) && !$isHoliday;
    }

    private function isValidDate(?string $value): bool
    {
        return $value && Carbon::hasFormat($value, 'Y-m-d');
    }
}