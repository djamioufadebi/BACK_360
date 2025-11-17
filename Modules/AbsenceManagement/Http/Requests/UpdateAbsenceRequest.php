<?php

namespace Modules\AbsenceManagement\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Arr;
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

    public function prepareForValidation()
    {
        if ($this->has('absence_type_uuid')) {
            $type = AbsenceType::where('uuid', $this->absence_type_uuid)->first();
            $this->merge(['absence_type_id' => $type?->id]);
        }

        if ($this->has('replacement_uuid')) {
            $employee = Employee::where('uuid', $this->replacement_uuid)->first();
            $this->merge(['replacement_id' => $employee?->id]);
        }

        if ($this->has('employee_uuid')) {
            $emp = Employee::where('uuid', $this->employee_uuid)->first();
            $this->merge(['employee_id' => $emp?->id]);
        }

        if (!$this->filled('employee_uuid') && !$this->filled('employee_id')) {
            $this->merge(['employee_id' => Auth::user()->target_id ?? null]);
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
            'periods.*.start'  => ['required_with:periods', 'date'],
            'periods.*.end'    => ['required_with:periods', 'date', 'after_or_equal:periods.*.start'],
            'reason'           => ['nullable', 'string'],
            'comment'          => ['nullable', 'string'],
            'contact_phone'    => ['nullable', 'string'],
            'destination'      => ['nullable', 'string'],
            'address_during_absence' => ['nullable', 'string'],
            'attachments'      => ['nullable', 'array'],
            'attachments.*'    => ['file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:30240'],
        ];
    }

    public function messages(): array
    {
        return [
            'periods.*.end.after_or_equal' => 'La date de fin doit être ≥ à la date de début.',
            'attachments.*.max' => 'Chaque fichier ne doit pas dépasser 30 Mo.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $typeId = $this->input('absence_type_id') ?? $this->route('absence')?->absence_type_id;
            if (!$typeId) return;

            $type = AbsenceType::find($typeId);
            if (!$type) return;

            $excludeWeekends = (bool) $type->exclude_weekends;
            $excludeHolidays = (bool) $type->exclude_holidays;

            $periods = $this->input('periods', []);
            $hasPeriods = is_array($periods) && count($periods) > 0;

            if ($hasPeriods) {
                foreach ($periods as $idx => $p) {
                    $start = Arr::get($p, 'start');
                    $end   = Arr::get($p, 'end');

                    if (!$start || !$end) continue;

                    if (!$this->isValidDate($start) || !$this->isValidDate($end)) {
                        $validator->errors()->add("periods.$idx.start", 'Date invalide (format YYYY-MM-DD requis).');
                    }

                    if (Carbon::parse($end)->lt(Carbon::parse($start))) {
                        $validator->errors()->add("periods.$idx.end", 'Date de fin antérieure à la date de début.');
                    }
                }
            }

            if ($hasPeriods && !$type->allow_fraction) {
                $validator->errors()->add('periods', 'Fractionnement non autorisé pour ce type d’absence.');
            }

            if ($type->requires_replacement && !$this->input('replacement_id')) {
                $validator->errors()->add('replacement_id', 'Un remplaçant est requis.');
            }

            // Validation weekends & jours fériés
            if ($excludeWeekends || $excludeHolidays) {
                $dates = $this->extractAllDatesFromPayload();
                $holidayService = app(HolidayService::class);

                foreach ($dates as $dateStr) {
                    $date = Carbon::createFromFormat('Y-m-d', $dateStr);
                    if (!$date) continue;

                    $formatted = $date->format('d/m/Y');
                    $dayOfWeek = $date->dayOfWeekIso;

                    if ($excludeWeekends && in_array($dayOfWeek, [6, 7])) {
                        $validator->errors()->add('start_date', "La date $formatted est un weekend (interdit pour ce type d’absence).");
                    }

                    if ($excludeHolidays && $holidayService->isHoliday($date)) {
                        $validator->errors()->add('start_date', "La date $formatted est un jour férié non autorisé.");
                    }
                }
            }
        });
    }

    private function isValidDate(?string $value): bool
    {
        return $value && Carbon::hasFormat($value, 'Y-m-d');
    }

    private function extractAllDatesFromPayload(): array
    {
        $dates = [];

        if ($this->filled('start_date')) $dates[] = $this->input('start_date');
        if ($this->filled('end_date')) $dates[] = $this->input('end_date');

        $periods = $this->input('periods', []);
        foreach ($periods as $p) {
            if (!empty($p['start'])) $dates[] = $p['start'];
            if (!empty($p['end'])) $dates[] = $p['end'];
        }

        return array_unique(array_filter($dates));
    }
}
