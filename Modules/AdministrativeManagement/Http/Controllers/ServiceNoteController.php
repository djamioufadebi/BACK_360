<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Services\ServiceNoteService;
use Modules\AdministrativeManagement\Http\Requests\AddRecipientRequest;

use Modules\AdministrativeManagement\Http\Requests\RemoveRecipientRequest;
use Modules\AdministrativeManagement\Http\Requests\Note\PublishNoteRequest;
use Modules\AdministrativeManagement\Http\Requests\Note\StoreServiceNoteRequest;
use Modules\AdministrativeManagement\Http\Requests\Note\UpdateServiceNoteRequest;
use Modules\AdministrativeManagement\Transformers\ServiceNote\ServiceNoteResource;

class ServiceNoteController extends Controller
{
    protected ServiceNoteService $service_note;

    public function __construct(ServiceNoteService $service_note)
    {
        $this->service_note = $service_note;
    }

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
        $notes = $this->service_note->getAllNotes($request);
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
        try {
            $note = $this->service_note->createNote($request->validated());
            Log::info('Note créée avec succès');
            return createdResponse('Note créée avec succès', new ServiceNoteResource($note));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la création de la note: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
    public function show($uuid)
    {
        $note = $this->service_note->findNoteByUuid($uuid);
        $note->load('recipients');
        return successResponse('Détails de la note', new ServiceNoteResource($note));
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
    public function update(UpdateServiceNoteRequest $request, $uuid)
    {
        try {
            $updatedNote = $this->service_note->updateNote($uuid, $request->validated());
            return successResponse('Note mise à jour avec succès', new ServiceNoteResource($updatedNote));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour de la note: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
    public function destroy($uuid)
    {
        try {
            $this->service_note->deleteNote($uuid);
            return successResponse('Note supprimée avec succès');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression de la note: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Note non trouvée.'], Response::HTTP_NOT_FOUND);
        }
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
    public function publish(PublishNoteRequest $request, $uuid)
    {
        try {
            $note = $this->service_note->publishNote($uuid, $request->validated());
            return successResponse('Note publiée avec succès', new ServiceNoteResource($note));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la publication de la note: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Note non trouvée.'], Response::HTTP_NOT_FOUND);
        }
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
    public function disable($uuid)
    {
        try {
            $note = $this->service_note->disableNote($uuid);
            return successResponse('Note désactivée avec succès', new ServiceNoteResource($note));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la désactivation de la note: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Note non trouvée.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Notes de service
     *
     * Activer une note
     *
     * Active une note en mettant is_active à true.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Note activée avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "is_active": true
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Note non trouvée."
     * }
     */
    public function enable($uuid)
    {
        try {
            $note = $this->service_note->enableNote($uuid);
            return successResponse('Note activée avec succès', new ServiceNoteResource($note));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'activation de la note: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Note non trouvée.'], Response::HTTP_NOT_FOUND);
        }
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
    public function addRecipients(AddRecipientRequest $request, $uuid)
    {
        try {
            $note = $this->service_note->findNoteByUuid($uuid);
            $data = $request->validated();
            $note = $this->service_note->addParticipants($note, $data['employee_uuids']);
            return successResponse('Participants ajoutés avec succès', new ServiceNoteResource($note));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'ajout des participants: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Impossible d\'ajouter les participants.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
    public function removeRecipients(RemoveRecipientRequest $request, $uuid)
    {
        try {
            $note = $this->service_note->findNoteByUuid($uuid);
            $data = $request->validated();
            $note = $this->service_note->removeParticipants($note, $data['employee_uuids']);
            return successResponse('Participants retirés avec succès', new ServiceNoteResource($note));
        } catch (\Throwable $e) {
            Log::error('Erreur lors du retrait des participants: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Impossible de retirer les participants.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
        try {
            $count = $this->service_note->checkExpiredNotes();
            return successResponse('Vérification terminée', ['expired_count' => $count]);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la vérification manuelle des notes expirées: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
