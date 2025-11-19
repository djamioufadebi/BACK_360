<?php

namespace Modules\ClientManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Appointment;
use Modules\ClientManagement\Http\Requests\AppointmentRequest;
use Modules\ClientManagement\Http\Requests\AppointmentStatusRequest;
use Modules\ClientManagement\Services\AppointmentService;
use Modules\ClientManagement\Transformers\AppointmentResource;

/**
 * @group Gestion des Rendez-vous
 *
 * Ces points de terminaisons permettent de gérer les rendez-vous avec les potentiels clients.
 */
class AppointmentController extends Controller
{
   public function __construct(protected AppointmentService $appointment_service) {}

    /**
     * Obtenir tous les rendez-vous
     *
     * Ce point de terminaison permet d'accéder à la liste des rendez-vous.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $appointments = $this->appointment_service->getAllAppointments($request);

        return successResponse('Liste des rendez-vous', AppointmentResource::collection($appointments));
    }

    /**
     * Créer un rendez-vous
     *
     * Ce point de terminaison permet à l'employée de créer un rendez-vous.
     *
     */
    public function store(AppointmentRequest $request)
    {
        $appointment = $this->appointment_service->createAppointment($request->validated());
        return createdResponse('Rendez-vous enregistré avec succès', new AppointmentResource($appointment));
    }

    /**
     * Obtenir le détail d'un rendez-vous
     *
     * Ce point de terminaison permet d'avoir le détail d'un rendez-vous.
     *
     * @authenticated
     *
     */
    public function show(Appointment $appointment)
    {
        return successResponse('Détail rendez-vous', new AppointmentResource($appointment));
    }


    /**
     * Obtenir la mise à jour d'un rendez-vous
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'un rendez-vous.
     *     
     */
    public function update(Appointment $appointment, AppointmentRequest $request)
    {
        $appointment = $this->appointment_service->updateAppointment($appointment, $request->validated());
        return successResponse('Rendez-vous mis à jour avec succès', new AppointmentResource($appointment));
    }

    /**
     * Obtenir la suppression d'un rendez-vous
     *
     * Ce point de terminaison permet de supprimer un rendez-vous.
     *
     * @authenticated
     */
    public function destroy(Appointment $appointment)
    {
        $this->appointment_service->deleteAppointment($appointment);
        return successResponse('Rendez-vous supprimé avec succès');
    }

    /**
     * Confirmer un rendez-vous
     *
     * Ce point de terminaison permet de confirmer un rendez-vous.
     * 
     * * * Les options possibles sont :
     *
     * - **KEPT** (Tenu)
     * - **NOT_KEPT** (Non tenu)
     *
     * @authenticated
     *
     */
    public function confirm(AppointmentStatusRequest $request, Appointment $appointment)
    {
        $appointment = $this->appointment_service->confirmAppointment($appointment, $request->validated());
        return successResponse('Rendez-vous confirmé avec succès', new AppointmentResource($appointment));
    }

    /**
     * Changer l'état d'un rendez-vous
     *
     * Ce point de terminaison permet de changer l'état d'un rendez-vous (Activé ou Désactivé).
     *
     * @authenticated
     *
     */
    public function setState(Appointment $appointment)
    {
        $appointment = $this->appointment_service->setAppointmentState($appointment);
        return successResponse('Etat changé avec succès', new AppointmentResource($appointment));
    }
}
