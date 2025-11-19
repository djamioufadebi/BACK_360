<?php

namespace Modules\ClientManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\ClientManagement\Entities\Appointment;
use Modules\ClientManagement\Repositories\Eloquent\AppointmentRepository;
use Modules\ClientManagement\Repositories\Eloquent\ProspectingRepository;

class AppointmentService
{
    public function __construct(
        protected AppointmentRepository $appointment_repository,
        protected ProspectingRepository $prospecting_repository
    ) {}

    public function getAllAppointments(Request $request)
    {
        return $this->appointment_repository->getAll($request);
    }

    public function getAppointmentByUuid($uuid): Appointment
    {
        return $this->appointment_repository->findByUuid($uuid);
    }

    public function getAppointmentById($id): Appointment
    {
        return $this->appointment_repository->findById($id);
    }

    public function createAppointment($data): Appointment
    {
        $data['status'] = 'NOT_KEPT';
        $data['is_active'] = true;
        return $this->appointment_repository->create($data);
    }

    public function updateAppointment($appointment, $data): Appointment
    {
        return $this->appointment_repository->update($appointment, $data);
    }

    public function deleteAppointment(Appointment $appointment): bool
    {
        return $this->appointment_repository->delete($appointment);
    }

    public function confirmAppointment(Appointment $appointment, $data): Appointment
    {
        return DB::transaction(function () use ($appointment, $data) {
            $appointment->status = 'KEPT';
            if ($data['generate_prospecting']) {
                $prospecting_data = collect($data)->except(['status', 'generate_prospecting'])->toArray();
                $prospecting = $this->prospecting_repository->create($prospecting_data);
                $appointment->prospecting_id = $prospecting->id;
            }
            $appointment->save();
            return $appointment->fresh();
        });
    }

    public function setAppointmentState($appointment): Appointment
    {
        $state = !$appointment->is_active;
        return $this->appointment_repository->update($appointment, ['is_active' => $state]);
    }
}
