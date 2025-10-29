<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\EventReport;
use Modules\AdministrativeManagement\Services\EventService;
use Modules\AdministrativeManagement\Http\Requests\CancelEventRequest;
use Modules\AdministrativeManagement\Transformers\Event\EventResource;
use Modules\AdministrativeManagement\Http\Requests\Event\StoreEventRequest;
use Modules\AdministrativeManagement\Http\Requests\Event\UpdateEventRequest;
use Modules\AdministrativeManagement\Http\Requests\Event\PublishEventRequest;
use Modules\AdministrativeManagement\Http\Requests\Event\AddParticipantsRequest;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;
use Modules\AdministrativeManagement\Http\Requests\EventReport\StoreEventReportRequest;
use Modules\AdministrativeManagement\Http\Requests\EventReport\UpdateEventReportRequest;


class EventController extends Controller
{
    protected EventService $service;

    public function __construct(EventService $service)
    {
        $this->service = $service;
    }

    /**
     * @group Administration - Événements
     *
     * Obtenir tous les événements
     *
     * Récupère la liste paginée des événements avec une recherche optionnelle par titre et une personnalisation de la pagination.
     * L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.
     *
     * @authenticated
     * @queryParam search string Recherche par titre. Exemple: Réunion
     * @queryParam per_page int Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15
     * @queryParam sort_by string Champ de tri. Valeurs possibles: title, created_at, updated_at. Par défaut: created_at
     * @queryParam sort_order string Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des événements",
     *   "data": {
     *     "data": [
     *       {
     *         "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *         "id": 1,
     *         "title": "Réunion hebdo",
     *         "description": "Point sur les projets",
     *         "type": "meeting",
     *         "status": "published",
     *         "location": "Salle A",
     *         "start_time": "2025-08-12T10:00:00Z",
     *         "end_time": "2025-08-12T11:00:00Z",
     *         "duration_minutes": 60,
     *         "participants_limit": 10,
     *         "host_id": 1,
     *         "event_tags": ["projet", "équipe"],
     *         "created_by": 1,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z",
     *         "recipients": []
     *       }
     *     ],
     *     "links": {
     *       "first": "http://your-app.test/api/events?page=1",
     *       "last": "http://your-app.test/api/events?page=2",
     *       "prev": null,
     *       "next": "http://your-app.test/api/events?page=2"
     *     },
     *     "meta": {
     *       "current_page": 1,
     *       "from": 1,
     *       "last_page": 2,
     *       "path": "http://your-app.test/api/events",
     *       "per_page": 10,
     *       "to": 10,
     *       "total": 15
     *     }
     *   }
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Non autorisé."
     * }
     */
    public function index(Request $request)
    {
        $events = $this->service->getAllEvents($request);
        return successResponse('Liste des événements', EventResource::collection($events));
    }

    /**
     * @group Administration - Événements
     *
     * Créer un événement
     *
     * Crée un événement avec un planning flexible : `single_dates` (même jour) ou `periods` (multi-jours).  
     * Les UUID (`host_uuid`, `employees`, etc.) sont convertis en `id` avant sauvegarde.
     *
     * @authenticated
     *
     * @bodyParam title string required Titre (max 255). Ex: "Réunion d'équipe"
     * @bodyParam description string nullable Description. Ex: "Point hebdo"
     * @bodyParam subject string nullable Sujet. Ex: "Comité Produit"
     * @bodyParam type string required `meeting`, `training`, `conference`, `party`, `others`. Ex: "meeting"
     * @bodyParam status string nullable `draft`, `published`, `completed`. Par défaut: `draft`
     * @bodyParam location string nullable Lieu. Ex: "Salle A"
     *
     * @bodyParam host_uuid string nullable UUID de l’hôte (User)
     * @bodyParam report_writer_uuid string nullable UUID du rédacteur (Employee)
     * @bodyParam moderator_uuid string nullable UUID du modérateur (Employee)
     * @bodyParam trainer_uuid string nullable UUID du formateur (Employee)
     * @bodyParam employees array nullable Liste d’UUID d’employés invités
     *
     * @bodyParam schedule_option string nullable `single_dates` ou `periods` (requis si `event_schedule`)
     * @bodyParam event_schedule object nullable Planning détaillé
     *
     * ┌─ single_dates (créneaux dans une même journée)
     * │   @bodyParam event_schedule.schedule_option string "single_dates"
     * │   @bodyParam event_schedule.dates array required
     * │   @bodyParam event_schedule.dates.*.date_of_day string required Y-m-d. Ex: "2025-11-03"
     * │   @bodyParam event_schedule.dates.*.start_time string required H:i:s. Ex: "09:00:00"
     * │   @bodyParam event_schedule.dates.*.end_time string required H:i:s. Ex: "18:00:00"
     *
     * ┌─ periods (périodes multi-jours, ex: matin + après-midi)
     * │   @bodyParam event_schedule.schedule_option string "periods"
     * │   @bodyParam event_schedule.dates array required
     * │   @bodyParam event_schedule.dates.*.start object required
     * │     @bodyParam event_schedule.dates.*.start.date string required Y-m-d
     * │     @bodyParam event_schedule.dates.*.start.start_time string required H:i:s
     * │     @bodyParam event_schedule.dates.*.start.end_time string nullable H:i:s (pause)
     * │   @bodyParam event_schedule.dates.*.end object required
     * │     @bodyParam event_schedule.dates.*.end.date string required Y-m-d
     * │     @bodyParam event_schedule.dates.*.end.start_time string nullable H:i:s (reprise)
     * │     @bodyParam event_schedule.dates.*.end.end_time string required H:i:s
     *
     * @bodyParam event_tags array nullable Ex: ["roadmap", "2026"]
     * @bodyParam is_active boolean nullable Par défaut: true
     * @bodyParam is_archived boolean nullable Par défaut: false
     * @bodyParam is_started boolean nullable Par défaut: false
     * @bodyParam is_published boolean nullable Par défaut: false
     *
     * @bodyParamExample
     * {
     *   "title": "Réunion d'équipe",
     *   "subject": "Comité Produit",
     *   "description": "Point hebdo",
     *   "type": "meeting",
     *   "status": "draft",
     *   "location": "Salle A",
     *   "report_writer_uuid": "caff18fe-2199-4f67-a0f4-c9c3f311d866",
     *   "moderator_uuid": "caff18fe-2199-4f67-a0f4-c9c3f311d866",
     *   "employees": ["caff18fe-2199-4f67-a0f4-c9c3f311d866", "8a103515-85dc-4a07-917e-cceb33c22cfc"],
     *   "schedule_option": "single_dates",
     *   "event_schedule": {
     *     "schedule_option": "single_dates",
     *     "dates": [
     *       { "date_of_day": "2025-11-03", "start_time": "09:00:00", "end_time": "18:00:00" }
     *     ]
     *   }
     * }
     *
     * @bodyParamExample periods
     * {
     *   "title": "Roadmap 2026",
     *   "type": "meeting",
     *   "status": "draft",
     *   "location": "Salle Projets",
     *   "employees": ["caff18fe-2199-4f67-a0f4-c9c3f311d866"],
     *   "event_tags": ["roadmap", "2026"],
     *   "schedule_option": "periods",
     *   "event_schedule": {
     *     "schedule_option": "periods",
     *     "dates": [
     *       {
     *         "start": { "date": "2025-12-01", "start_time": "09:00:00", "end_time": "12:00:00" },
     *         "end":   { "date": "2025-12-01", "start_time": "14:00:00", "end_time": "18:00:00" }
     *       }
     *     ]
     *   }
     * }
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Événement créé avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "title": "Réunion d'équipe",
     *     "type": "meeting",
     *     "status": "draft",
     *     "event_schedule": {
     *       "schedule_option": "single_dates",
     *       "dates": [
     *         { "start_datetime": "2025-11-03 09:00:00", "end_datetime": "2025-11-03 18:00:00" }
     *       ]
     *     },
     *     "created_at": "2025-10-29T14:32:10Z"
     *   }
     * }
     *
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "event_schedule.dates.0.start.date": ["La date de début est requise."]
     *   }
     * }
     *
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function store(StoreEventRequest $request)
    {
        $event = $this->service->createEvent($request->validated());
        return createdResponse('Événement créé avec succès', new EventResource($event));
    }


    /**
     * @group Administration - Événements
     *
     * Ajouter des participants à un événement
     *
     * Ajoute un ou plusieurs participants (employés) à un événement spécifique.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employees array required Liste des UUID des employés à ajouter. Exemple: ["550e8400-e29b-41d4-a716-446655440001", "550e8400-e29b-41d4-a716-446655440002"]
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Participants ajoutés avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "recipients": [
     *       {"id": 1, "uuid": "550e8400-e29b-41d4-a716-446655440001", "last_name": "Doe", "first_name": "John"},
     *       {"id": 2, "uuid": "550e8400-e29b-41d4-a716-446655440002", "last_name": "Smith", "first_name": "Jane"}
     *     ]
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement non trouvé."
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {"employee_uuids": ["La liste des UUID est requise."]}
     * }
     */
    public function addParticipants(AddParticipantsRequest $request, Event $event)
    {
        $event = $this->service->addRecipient($event, $request->validated('employees'));
        return successResponse('Participants ajoutés avec succès', new EventResource($event));
    }

    /**
     * @group Administration - Événements
     *
     * Supprimer un participant d'un événement
     *
     * Supprime un participant spécifique d'un événement.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam employees string required L'UUID de l'employé à supprimer. Exemple: "550e8400-e29b-41d4-a716-446655440001"
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Participant supprimé avec succès"
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement ou participant non trouvé."
     * }
     */
    public function removeParticipant(AddParticipantsRequest $request, Event $event)
    {

        $this->service->removeRecipient($event, $request->validated('employees'));
        return successResponse('Participant supprimé avec succès');
    }

    /**
     * @group Administration - Événements
     *
     * Afficher un événement
     *
     * Récupère les détails d'un événement spécifique par son UUID, incluant les participants.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Détails de l'événement",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "id": 1,
     *     "title": "Réunion hebdo",
     *     "description": "Point sur les projets",
     *     "type": "meeting",
     *     "status": "published",
     *     "location": "Salle A",
     *     "start_time": "2025-08-12T10:00:00Z",
     *     "end_time": "2025-08-12T11:00:00Z",
     *     "duration_minutes": 60,
     *     "participants_limit": 10,
     *     "host_id": 1,
     *     "event_tags": ["projet", "équipe"],
     *     "created_by": 1,
     *     "created_at": "2025-08-12T09:00:00Z",
     *     "updated_at": "2025-08-12T09:00:00Z",
     *     "recipients": [
     *       {
     *         "id": 1,
     *         "uuid": "550e8400-e29b-41d4-a716-446655440001",
     *         "last_name": "Doe",
     *         "first_name": "John"
     *       }
     *     ]
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement non trouvé."
     * }
     */
    public function show(Event $event)
    {
        $event->loadMissing(['recipients', 'moderator', 'host', 'trainer', 'reportWriter', 'document']);
        return successResponse('Détails de l\'événement', new EventResource($event));
    }

    /**
     * @group Administration - Événements
     *
     * Mettre à jour un événement
     *
     * Met à jour les informations d'un événement existant par son UUID.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam title string nullable Le nouveau titre. Max 255 caractères. Exemple: Réunion hebdo v2
     * @bodyParam description string nullable Nouvelle description. Exemple: Point sur les projets v2
     * @bodyParam type string nullable Nouveau type. Valeurs possibles: meeting, training. Exemple: training
     * @bodyParam status string nullable Nouveau statut. Valeurs possibles: draft, published, completed. Exemple: completed
     * @bodyParam location string nullable Nouveau lieu. Exemple: Salle B
     * @bodyParam start_time timestamp nullable Nouvelle date de début. Exemple: 2025-08-12T11:00:00Z
     * @bodyParam end_time timestamp nullable Nouvelle date de fin. Exemple: 2025-08-12T12:00:00Z
     * @bodyParam duration_minutes int nullable Nouvelle durée. Exemple: 60
     * @bodyParam participants_limit int nullable Nouvelle limite. Exemple: 15
     * @bodyParam host_uuid string nullable Nouvel UUID de l'hôte. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam event_tags json nullable Nouveaux tags. Exemple: ["projet", "formation"]
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Événement mis à jour avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "id": 1,
     *     "title": "Réunion hebdo v2",
     *     "description": "Point sur les projets v2",
     *     "type": "training",
     *     "status": "completed",
     *     "location": "Salle B",
     *     "start_time": "2025-08-12T11:00:00Z",
     *     "end_time": "2025-08-12T12:00:00Z",
     *     "duration_minutes": 60,
     *     "participants_limit": 15,
     *     "host_uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "event_tags": ["projet", "formation"],
     *     "created_by": 1,
     *     "created_at": "2025-08-12T09:00:00Z",
     *     "updated_at": "2025-08-12T09:05:00Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "title": ["Le champ titre doit être une chaîne de caractères."]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        $updatedEvent = $this->service->updateEvent($event, $request->validated());
        $updatedEvent->loadMissing('recipients');
        return successResponse('Événement mis à jour avec succès', new EventResource($updatedEvent));
    }

    /**
     * @group Administration - Événements
     *
     * Supprimer un événement
     *
     * Supprime un événement spécifique par son UUID, en supprimant également les associations avec les participants.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Événement supprimé avec succès"
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement non trouvé."
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Non autorisé."
     * }
     */
    public function destroy(Event $event)
    {
        $this->service->deleteEvent($event);
        return successResponse('Événement supprimé avec succès');
    }


    /**
     * @group Administration - Événements
     *
     * Publier un événement
     *
     * Publie un événement en définissant la date de début à maintenant et le statut à "published".
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Événement publié avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "start_time": "2025-08-12T15:20:00Z",
     *     "status": "published"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement non trouvé."
     * }
     */
    public function publish(PublishEventRequest $request, Event $event)
    {
        $event = $this->service->publishEvent($event, $request->validated());
        //personnaliser la réponse pour inclure le statut
        $message = $event->is_published ? 'Événement publié' : 'Événement dépublié';
        return successResponse($message, new EventResource($event));
    }

    /**
     * @group Administration - Événements
     *
     * Annuler un événement
     *
     * Annule un événement en mettant is_cancelled à true.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam observation string required La raison de l'annulation. Exemple: "Réunion reportée".
     */
    public function cancel(CancelEventRequest $request, Event $event)
    {
        $event = $this->service->cancelEvent($event, $request->validated());
        return successResponse('Événement annulé avec succès', new EventResource($event));
    }

    /**
     * @group Administration - Événements
     *
     * Démarrer un événement
     *
     * Démarre un événement en mettant is_started à true.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Événement démarré avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "is_started": true,
     *     "start_time": "2025-08-12T15:20:00Z",
     *     "status": "started"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement non trouvé."
     * }
     */
    public function start(Event $event)
    {
        $event = $this->service->startEvent($event);
        return successResponse('Événement démarré avec succès', new EventResource($event));
    }

    /**
     * @group Administration - Événements
     *
     * Archiver un événement
     *
     * Archive un événement en mettant is_archived à true.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Événement archivé avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "is_archived": true
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement non trouvé."
     * }
     */
    public function archive(Event $event)
    {
        $event = $this->service->archiveEvent($event);
        return successResponse('Événement archivé avec succès', new EventResource($event));
    }

    /**
     * @group Administration - Événements
     *
     * Désactiver un événement
     *
     * Désactive un événement en mettant is_active à false.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Événement désactivé avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "is_active": false
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement non trouvé."
     * }
     */
    public function disable(Event $event)
    {
        $event = $this->service->disableEvent($event);
        $message = $event->is_active ? 'Événement activé' : 'Événement désactivé';
        return successResponse($message, new EventResource($event));
    }

    /**
     * @group Administration - Événements
     *
     * Compléter un événement
     *
     * Marque un événement comme terminé en mettant le statut à "completed".
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Événement complété avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "status": "completed"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement non trouvé."
     * }
     */
    public function complete(Event $event)
    {
        $event = $this->service->completeEvent($event);
        return successResponse('Événement complété avec succès', new EventResource($event));
    }
}
