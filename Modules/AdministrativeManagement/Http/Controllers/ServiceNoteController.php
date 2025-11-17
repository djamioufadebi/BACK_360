<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Entities\ServiceNote;
use Modules\AdministrativeManagement\Services\ServiceNoteService;
use Modules\AdministrativeManagement\Http\Requests\AddRecipientRequest;
use Modules\AdministrativeManagement\Http\Requests\RemoveRecipientRequest;
use Modules\AdministrativeManagement\Http\Requests\Note\PublishNoteRequest;
use Modules\AdministrativeManagement\Http\Requests\CancelServiceNoteRequest;
use Modules\AdministrativeManagement\Http\Requests\Note\StoreServiceNoteRequest;
use Modules\AdministrativeManagement\Http\Requests\Note\UpdateServiceNoteRequest;
use Modules\AdministrativeManagement\Transformers\ServiceNote\ServiceNoteResource;

class ServiceNoteController extends Controller
{
    public function __construct(protected ServiceNoteService $service_note_service) {}

    /**
     * @group Administration - Notes de service
     *
     * Obtenir toutes les notes
     *
     * Récupère la liste paginée des notes avec une recherche optionnelle par titre et une personnalisation de la pagination.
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
     *   "message": "Liste des notes",
     *   "data": {
     *     "data": [
     *       {
     *         "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *         "id": 1,
     *         "title": "Note hebdo",
     *         "content": "Réunion à 10h",
     *         "audience_type": "all",
     *         "published_at": "2025-08-12T10:00:00Z",
     *         "expiration_date": "2025-08-15T00:00:00Z",
     *         "created_by": 1,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z",
     *         "recipients": []
     *       }
     *     ],
     *     "links": {
     *       "first": "http://your-app.test/api/services-notes?page=1",
     *       "last": "http://your-app.test/api/services-notes?page=2",
     *       "prev": null,
     *       "next": "http://your-app.test/api/services-notes?page=2"
     *     },
     *     "meta": {
     *       "current_page": 1,
     *       "from": 1,
     *       "last_page": 2,
     *       "path": "http://your-app.test/api/services-notes",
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
        $notes = $this->service_note_service->getAllNotes($request);
        return successResponse('Liste des notes', ServiceNoteResource::collection($notes));
    }

    /**
     * @group Administration - Notes de service
     * Créer une note
     * Crée une nouvelle note avec les données fournies, en gérant les destinataires selon audience_type.
     * @authenticated
     * @bodyParam title string required Le titre de la note. Max 255 caractères. Exemple: Note hebdo
     * @bodyParam content string required Le contenu de la note. Exemple: Réunion à 10h
     * @bodyParam audience_type string nullable Type d'audience. Valeurs possibles: all, department, specific. Par défaut: all. Exemple: all
     * @bodyParam published_at timestamp nullable Date de publication. Exemple: 2025-08-12T10:00:00Z
     * @bodyParam expiration_date timestamp nullable Date d'expiration. Exemple: 2025-08-15T00:00:00Z
     * @bodyParam employee_ids array nullable IDs des employés pour audience_type=specific. Exemple: [1, 2]
     * @response 201 {
     *   "success": true,
     *   "message": "Note créée avec succès",
     *   "data": ServiceNoteResource
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "title": [
     *       "Le champ titre est obligatoire."
     *     ],
     *     "content": [
     *       "Le champ contenu est obligatoire."
     *     ]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function store(StoreServiceNoteRequest $request)
    {
        $note = $this->service_note_service->createNote($request->validated());
        $note->loadMissing(['recipients', 'document']);
        return createdResponse('Note créée avec succès', new ServiceNoteResource($note));
    }

    /**
     * @group Administration - Notes de service
     *
     * Afficher une note
     *
     * Récupère les détails d'une note spécifique par son UUID, incluant les destinataires.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Détails de la note",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "id": 1,
     *     "title": "Note hebdo",
     *     "content": "Réunion à 10h",
     *     "audience_type": "all",
     *     "published_at": "2025-08-12T10:00:00Z",
     *     "expiration_date": "2025-08-15T00:00:00Z",
     *     "created_by": 1,
     *     "created_at": "2025-08-12T09:00:00Z",
     *     "updated_at": "2025-08-12T09:00:00Z",
     *     "recipients": [
     *       {
     *         "id": 1,
     *         "uuid": "550e8400-e29b-41d4-a716-446655440001",
     *         "last_name": "Doe",
     *         "first_name": "John",
     *         "seen_at": "2025-08-12T10:30:00Z"
     *       }
     *     ]
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Note non trouvée."
     * }
     */
    public function show(ServiceNote $service_note)
    {
        $service_note->loadMissing(['recipients', 'document']);
        return successResponse('Détails de la note', new ServiceNoteResource($service_note));
    }
    

    /**
     * @group Administration - Notes de service
     * Mettre à jour une note
     * Met à jour les informations d'une note existante par son UUID, en gérant les destinataires.
     * @authenticated
     * @urlParam uuid string required L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam title string nullable Le nouveau titre de la note. Max 255 caractères. Exemple: Note hebdo mise à jour
     * @bodyParam content string nullable Le nouveau contenu. Exemple: Réunion reportée à 11h
     * @bodyParam audience_type string nullable Nouveau type d'audience. Valeurs possibles: all, department, specific. Exemple: department
     * @bodyParam published_at timestamp nullable Nouvelle date de publication. Exemple: 2025-08-12T11:00:00Z
     * @bodyParam expiration_date timestamp nullable Nouvelle date d'expiration. Exemple: 2025-08-16T00:00:00Z
     * @bodyParam employee_uuids array nullable IDs des employés à ajouter pour audience_type=specific. Exemple: ["550e8400-e29b-41d4-a716-446655440001", "550e8400-e29b-41d4-a716-446655440002"]
     * @bodyParam employee_uuids_to_remove array nullable IDs des employés à retirer. Exemple: ["550e8400-e29b-41d4-a716-446655440003"]
     * @response 200 {
     *   "success": true,
     *   "message": "Note mise à jour avec succès",
     *   "data": ServiceNoteResource
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {...}
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function update(Request $request, ServiceNote $service_note)
    {
        Log::info($request->all());
        Log::info($service_note);
        $service_note = $this->service_note_service->updateNote($service_note, $request->all());
        //$service_note = $this->service_note_service->updateNote($service_note, $request->validated());
        $service_note->loadMissing('recipients');
        return successResponse('Note mise à jour avec succès', new ServiceNoteResource($service_note));
    }


    /**
     * @group Administration - Notes de service
     *
     * Supprimer une note
     *
     * Supprime une note spécifique par son UUID, en supprimant également les associations avec les destinataires.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Note supprimée avec succès"
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Note non trouvée."
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Non autorisé."
     * }
     */
    public function destroy(ServiceNote $service_note)
    {
        $this->service_note_service->deleteNote($service_note);
        return successResponse('Note supprimée avec succès');
    }

    /**
     * @group Administration - Notes de service
     *
     * Publier une note
     *
     * Publie une note en définissant la date de publication à maintenant.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employee_uuids array nullable Les identifiants des employés à publier. Exemple: ["550e8400-e29b-41d4-a716-446655440001", "550e8400-e29b-41d4-a716-446655440002"]
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Note publiée avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "published_at": "2025-08-12T15:20:00Z"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Note non trouvée."
     * }
     */
    public function publish(PublishNoteRequest $request, ServiceNote $service_note)
    {
        $service_note->loadMissing('recipients');
        $publishedNote = $this->service_note_service->publishNote($service_note, $request->validated());
        $customMessage = $publishedNote->is_published ? 'Note publiée avec succès' : 'Note dépubliée avec succès';
        return successResponse($customMessage, new ServiceNoteResource($publishedNote));
    }


    /**
     * @group Administration - Notes de service
     *
     * Annuler une note
     *
     * Annule une note en mettant is_cancelled à true.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam observation string required La raison de l'annulation. Exemple: "Note annulée par erreur"
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Note annulée avec succès",
     *   "data": ServiceNoteResource
     * }
     */
    public function cancel(CancelServiceNoteRequest $request,ServiceNote $service_note)
    {
        $service_note = $this->service_note_service->cancelNote($service_note, $request->validated());
        return successResponse('Note annulée avec succès', new ServiceNoteResource($service_note));
    }


    /**
     * @group Administration - Notes de service
     *
     * Désactiver une note
     *
     * Désactive une note en mettant is_active à false.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Note désactivée avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "is_active": false
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Note non trouvée."
     * }
     */
    public function disable(ServiceNote $service_note)
    {
        $service_note = $this->service_note_service->disableNote($service_note);
        $customMessage = $service_note->is_active ? 'Note désactivée avec succès' : 'Note activée avec succès';
        return successResponse($customMessage, new ServiceNoteResource($service_note));
    }


    /**
     * @group Administration - Notes de service
     * Ajouter des destinataires à une note
     * Ajoute de nouveaux destinataires à une note existante.
     * @authenticated
     * @urlParam uuid string required L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employee_ids array required IDs des employés à ajouter. Exemple: [1, 2]
     * @response 200 {
     *   "success": true,
     *   "message": "Participants ajoutés avec succès",
     *   "data": ServiceNoteResource
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Impossible d'ajouter les participants."
     * }
     */
    public function addRecipients(AddRecipientRequest $request, ServiceNote $service_note)
    {
        $note = $this->service_note_service->addRecipients($service_note, $request->validated());
        return successResponse('Participants ajoutés avec succès', new ServiceNoteResource($note));
    }

    /**
     * @group Administration - Notes de service
     * Retirer des destinataires d'une note
     * Retire des destinataires spécifiques d'une note existante.
     * @authenticated
     * @urlParam uuid string required L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employee_ids array required IDs des employés à retirer. Exemple: [1, 2]
     * @response 200 {
     *   "success": true,
     *   "message": "Participants retirés avec succès",
     *   "data": ServiceNoteResource
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Impossible de retirer les participants."
     * }
     */
    public function removeRecipients(RemoveRecipientRequest $request, ServiceNote $service_note)
    {
        $note = $this->service_note_service->removeRecipients($service_note, $request->validated());
        return successResponse('Participants retirés avec succès', new ServiceNoteResource($note));
    }

    /**
     * @group Administration - Notes de service
     * Vérifier et désactiver les notes expirées manuellement
     * @authenticated
     * @response 200 {
     *   "success": true,
     *   "message": "Vérification terminée",
     *   "data": { "expired_count": 0 }
     * }
     */
    public function checkExpiredNotes()
    {
        $count = $this->service_note_service->checkExpiredNotes();
        return successResponse('Vérification terminée', ['expired_count' => $count]);
    }

    
}
