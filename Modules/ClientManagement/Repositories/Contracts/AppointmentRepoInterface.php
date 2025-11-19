<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Entities\Appointment;

interface AppointmentRepoInterface
{
    public function getAll(Request $request);

    public function getEmployeeAppointments(Request $request): AnonymousResourceCollection;

    public function create($data): Appointment;

    public function findByUUid($uuid): Appointment;

    public function findById($id): Appointment;

    public function update(Appointment $appointment, $data): Appointment;

    public function delete(Appointment $appointment): bool;

}