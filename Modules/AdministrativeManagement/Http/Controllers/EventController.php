<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Services\EventService;
use Modules\AdministrativeManagement\Transformers\Event\EventResource;
use Modules\AdministrativeManagement\Http\Requests\Event\StoreEventRequest;
use Modules\AdministrativeManagement\Http\Requests\Event\UpdateEventRequest;
use Modules\AdministrativeManagement\Http\Requests\Event\PublishEventRequest;
use Modules\AdministrativeManagement\Http\Requests\Event\AddParticipantsRequest;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;
use Modules\AdministrativeManagement\Http\Requests\EventReport\StoreEventReportRequest;
use Modules\AdministrativeManagement\Http\Requests\UpdateEventReportRequest;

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
     * Crée un nouvel événement avec les données fournies, en validant les entrées via un FormRequest.
     * L'UUID est généré automatiquement par le modèle.
     *
     * @authenticated
     * @bodyParam title string required Le titre de l'événement. Max 255 caractères. Exemple: Réunion hebdo
     * @bodyParam description string required La description. Exemple: Point sur les projets
     * @bodyParam type string required Type d'événement. Valeurs possibles: meeting, training. Exemple: meeting
     * @bodyParam status string required Statut. Valeurs possibles: draft, published, completed. Exemple: published
     * @bodyParam location string required Lieu. Exemple: Salle A
     * @bodyParam start_time timestamp required Date et heure de début. Exemple: 2025-08-12T10:00:00Z
     * @bodyParam end_time timestamp required Date et heure de fin. Exemple: 2025-08-12T11:00:00Z
     * @bodyParam duration_minutes int nullable Durée en minutes. Exemple: 60
     * @bodyParam participants_limit int nullable Limite de participants. Exemple: 10
     * @bodyParam host_id string required ID de l'hôte. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam event_tags json nullable Tags. Exemple: ["projet", "équipe"]
     * @bodyParam employee_uuids array nullable Liste des UUID des employés à ajouter. Exemple: ["550e8400-e29b-41d4-a716-446655440001", "550e8400-e29b-41d4-a716-446655440002"]
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Événement créé avec succès",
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
     *     "updated_by": 1,
     *     "created_at": "2025-08-12T09:00:00Z",
     *     "updated_at": "2025-08-12T09:00:00Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "title": ["Le champ titre est requis."]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function store(StoreEventRequest $request)
    {
        try {
            $event = $this->service->createEvent($request->validated());
            Log::info('Événement créé avec succès');
            return createdResponse('Événement créé avec succès', new EventResource($event));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la création de l\'événement: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * @group Administration - Événements
     *
     * Ajouter des participants à un événement
     *
     * Ajoute un ou plusieurs participants (employés) à un événement spécifique.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employee_uuids array required Liste des UUID des employés à ajouter. Exemple: ["550e8400-e29b-41d4-a716-446655440001", "550e8400-e29b-41d4-a716-446655440002"]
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
    public function addParticipants(AddParticipantsRequest $request, $uuid)
    {
        try {
            $event = $this->service->findEventByUuid($uuid);
            $event = $this->service->addParticipants($event, $request->validated('employee_uuids'));
            Log::info('Participants ajoutés avec succès');
            return successResponse('Participants ajoutés avec succès', new EventResource($event));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'ajout des participants: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Événements
     *
     * Supprimer un participant d'un événement
     *
     * Supprime un participant spécifique d'un événement.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam participantUuid string required L'UUID de l'employé à supprimer. Exemple: "550e8400-e29b-41d4-a716-446655440001"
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
    public function removeParticipant($uuid, array $participantUuid)
    {
        try {
            $event = $this->service->findEventByUuid($uuid);
            $this->service->removeParticipant($event, $participantUuid);
            return successResponse('Participant supprimé avec succès');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression du participant: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Événement ou participant non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Événements
     *
     * Afficher un événement
     *
     * Récupère les détails d'un événement spécifique par son UUID, incluant les participants.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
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
    public function show($uuid)
    {
        $event = $this->service->findEventByUuid($uuid);
        $event->load('recipients');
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
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam title string nullable Le nouveau titre. Max 255 caractères. Exemple: Réunion hebdo v2
     * @bodyParam description string nullable Nouvelle description. Exemple: Point sur les projets v2
     * @bodyParam type string nullable Nouveau type. Valeurs possibles: meeting, training. Exemple: training
     * @bodyParam status string nullable Nouveau statut. Valeurs possibles: draft, published, completed. Exemple: completed
     * @bodyParam location string nullable Nouveau lieu. Exemple: Salle B
     * @bodyParam start_time timestamp nullable Nouvelle date de début. Exemple: 2025-08-12T11:00:00Z
     * @bodyParam end_time timestamp nullable Nouvelle date de fin. Exemple: 2025-08-12T12:00:00Z
     * @bodyParam duration_minutes int nullable Nouvelle durée. Exemple: 60
     * @bodyParam participants_limit int nullable Nouvelle limite. Exemple: 15
     * @bodyParam host_id int nullable Nouvel ID de l'hôte. Exemple: 2
     * @bodyParam event_tags json nullable Nouveaux tags. Exemple: ["projet", "formation"]
     * @bodyParam created_by int nullable Nouvel ID de l'utilisateur créateur. Exemple: 1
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
     *     "host_id": 2,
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
    public function update(UpdateEventRequest $request, $uuid)
    {
        try {
            $updatedEvent = $this->service->updateEvent($uuid, $request->validated());
            return successResponse('Événement mis à jour avec succès', new EventResource($updatedEvent));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour de l\'événement: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Événements
     *
     * Supprimer un événement
     *
     * Supprime un événement spécifique par son UUID, en supprimant également les associations avec les participants.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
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
    public function destroy($uuid)
    {
        try {
            $this->service->deleteEvent($uuid);
            return successResponse('Événement supprimé avec succès');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression de l\'événement: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Événement non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Événements
     * @subgroup Gestion des rapports
     *
     * Créer un rapport pour un événement
     *
     * Crée un nouveau rapport pour un événement spécifique.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam summary string required Résumé. Exemple: Réunion productive
     * @bodyParam agenda_items json required Points de l'ordre du jour. Exemple: ["Point 1", "Point 2"]
     * @bodyParam decisions json required Décisions. Exemple: ["Décision 1"]
     * @bodyParam participants_list json required Liste des participants. Exemple: [1, 2]
     * @bodyParam satisfaction_rating int nullable Note de satisfaction (1-5). Exemple: 4
     * @bodyParam feedback_summary string nullable Résumé des retours. Exemple: Retours positifs
     * @bodyParam follow_up_actions json nullable Actions à suivre. Exemple: ["Action 1"]
     * @bodyParam tags json nullable Tags. Exemple: ["projet"]
     * @bodyParam document_path string nullable Chemin du document. Exemple: /uploads/report.pdf
     * @bodyParam attendance_sheet string nullable Feuille de présence. Exemple: /uploads/attendance.pdf
     * @bodyParam created_by int required ID de l'utilisateur créateur. Exemple: 1
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Rapport créé avec succès",
     *   "data": {
     *     "id": 1,
     *     "event_id": 1,
     *     "summary": "Réunion productive",
     *     "agenda_items": ["Point 1", "Point 2"],
     *     "decisions": ["Décision 1"],
     *     "participants_list": [1, 2],
     *     "satisfaction_rating": 4,
     *     "feedback_summary": "Retours positifs",
     *     "follow_up_actions": ["Action 1"],
     *     "tags": ["projet"],
     *     "document_path": "/uploads/report.pdf",
     *     "attendance_sheet": "/uploads/attendance.pdf",
     *     "created_by": 1,
     *     "created_at": "2025-08-12T09:10:00Z",
     *     "updated_at": "2025-08-12T09:10:00Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "summary": ["Le champ résumé est requis."]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function storeReport(StoreEventReportRequest $request, $uuid)
    {
        try {
            $report = $this->service->createReport($uuid, $request->all());
            Log::info('Rapport créé avec succès');
            return createdResponse('Rapport créé avec succès', new EventReportResource($report));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la création du rapport: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Événements
     *
     * Mettre à jour un rapport
     *
     * Met à jour un rapport en définissant le statut à "published".
     *
     * @authenticated
     * @urlParam uuid string required L'UUID du rapport. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Rapport mis à jour avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "status": "published"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Rapport non trouvé."
     * }
     */
    public function updateReport(UpdateEventReportRequest $request, $uuid)
    {
        try {
            $report = $this->service->updateReport($uuid, $request->all());
            Log::info('Rapport mis à jour avec succès');
            return successResponse('Rapport mis à jour avec succès', new EventReportResource($report));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour du rapport: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }



    /**
     * @group Administration - Événements
     *
     * Publier un événement
     *
     * Publie un événement en définissant la date de début à maintenant et le statut à "published".
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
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
    public function publish(PublishEventRequest $request, $uuid)
    {
        try {
            $event = $this->service->publishEvent($uuid, $request->validated());
            return successResponse('Événement publié avec succès', new EventResource($event));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la publication de l\'événement: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Événement non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Événements
     *
     * Démarrer un événement
     *
     * Démarre un événement en mettant is_started à true.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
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
    public function start($uuid)
    {
        try {
            $event = $this->service->startEvent($uuid);
            return successResponse('Événement démarré avec succès', new EventResource($event));
        } catch (\Throwable $e) {
            Log::error('Erreur lors du démarrage de l\'événement: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Événement non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Événements
     *
     * Archiver un événement
     *
     * Archive un événement en mettant is_archived à true.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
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
    public function archive($uuid)
    {
        try {
            $event = $this->service->archiveEvent($uuid);
            return successResponse('Événement archivé avec succès', new EventResource($event));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'archivage de l\'événement: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Événement non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Événements
     *
     * Désactiver un événement
     *
     * Désactive un événement en mettant is_active à false.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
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
    public function disable($uuid)
    {
        try {
            $event = $this->service->disableEvent($uuid);
            return successResponse('Événement désactivé avec succès', new EventResource($event));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la désactivation de l\'événement: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Événement non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }


    /**
     * Activer un événement
     *
     * Active un événement en mettant is_active à true.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Événement activé avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "is_active": true
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Événement non trouvé."
     * }
     */
    public function enable($uuid)
    {
        try {
            $event = $this->service->enableEvent($uuid);
            return successResponse('Événement activé avec succès', new EventResource($event));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'activation de l\'événement: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Événement non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Événements
     *
     * Compléter un événement
     *
     * Marque un événement comme terminé en mettant le statut à "completed".
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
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
    public function complete($uuid)
    {
        try {
            $event = $this->service->completeEvent($uuid);
            return successResponse('Événement complété avec succès', new EventResource($event));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la complétion de l\'événement: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Événement non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }
}
