<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use App\Traits\DynamicFilterable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Modules\ClientManagement\Entities\Appointment;
use Modules\ClientManagement\Repositories\Contracts\AppointmentRepoInterface;
use Illuminate\Validation\UnauthorizedException;
use Modules\ClientManagement\Transformers\AppointmentResource;
use Modules\HRManagement\Entities\Employee;

class AppointmentRepository implements AppointmentRepoInterface
{
    use DynamicFilterable;

    public function getAll(Request $request)
    {
        return Appointment::with(['prospecting', 'creator', 'editor'])->latest()->get();
    }

    public function getEmployeeAppointments(Request $request): AnonymousResourceCollection
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            throw new UnauthorizedException('Merci de vous authentifier');
        }

        $target = $user->target;
        if (!$target || !$target instanceof Employee) {
            throw new ModelNotFoundException('Aucune information trouvée');
        }

        $employee = $target;

        $query = $employee->appointments()->getQuery();

        $filter_config = [
            'filter_text' => [
                // champs textuels recherchables
                'champs' => ['place', 'subject'],
            ],
            'filter_equals' => [
                'champs' => ['status'],
            ],
            'filter_date_interval' => [
                [
                    'champ' => 'appointment_date',
                    'start' => 'start_date',
                    'end'   => 'end_date',
                ],
            ],
        ];

        $appointments = $this->applyFiltersAndPaginate($request, $query, $filter_config);


        return AppointmentResource::collection($appointments);
    }


    public function create($data): Appointment
    {
        return Appointment::create($data);
    }

    public function findById($id): Appointment
    {
        $appointment = Appointment::with(['prospecting', 'creator', 'editor'])->find($id);
        if (!$appointment) {
            throw new ModelNotFoundException('Rendez-vous non trouvé');
        }
        return $appointment;
    }

    public function findByUuid($uuid): Appointment
    {
        $appointment = Appointment::with(['prospecting', 'creator', 'editor'])->where('uuid', $uuid)->first();
        if (!$appointment) {
            throw new ModelNotFoundException('Rendez-vous non trouvé');
        }
        return $appointment;
    }

    public function update(Appointment $appointment, $data): Appointment
    {
        $appointment->update($data);
        return $appointment;
    }

    public function delete(Appointment $appointment): bool
    {
        return $appointment->delete();
    }


}
