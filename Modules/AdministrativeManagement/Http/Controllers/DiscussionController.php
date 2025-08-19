<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Services\DiscussionService;
use Modules\AdministrativeManagement\Http\Requests\SearchMessagesRequest;
use Modules\AdministrativeManagement\Http\Requests\AddParticipantsRequest;
use Modules\AdministrativeManagement\Http\Requests\Message\SendMessageRequest;
use Modules\AdministrativeManagement\Transformers\Discussion\DiscussionResource;
use Modules\AdministrativeManagement\Http\Requests\Message\UpdateMessagesRequest;
use Modules\AdministrativeManagement\Http\Requests\Discussion\StoreDiscussionRequest;

class DiscussionController extends Controller
{
    protected DiscussionService $service;

    public function __construct(DiscussionService $service)
    {
        $this->service = $service;
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Obtenir la liste des discussions
     * @authenticated
     * @queryParam per_page int Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15
     * @queryParam sort_by string Champ de tri. Valeurs possibles: created_at, updated_at. Par défaut: created_at
     * @queryParam sort_order string Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc
     * @response 200 { "success": true, "message": "Liste des discussions", "data": {...} }
     */
    public function index(Request $request)
    {

        $discussions = $this->service->getAllDiscussions($request);
        return successResponse('Liste des discussions', DiscussionResource::collection($discussions));
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Créer une discussion
     * @authenticated
     * @bodyParam title string required Titre de la discussion. Exemple: Réunion d'équipe
     * @bodyParam employee_ids array required IDs des employés participants. Exemple: [1, 2]
     * @response 201 { "success": true, "message": "Discussion créée", "data": {...} }
     * @response 422 { "success": false, "message": "Validation échouée", "errors": {...} }
     */
    public function store(StoreDiscussionRequest $request)
    {
        try {
            $discussion = $this->service->createDiscussion($request->validated());
            return successResponse('Discussion créée', new DiscussionResource($discussion), Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la création de la discussion: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Afficher une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Détails de la discussion", "data": {...} }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function show(string $discussion)
    {
        try {
            $discussion = $this->service->findByUuid($discussion);
            return successResponse('Détails de la discussion', new DiscussionResource($discussion));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la récupération de la discussion: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Discussion non trouvée.'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Mettre à jour une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam title string nullable Nouveau titre. Exemple: Réunion d'équipe v2
     * @bodyParam employee_ids array nullable Nouveaux IDs des employés. Exemple: [1, 3]
     * @response 200 { "success": true, "message": "Discussion mise à jour", "data": {...} }
     * @response 422 { "success": false, "message": "Validation échouée", "errors": {...} }
     */
    public function update(StoreDiscussionRequest $request, string $discussion)
    {
        try {
            $updatedDiscussion = $this->service->updateDiscussion($discussion, $request->validated());
            return successResponse('Discussion mise à jour', new DiscussionResource($updatedDiscussion));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour de la discussion: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Supprimer une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 204
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function destroy(string $discussion)
    {
        try {
            $this->service->deleteDiscussion($discussion);
            return response()->json(['success' => true, 'message' => 'Discussion supprimée.'], Response::HTTP_NO_CONTENT);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression de la discussion: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Obtenir tous les messages d'une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Liste des messages", "data": {...} }
     */
    public function getMessages(Request $request, string $discussion)
    {
        $perPage = $request->input('per_page', 10);
        $messages = $this->service->getMessages($discussion, $perPage);
        return successResponse('Liste des messages', $messages);
    }



    /**
     * @group Administration - Discussions
     * @subgroup Gestion des messages
     * Obtenir un message de discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Message récupéré", "data": {...} }
     */
    public function getMessage(string $discussion, string $message)
    {
        $message = $this->service->getMessage($discussion, $message);
        return successResponse('Message récupéré', $message);
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion des messages
     * Envoyer un message
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam content string required Contenu du message. Exemple: Bonjour tout le monde
     * @bodyParam attachments array nullable Chemins des pièces jointes. Exemple: ["/uploads/file1.pdf"]
     * @response 201 { "success": true, "message": "Message envoyé", "data": {...} }
     */
    public function sendMessage(SendMessageRequest $request, string $discussion)
    {
        try {
            $message = $this->service->sendMessage($discussion, $request->validated());
            return successResponse('Message envoyé', $message, Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'envoi du message: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des messages
     * Mettre à jour un message
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam content string nullable Nouveau contenu. Exemple: Message modifié
     * @bodyParam attachments array nullable Nouveaux chemins des pièces jointes. Exemple: ["/uploads/file2.pdf"]
     * @response 200 { "success": true, "message": "Message mis à jour", "data": {...} }
     */

    public function updateMessage(UpdateMessagesRequest $request, string $discussion, string $message)
    {
        try {
            $message = $this->service->updateMessage($message, $request->validated());
            return successResponse('Message mis à jour', $message);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour du message: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion des messages
     * Supprimer un message de discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Message récupéré", "data": {...} }
     */
    public function deleteMessage(string $discussion, string $message)
    {
        try {
            $message = $this->service->deleteMessage($discussion, $message);
            return successResponse('Message supprimé', $message);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression du message: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des participants
     * Ajouter des participants à une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employee_ids array required IDs des employés à ajouter. Exemple: [1, 2]
     * @response 200 { "success": true, "message": "Participants ajoutés", "data": {...} }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function addParticipants(AddParticipantsRequest $request, string $discussion)
    {
        try {
            $discussion = $this->service->addParticipants($discussion, $request->validated('employee_uuids'));
            return successResponse('Participants ajoutés', new DiscussionResource($discussion));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'ajout des participants: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion des participants
     * Supprimer un participant d'une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam employeeId int required L'ID de l\'employé à supprimer. Exemple: 1
     * @response 200 { "success": true, "message": "Participant supprimé", "data": {...} }
     * @response 404 { "success": false, "message": "Discussion ou participant non trouvé." }
     */
    public function removeParticipant(string $discussion, array $employeeUuid)
    {
        try {
            $discussion = $this->service->removeParticipant($discussion, $employeeUuid);
            return successResponse('Participant supprimé', new DiscussionResource($discussion));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression du participant: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Discussions
     * @subgroup Recherche
     * Rechercher des messages dans une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @queryParam query string required Terme de recherche dans les messages. Exemple: réunion
     * @response 200 { "success": true, "message": "Résultats de recherche", "data": [...] }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function searchMessages(SearchMessagesRequest $request, string $discussion)
    {
        try {
            $messages = $this->service->searchMessages($discussion, $request->validated('query'));
            return successResponse('Résultats de recherche', $messages);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la recherche des messages: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @group Administration - Discussions
     * @subgroup Gestion
     * Archiver une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Discussion archivée", "data": {...} }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function archive(string $discussion)
    {
        try {
            $discussion = $this->service->archiveDiscussion($discussion);
            return successResponse('Discussion archivée', new DiscussionResource($discussion));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'archivage de la discussion: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
