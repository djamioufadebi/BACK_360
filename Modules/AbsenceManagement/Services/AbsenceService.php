<?php

namespace Modules\AbsenceManagement\Services;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Modules\AbsenceManagement\Entities\Absence;
use Modules\AbsenceManagement\Enums\AbsenceStatus;
use Modules\AbsenceManagement\Entities\AbsenceType;
use Modules\AbsenceManagement\Services\HolidayService;
use Modules\AbsenceManagement\Repositories\Eloquent\AbsenceRepository;
use Modules\AbsenceManagement\Repositories\Contracts\AbsenceTypeInterface;
use Modules\AbsenceManagement\Repositories\Eloquent\AbsenceTypeRepository;

class AbsenceService
{
    public function __construct(
        protected AbsenceRepository $absence_repository,
        protected AbsenceTypeRepository $type_repository,
        protected HolidayService $holiday_service,
        protected BusinessDayCalculatorService $businessDayCalculator
    ) {}

    public function getAll($request)
    {
        return $this->absence_repository->all($request);
    }

    public function getMy($request)
    {
        return $this->absence_repository->my($request);
    }

    public function getTeam($request)
    {
        return $this->absence_repository->team($request);
    }


    public function show(string $uuid)
    {
        return $this->absence_repository->findByUuid($uuid);
    }

    public function createAbsence(array $payload): Absence
    {
        return DB::transaction(function () use ($payload) {
            $payload['employee_id'] = $payload['employee_id'] ?? Auth::user()?->target?->id;

            //remplacement
            if (isset($payload['replacement_id'])) {
                $payload['replacement_id'] = $payload['replacement_id'];
            }

            // normaliser périodes
            if (!empty($payload['periods'])) {
                $payload['periods'] = $this->normalizePeriods($payload['periods']);
                $payload['start_date'] = $payload['start_date'] ?? $payload['periods'][0]['start'];
                $payload['end_date']   = $payload['end_date']   ?? $payload['periods'][count($payload['periods']) - 1]['end'];
            }

            // calcul jours ouvrés (weekends / jours fériés exclus si type demande)

            $type = $this->type_repository->findById($payload['absence_type_id']);
            $payload['business_days'] = $this->businessDaysFor($payload, $type);

            //si employee_id est différent de null
            if ($payload['employee_id'] !== null) {
                $this->assertNoOverlap($payload['employee_id'], $payload['periods'] ?? [[
                    'start' => $payload['start_date'],
                    'end' => $payload['end_date']
                ]]);
            } else {
                throw ValidationException::withMessages([
                    "employee_id" => [
                        "veuillez selectionner un employé.",
                    ],
                ]);
            }


            // statut initial (draft)
            $payload['status'] = 'draft';

            // justificatif requis selon type
            $payload['justification_required'] = $this->isJustificationRequired($payload, $type);

            return $this->absence_repository->create($payload);
        });
    }

    public function updateAbsence(Absence $absence, array $payload): Absence
    {

        if (!in_array($absence->status, ['pending', 'draft'])) {
            throw ValidationException::withMessages([
                "Impossible de modifier une absence déjà traitée.",
            ]);
        }

        // revalidation des collisions et recalcul si dates changent
        if (Arr::hasAny($payload, ['start_date', 'end_date', 'periods'])) {
            $periods = $payload['periods'] ?? [[
                'start' => $payload['start_date'] ?? $absence->start_date->toDateString(),
                'end'  => $payload['end_date']   ?? $absence->end_date->toDateString(),
            ]];
            $this->assertNoOverlap($absence->employee_id, $this->normalizePeriods($periods), $absence->id);

            $type = $payload['absence_type_id'] ? AbsenceType::findOrFail($payload['absence_type_id']) : $absence->type;
            $base = [
                'start_date' => $periods[0]['start'],
                'end_date'  => $periods[count($periods) - 1]['end'],
                'periods'   => $this->normalizePeriods($periods),
            ];
            $payload = array_merge($payload, $base);
            $payload['business_days'] = $this->businessDaysFor($payload, $type);
        }

        return $this->absence_repository->update($absence, $payload);
    }

    public function deleteAbsence(Absence $absence): bool
    {
        return $this->absence_repository->delete($absence);
    }

    public function submitAbsence(Absence $absence): Absence
    {
        if ($absence->status !== 'draft') {
            throw ValidationException::withMessages([
                'status' => [
                    "Cette absence ne peut plus être soumise. La demande est déjà : " . AbsenceStatus::getLabel($absence->status),
                ],
            ]);
        }
        return $this->absence_repository->update(
            $absence,
            [
                'status' => 'pending',
            ]
        );
    }

    public function cancelAbsence(Absence $absence): Absence
    {

        if (!in_array($absence->status, ['pending', 'approved_manager'])) {
            throw ValidationException::withMessages([
                'status' => [
                    "Cette absence ne peut plus être annulée. La demande est déjà : " . AbsenceStatus::getLabel($absence->status),
                ],
            ]);
        }
        return $this->absence_repository->update($absence, ['status' => 'canceled', 'canceled_at' => now(), 'canceled_by' => Auth::id()]);
    }

    public function approveByManager(Absence $absence): Absence
    {

        $needsHr = (bool)$absence->type->requires_hr_approval;
        $next    = $needsHr ? 'approved_manager' : 'approved_hr';

        return $this->absence_repository->update($absence, [
            'status'                 => $next,
            'manager_id'             => Auth::id(),
            'manager_approved_at'    => now(),
            'hr_id'                  => $needsHr ? null : Auth::id(),
            'hr_approved_at'         => $needsHr ? null : now(),
        ]);
    }

    public function approveByHr(Absence $absence): Absence
    {
        return $this->absence_repository->update($absence, [
            'status'         => 'approved_hr',
            'hr_id'          => Auth::id(),
            'hr_approved_at' => now(),
        ]);
    }

    public function rejectAbsence(Absence $absence, $data): Absence
    {
        //donne un message d'erreur si le statut n'est pas submit ou approved_manager
        // if (!in_array($absence->status, ['pending', 'approved_manager'])) {
        //     throw ValidationException::withMessages([
        //         "La demande est déjà traitée. Elle est actuellement : " . AbsenceStatus::getLabel($absence->status),
        //     ]);
        // }
        return $this->absence_repository->update($absence, [
            'status'          => 'rejected',
            'rejected_by'     => Auth::id(),
            'rejected_at'     => now(),
            'rejected_reason' => $data['reason'],
        ]);
    }

    protected function normalizePeriods(array $periods): array
    {
        return collect($periods)->map(function ($p) {
            return [
                'start' => Carbon::parse($p['start'])->toDateString(),
                'end'   => Carbon::parse($p['end'])->toDateString(),
            ];
        })->values()->all();
    }


    protected function assertNoOverlap(int $employeeId, array $periods, ?int $ignoreId = null): void
    {
        foreach ($periods as $p) {
            $exists = Absence::query()
                ->where('employee_id', $employeeId)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->whereIn('status', ['pending', 'approved_manager', 'approved_hr'])
                ->where(function ($q) use ($p) {
                    $q->whereBetween('start_date', [$p['start'], $p['end']])
                        ->orWhereBetween('end_date',   [$p['start'], $p['end']])
                        ->orWhere(function ($x) use ($p) {
                            $x->where('start_date', '<=', $p['start'])
                                ->where('end_date', '>=', $p['end']);
                        });
                })->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'periods' => ['Chevauchement détecté avec une autre absence.'],
                ]);
            }
        }
    }

    protected function isJustificationRequired(array $payload, AbsenceType $type): bool
    {
        return match ($type->justification_policy) {
            'none'               => false,
            'optional'           => false,
            'required'           => true,
            'required_after_h'   => $this->hoursBetween($payload) >= ($type->justification_threshold_hours ?? 0),
            default              => false,
        };
    }

    protected function hoursBetween(array $payload): int
    {
        $s = Carbon::parse($payload['start_date']);
        $e = Carbon::parse($payload['end_date']);
        return $s->diffInHours($e);
    }

    protected function businessDaysFor(array $payload, AbsenceType $type): int
    {
        $periods = $payload['periods'] ?? null;

        if ($periods && is_array($periods) && count($periods) > 0) {
            $normalized = $this->normalizePeriods($periods);
            $start = Carbon::parse($normalized[0]['start']);
            $end   = Carbon::parse($normalized[count($normalized) - 1]['end']);
        } else {
            $start = Carbon::parse($payload['start_date']);
            $end   = Carbon::parse($payload['end_date']);
        }

        return $this->businessDayCalculator->countBusinessDays($start, $end, $type);
    }

    public function getCalendarEventsForCompany(): Collection
    {
        return Absence::query()
            ->with([
                'employee' => fn($q) => $q->select('id', 'uuid', 'first_name', 'last_name', 'matricule'),
                'type'     => fn($q) => $q->select('id', 'uuid', 'name', 'code', 'metadata')
            ])
            ->whereIn('status', ['approved_manager', 'approved_hr'])
            ->has('employee')
            ->has('type')
            ->select([
                'id',
                'uuid',
                'employee_id',
                'absence_type_id',
                'start_date',
                'end_date',
                'reason',
                'status'
            ])
            ->get()
            ->map(function ($absence) {
                $type     = $absence->type;
                $employee = $absence->employee;

                return [
                    'uuid'               => $absence->uuid,
                    'title'            => "{$type->name} - {$employee->first_name} {$employee->last_name}",
                    'start'            => $absence->start_date->toDateString(),
                    'end'              => $absence->end_date->clone()->addDay()->toDateString(),
                    'type'         => $type->name,
                    'type_code'    => $type->code,
                    'reason'       => $absence->reason,
                    'status'       => $absence->status,
                    'employee'    => [
                        'uuid'         => $employee->uuid,
                        'first_name'   => $employee->first_name,
                        'last_name'    => $employee->last_name,
                        'matricule'    => $employee->matricule ?? 'N/A',
                    ],
                ];
            })
            ->values();
    }

    // public function getCalendarEventsForCompany(array $data): Collection
    // {

    //     $start_date = Carbon::parse($data['start_date'])->startOfDay();
    //     $end_date   = Carbon::parse($data['end_date'])->endOfDay();
    //     $departmentId = $data['department_id'] ?? null;
    //     $typeId = $data['type_id'] ?? null;
    //     return Absence::query()
    //         ->with([
    //             'employee' => fn($q) => $q->select('id', 'first_name', 'last_name', 'matricule'),
    //             'type'     => fn($q) => $q->select('id', 'name', 'code', 'metadata')
    //         ])
    //         ->whereIn('status', ['approved_manager', 'approved_hr'])
    //         ->where(function ($query) use ($start_date, $end_date, $departmentId, $typeId) {
    //             $query->whereBetween('start_date', [$start_date, $end_date])
    //                 ->orWhereBetween('end_date', [$start_date, $end_date])
    //                 ->orWhere(function ($q) use ($start_date, $end_date) {
    //                     $q->where('start_date', '<=', $end_date)
    //                         ->where('end_date', '>=', $start_date);
    //                 });
    //         })
    //         ->when($departmentId, fn($q) => $q->whereHas('employee.department', fn($d) => $d->where('id', $departmentId)))
    //         ->when($typeId, fn($q) => $q->where('absence_type_id', $typeId))
    //         ->select(['id', 'uuid', 'employee_id', 'absence_type_id', 'start_date', 'end_date', 'reason', 'status'])
    //         ->get()
    //         ->map(function ($absence) {
    //             $type     = $absence->type;
    //             $employee = $absence->employee;
    //             $color    = data_get($type->metadata, 'color', '#6b7280');
    //             $icon     = data_get($type->metadata, 'icon', 'calendar-days');

    //             return [
    //                 'uuid'              => $absence->uuid,
    //                 'title'           => "{$type->name} - {$employee->first_name} {$employee->last_name}",
    //                 'start'           => $absence->start_date->toDateString(),
    //                 'end'             => $absence->end_date->addDay()->toDateString(), // FullCalendar : end exclusif
    //                 'allDay'          => true,
    //                 'backgroundColor' => $color,
    //                 'borderColor'     => $color,
    //                 'textColor'       => '#ffffff',
    //                 'extendedProps'   => [
    //                     'employee'   => $employee->first_name . ' ' . $employee->last_name,
    //                     'matricule'  => $employee->matricule,
    //                     'type'       => $type->name,
    //                     'type_code'  => $type->code,
    //                     'reason'     => $absence->reason,
    //                     'icon'       => $icon,
    //                     'status'     => $absence->status,
    //                     'uuid'       => $absence->uuid,
    //                 ],
    //                 'url' => route('absences.show', $absence->uuid),
    //             ];
    //         });
    // }

}
