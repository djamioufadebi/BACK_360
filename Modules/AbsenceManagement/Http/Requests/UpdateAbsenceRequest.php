<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\AbsenceManagement\Entities\AbsenceType;
use Modules\AbsenceManagement\Services\HolidayService;

class UpdateAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        // === Résolution des UUID en ID (seulement si présents) ===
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

        // === CALCUL AUTOMATIQUE SI start_date OU requested_days est modifié ===
        if ($this->filled('start_date') || $this->filled('requested_days')) {
            $this->calculateEndDateAndReturnDate();
        }
    }

    public function rules(): array
    {
        return [
            'employee_id'           => ['nullable', 'exists:employees,id'],
            'absence_type_id'       => ['sometimes', 'required', 'exists:absence_types,id'],
            'replacement_id'        => ['nullable', 'exists:employees,id'],

            'start_date'            => ['sometimes', 'required', 'date'],
            'requested_days'        => ['sometimes', 'required', 'integer', 'min:1', 'max:365'],

            // Calculés automatiquement
            'end_date'              => ['nullable', 'date'],
            'return_date'           => ['nullable', 'date'],

            'periods'               => ['nullable', 'array'],
            'reason'                => ['nullable', 'string'],
            'comment'               => ['nullable', 'string'],
            'contact_phone'         => ['nullable', 'string'],
            'attachment'           => ['nullable', 'array'],
            'attachment.*'          => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:50240'],
        ];
    }

    public function messages(): array
    {
        return [
            'absence_type_id.required' => 'Le type d’absence est obligatoire.',
            'start_date.required'      => 'La date de début est obligatoire.',
            'requested_days.required'  => 'Le nombre de jours souhaités est obligatoire.',
            'requested_days.integer'   => 'Le nombre de jours doit être un entier.',
            'requested_days.min'       => 'Au moins 1 jour est requis.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Récupérer le type d'absence (modifié ou existant)
            $typeId = $this->input('absence_type_id') ?? $this->route('absence')?->absence_type_id;
            if (!$typeId) return;

            $type = AbsenceType::find($typeId);
            if (!$type) return;

            $excludeWeekends = (bool) $type->exclude_weekends;
            $excludeHolidays = (bool) $type->exclude_holidays;

            $holidayService = app(HolidayService::class);

            // === Validation : start_date doit être un jour ouvré (si modifié) ===
            if ($this->filled('start_date')) {
                $startDate = Carbon::parse($this->input('start_date'));

                if ($excludeWeekends && in_array($startDate->dayOfWeekIso, [6, 7])) {
                    $validator->errors()->add('start_date', 'La date de début ne peut pas tomber un week-end.');
                }

                if ($excludeHolidays && $holidayService->isHoliday($startDate)) {
                    $validator->errors()->add('start_date', 'La date de début ne peut pas être un jour férié.');
                }
            }

            // === Validations métier classiques ===
            $periods = $this->input('periods', []);
            $hasPeriods = is_array($periods) && count($periods) > 0;

            if ($hasPeriods && !$type->allow_fraction) {
                $validator->errors()->add('periods', 'Ce type d’absence ne permet pas le fractionnement.');
            }

            if ($type->requires_replacement && !$this->input('replacement_id') && !$this->route('absence')?->replacement_id) {
                $validator->errors()->add('replacement_id', 'Un remplaçant est obligatoire pour ce type d’absence.');
            }

            //si le type d'absence a un max_days_per_request et que le nombre de jours est supérieur, on ajoute une erreur
            if ($type && $type->max_days_per_request && $this->requested_days > $type->max_days_per_request) {
                $validator->errors()->add('requested_days', 'Le nombre de jours dépasse le maximum autorisé.');
            }

            if ($type->justify_required && empty($this->file('attachment')) && empty($this->route('absence')?->attachments)) {
                $validator->errors()->add('attachment', 'Un justificatif est obligatoire pour ce type d’absence.');
            }
        });
    }

    /**
     * Recalcule end_date et return_date si start_date ou requested_days est modifié
     */
    private function calculateEndDateAndReturnDate(): void
    {
        // On a besoin des deux champs pour recalculer
        $startDateInput = $this->input('start_date') ?? $this->route('absence')?->start_date;
        $requestedDaysInput = $this->input('requested_days') ?? $this->route('absence')?->requested_days;

        if (!$startDateInput || !$requestedDaysInput) {
            return;
        }

        $typeId = $this->input('absence_type_id') ?? $this->route('absence')?->absence_type_id;
        if (!$typeId) return;

        $type = AbsenceType::find($typeId);
        if (!$type) return;

        $startDate = Carbon::parse($startDateInput);
        $requestedDays = (int) $requestedDaysInput;

        $excludeWeekends = (bool) $type->exclude_weekends;
        $excludeHolidays = (bool) $type->exclude_holidays;
        $holidayService = app(HolidayService::class);

        $current = $startDate->copy();
        $counted = 0;

        if (!$this->isBusinessDay($current, $excludeWeekends, $excludeHolidays, $holidayService)) {
            $current = $this->nextBusinessDay($current, $excludeWeekends, $excludeHolidays, $holidayService);
        } else {
            $counted = 1;
        }

        while ($counted < $requestedDays) {
            $current->addDay();
            if ($this->isBusinessDay($current, $excludeWeekends, $excludeHolidays, $holidayService)) {
                $counted++;
            }
        }

        $endDate = $current->copy();
        $returnDate = $this->nextBusinessDay($endDate, $excludeWeekends, $excludeHolidays, $holidayService);

        $this->merge([
            'end_date'     => $endDate->toDateString(),
            'return_date'  => $returnDate->toDateString(),
        ]);
    }

    private function isBusinessDay(Carbon $date, bool $ew, bool $eh, HolidayService $hs): bool
    {
        $isWeekend = in_array($date->dayOfWeekIso, [6, 7]);
        $isHoliday = $eh && $hs->isHoliday($date);
        return (!$ew || !$isWeekend) && !$isHoliday;
    }

    private function nextBusinessDay(Carbon $date, bool $ew, bool $eh, HolidayService $hs): Carbon
    {
        $next = $date->copy()->addDay();
        $attempts = 0;
        while ($attempts < 30) {
            if ($this->isBusinessDay($next, $ew, $eh, $hs)) {
                return $next;
            }
            $next->addDay();
            $attempts++;
        }
        return $next;
    }
}