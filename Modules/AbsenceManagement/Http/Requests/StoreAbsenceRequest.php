<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Carbon\Carbon;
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

        // === CALCUL AUTOMATIQUE DE end_date ET return_date ===
        $this->calculateEndDateAndReturnDate();
    }

    public function rules(): array
    {
        return [
            'employee_id'           => ['nullable', 'exists:employees,id'],
            'absence_type_id'       => ['required', 'exists:absence_types,id'],
            'replacement_id'        => ['nullable', 'exists:employees,id'],

            'start_date'            => ['required', 'date'],
            'requested_days'        => ['required', 'integer', 'min:1', 'max:365'],

            // Ces champs seront calculés automatiquement
            'end_date'              => ['nullable', 'date', 'after_or_equal:start_date'],
            'return_date'           => ['nullable', 'date', 'after_or_equal:end_date'],

            'periods'               => ['nullable', 'array'],
            'reason'                => ['nullable', 'string'],
            'comment'               => ['nullable', 'string'],
            'contact_phone'         => ['nullable', 'string'],
            'destination'           => ['nullable', 'string'],
            'address_during_absence'=> ['nullable', 'string'],
            'attachments'           => ['nullable', 'array'],
            'attachments.*'         => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:50240'],
        ];
    }

    public function messages(): array
    {
        return [
            'absence_type_id.required' => 'Le type d’absence est obligatoire.',
            'start_date.required'      => 'La date de début est obligatoire.',
            'requested_days.required'  => 'Le nombre de jours souhaités est obligatoire.',
            'requested_days.integer'   => 'Le nombre de jours doit être un nombre entier.',
            'requested_days.min'       => 'Vous devez demander au moins 1 jour.',
            'end_date.after_or_equal'  => 'La date de fin doit être postérieure ou égale à la date de début.',
            'return_date.after_or_equal' => 'La date de retour doit être postérieure ou égale à la date de fin.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $typeId = $this->input('absence_type_id');
            if (!$typeId) return;

            $type = AbsenceType::find($typeId);
            if (!$type) return;

            $excludeWeekends = (bool) $type->exclude_weekends;
            $excludeHolidays = (bool) $type->exclude_holidays;

            // === Validation : start_date doit être un jour ouvré ===
            $startDate = Carbon::parse($this->input('start_date'));
            $holidayService = app(HolidayService::class);

            if ($excludeWeekends && in_array($startDate->dayOfWeekIso, [6, 7])) {
                $validator->errors()->add('start_date', 'La date de début ne peut pas tomber un week-end.');
            }

            if ($excludeHolidays && $holidayService->isHoliday($startDate)) {
                $validator->errors()->add('start_date', 'La date de début ne peut pas être un jour férié.');
            }

            // === Validations métier classiques ===
            $periods = $this->input('periods', []);
            $hasPeriods = is_array($periods) && count($periods) > 0;

            if ($hasPeriods && !$type->allow_fraction) {
                $validator->errors()->add('periods', 'Ce type d’absence ne permet pas le fractionnement.');
            }

            //si le type d'absence a un max_days_per_request et que le nombre de jours est supérieur, on ajoute une erreur
            if ($type && $type->max_days_per_request && $this->requested_days > $type->max_days_per_request) {
                $validator->errors()->add('requested_days', 'Le nombre de jours dépasse le maximum autorisé.');
            }

            if ($type->requires_replacement && !$this->input('replacement_id')) {
                $validator->errors()->add('replacement_id', 'Un remplaçant est obligatoire pour ce type d’absence.');
            }

            if ($type->justify_required && empty($this->file('attachments'))) {
                $validator->errors()->add('attachments', 'Un justificatif est obligatoire pour ce type d’absence.');
            }
        });
    }


    private function calculateEndDateAndReturnDate(): void
    {
        if (!$this->filled('start_date') || !$this->filled('requested_days')) {
            return;
        }

        $typeId = $this->input('absence_type_id');
        if (!$typeId) return;

        $type = AbsenceType::find($typeId);
        if (!$type) return;

        $startDate = Carbon::parse($this->input('start_date'));
        $requestedDays = (int) $this->input('requested_days');

        $excludeWeekends = (bool) $type->exclude_weekends;
        $excludeHolidays = (bool) $type->exclude_holidays;
        $holidayService = app(HolidayService::class);

        // Commencer à compter à partir du jour de début (s'il est ouvré)
        $current = $startDate->copy();
        $counted = 0;

        // Si le jour de début est exclu → on avance au prochain jour ouvré
        if (!$this->isBusinessDay($current, $excludeWeekends, $excludeHolidays, $holidayService)) {
            $current = $this->nextBusinessDay($current, $excludeWeekends, $excludeHolidays, $holidayService);
        } else {
            $counted = 1; // Le jour de début compte
        }

        // Avancer jusqu'à avoir le nombre de jours demandés
        while ($counted < $requestedDays) {
            $current->addDay();
            if ($this->isBusinessDay($current, $excludeWeekends, $excludeHolidays, $holidayService)) {
                $counted++;
            }
        }

        $endDate = $current->copy();
        $returnDate = $this->nextBusinessDay($endDate, $excludeWeekends, $excludeHolidays, $holidayService);

        // Merge des dates calculées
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