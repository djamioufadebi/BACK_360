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
     * @authenticated
     * @bodyParam prospecting_uuid string required L'UUID de la prospection. Example: 123e4567-e89b-12d3-a456-426614174000
     * @bodyParam appointment_date datetime required La date du rendez-vous. Example: 2024-01-15 14:30:00
     * @bodyParam place string required Le lieu du rendez-vous. Example: 123 Rue de Paris
     * @bodyParam subject string required L'objet du rendez-vous. Example: Présentation du produit
     * @bodyParam status string required Le statut du rendez-vous. Example: planned
     * @bodyParam is_active boolean required Si le rendez-vous est actif. Example: 1
     */
    public function store(AppointmentRequest $request)
    {
        $appointment = $this->appointment_service->createAppointment($request->validated());
        $appointment->loadMissing(['prospecting', 'creator', 'editor']);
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
        $appointment->loadMissing(['prospecting', 'creator', 'editor']);
        return successResponse('Détail rendez-vous', new AppointmentResource($appointment));
    }


    /**
     * Mettre à jour un rendez-vous
     *
     * Ce point de terminaison permet de mettre à jour un rendez-vous.
     *     
     */
    public function update(Appointment $appointment, AppointmentRequest $request)
    {
        $appointment = $this->appointment_service->updateAppointment($appointment, $request->validated());
        $appointment->loadMissing(['prospecting', 'creator', 'editor']);
        return successResponse('Rendez-vous mis à jour avec succès', new AppointmentResource($appointment));
    }

    /**
     * Supprimer un rendez-vous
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
     * @bodyParam status string required Le statut du rendez-vous. Exemple: KEPT
     * @bodyParam generate_prospecting boolean required Générer une prospection. Exemple: true
     * @bodyParam prospect_date date|null required_if:generate_prospecting,true Date de prospection si générée. Exemple: 2024-01-15
     * @bodyParam client_type string|null required_if:generate_prospecting,true Type de client si générée. Exemple: Particulier|Entreprise
     * @bodyParam company_name string|null required_if:generate_prospecting,true Nom de l'entreprise si générée. Exemple: Entreprise XYZ
     * @bodyParam company_ifu string|null required_if:generate_prospecting,true IFU de l'entreprise si générée. Exemple: IFU123456
     * @bodyParam company_phone string|null required_if:generate_prospecting,true Téléphone de l'entreprise si générée. Exemple: +243 999 999 999
     * @bodyParam company_email string|null required_if:generate_prospecting,true Email de l'entreprise si générée. Exemple: contact@entreprise.com
     * @bodyParam company_address string|null required_if:generate_prospecting,true Adresse de l'entreprise si générée. Exemple: 123 Rue de l'Entreprise, Kinshasa
     * @bodyParam activity_sector string|null required_if:generate_prospecting,true Secteur d'activité si générée. Exemple: Technologie
     * @bodyParam representative_last_name string|null required_if:generate_prospecting,true Nom du représentant si générée. Exemple: Dupont
     * @bodyParam representative_first_name string|null required_if:generate_prospecting,true Prénom du représentant si générée. Exemple: Jean
     * @bodyParam representative_phone string|null required_if:generate_prospecting,true Téléphone du représentant si générée. Exemple: +243 999 999 999
     * @bodyParam discussed_topics string|null required_if:generate_prospecting,true Sujets discutés si générée.
     * @bodyParam conclusion string|null required_if:generate_prospecting,true Conclusion si générée.
     * @bodyParam follow_up string|null nullable Description du suivi si généré. Exemple: Suivi effectué avec succès.
     * @bodyParam follow_up_date date|null nullable Date de suivi si généré. Exemple: 2024-01-15
     */
    public function confirm(AppointmentStatusRequest $request, Appointment $appointment)
    {
        $appointment = $this->appointment_service->confirmAppointment($appointment, $request->validated());
        $appointment->loadMissing(['prospecting', 'creator', 'editor']);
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
