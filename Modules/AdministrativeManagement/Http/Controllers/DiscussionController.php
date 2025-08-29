<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Services\DiscussionService;
use Modules\AdministrativeManagement\Http\Requests\SearchMessagesRequest;
use Modules\AdministrativeManagement\Http\Requests\AddParticipantsRequest;
use Modules\AdministrativeManagement\Transformers\Message\MessagesResource;
use Modules\AdministrativeManagement\Http\Requests\Message\SendMessageRequest;
use Modules\AdministrativeManagement\Transformers\Discussion\DiscussionResource;
use Modules\AdministrativeManagement\Http\Requests\Message\UpdateMessagesRequest;
use Modules\AdministrativeManagement\Http\Requests\Discussion\StoreDiscussionRequest;
use Modules\AdministrativeManagement\Http\Requests\Discussion\RemoveFromDiscussionRequest;

class DiscussionController extends Controller
{


    public function __construct(protected DiscussionService $service) {}


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Obtenir la liste des discussions
     * @authenticated
     * @queryParam per_page int Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15
     * @queryParam sort_by string Champ de tri. Valeurs possibles: created_at, updated_at. Par défaut: created_at
     * @queryParam sort_order string Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc
     * @response 200 { "success": true, "message": "Liste des discussions", "data": {
     * "data": [
     * {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "title": "Réunion d'équipe",
     * "employees": [
     * {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "first_name": "John",
     * "last_name": "Doe"
     * }
     * ]
     * }
     * ]
     * } }
     */
    public function index(Request $request)
    {
        $discussions = $this->service->getAllDiscussions($request);
        return successResponse('Liste des discussions', $discussions);
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Créer une discussion
     * @authenticated
     * @bodyParam title string required Titre de la discussion. Exemple: Réunion d'équipe
     * @bodyParam employees array required UUID des employés participants. Exemple: ["550e8400-e29b-41d4-a716-446655440000", "2d8833aa-9fab-4..."]
     * @response 201 { "success": true, "message": "Discussion créée", "data": {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "title": "Réunion d'équipe",
     * "employees": [
     * {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "first_name": "John",
     * "last_name": "Doe"
     * }
     * ]
     * } }
     * @response 422 { "success": false, "message": "Validation échouée", "errors": {...} }
     */
    public function store(StoreDiscussionRequest $request)
    {
        $discussion = $this->service->createDiscussion($request->validated());

        return successResponse('Discussion créée', new DiscussionResource($discussion));
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Afficher une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Détails de la discussion", "data": {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "title": "Réunion d'équipe",
     * "employees": [
     * {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "first_name": "John",
     * "last_name": "Doe"
     * }
     * ]
     * } }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function show(Discussion $discussion)
    {
        $discussion->loadMissing('employees');
        return successResponse('Détails de la discussion', new DiscussionResource($discussion));
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Mettre à jour une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam title string nullable Nouveau titre. Exemple: Réunion d'équipe v2
     * @bodyParam employees array nullable Nouveaux UUID des employés. Exemple: ["550e8400-e29b-41d4-a716-446655440000", "550e8400-e29b-41d4-a716-446655440000"]
     * @response 200 { "success": true, "message": "Discussion mise à jour", "data": {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "title": "Réunion d'équipe v2",
     * "employees": [
     * {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "first_name": "John",
     * "last_name": "Doe"
     * }
     * ]
     * } }
     * @response 422 { "success": false, "message": "Validation échouée", "errors": {
     * "title": ["Le titre est requis."],
     * "employees": ["Les UUID des employés sont requis."]
     * } }
     */
    public function update(StoreDiscussionRequest $request, Discussion $discussion)
    {
        $updatedDiscussion = $this->service->updateDiscussion($discussion, $request->validated());
        $updatedDiscussion->loadMissing('employees');
        return successResponse('Discussion mise à jour', new DiscussionResource($updatedDiscussion));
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
    public function destroy(Discussion $discussion)
    {
        $this->service->deleteDiscussion($discussion);
        return successResponse('Discussion supprimée');
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des discussions
     * Obtenir tous les messages d'une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Liste des messages", "data": {
     * "data": [
     * {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "content": "Message de test",
     * "sender": {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "first_name": "John",
     * "last_name": "Doe"
     * },
     * "created_at": "2022-01-01T00:00:00.000000Z"
     * }
     * ]
     * } }
     */
    public function getMessages(Request $request, Discussion $discussion)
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
     * @response 200 { "success": true, "message": "Message récupéré", "data": {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "content": "Message de test",
     * "sender": {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "first_name": "John",
     * "last_name": "Doe"
     * },
     * "created_at": "2022-01-01T00:00:00.000000Z"
     * } }
     * @response 404 { "success": false, "message": "Message non trouvé." }
     */
    public function getMessage(Discussion $discussion, Message $message)
    {
        $message = $this->service->getMessage($discussion, $message);
        return successResponse('Message récupéré', new MessagesResource($message));
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des messages
     * Envoyer un message
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam content string required Contenu du message. Exemple: Bonjour tout le monde
     * @bodyParam attachments array nullable Chemins des pièces jointes. Exemple: ["/uploads/file1.pdf"]
     * @response 201 { "success": true, "message": "Message envoyé", "data": {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "content": "Message de test",
     * "sender": {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "first_name": "John",
     * "last_name": "Doe"
     * },
     * "created_at": "2022-01-01T00:00:00.000000Z"
     * } }
     */
    public function sendMessage(SendMessageRequest $request, Discussion $discussion)
    {

        $message = $this->service->sendMessage($discussion, $request->validated());
        return successResponse('Message envoyé', $message);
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
     * @response 200 { "success": true, "message": "Message mis à jour", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "content": "Message modifié", "sender": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "first_name": "John", "last_name": "Doe" }, "created_at": "2022-01-01T00:00:00.000000Z" } }
     * @response 404 { "success": false, "message": "Message non trouvé." }
     */

    public function updateMessage(UpdateMessagesRequest $request, Discussion $discussion, Message $message)
    {
        $message = $this->service->updateMessage($message, $request->validated());
        $message->loadMissing('sender');
        return successResponse('Message mis à jour', $message);
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des messages
     * Supprimer un message de discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Message récupéré", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "content": "Message de test", "sender": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "first_name": "John", "last_name": "Doe" }, "created_at": "2022-01-01T00:00:00.000000Z" } }
     * @response 404 { "success": false, "message": "Message non trouvé." }
     */
    public function deleteMessage(Message $message)
    {
        $message->loadMissing('sender');
        $this->service->deleteMessage($message);
        return successResponse('Message supprimé', $message);
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des participants
     * Ajouter des participants à une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employees array required UUID des employés à ajouter. Exemple: ["550e8400-e29b-41d4-a716-446655440000", "550e8400-e29b-41d4-a716-446655440000"]
     * @response 200 { "success": true, "message": "Participants ajoutés", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "title": "Discussion de test", "employees": [{ "uuid": "550e8400-e29b-41d4-a716-446655440000", "first_name": "John", "last_name": "Doe" }] } }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function addParticipants(AddParticipantsRequest $request, Discussion $discussion)
    {
        $discussion = $this->service->addParticipants($discussion, $request->validated('employees'));
        return successResponse('Participants ajoutés', new DiscussionResource($discussion));
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des participants
     *
     * Supprimer un ou plusieurs participants d'une discussion
     *
     * Supprime un ou plusieurs participants d'une discussion en utilisant leurs UUIDs.
     *
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employees array required Les UUIDs des employés à supprimer. Exemple: ["550e8400-e29b-41d4-a716-446655440001", "2d8833aa-9fab-4..."]
     *
     * @response 200 {
     * "success": true,
     * "message": "Participant supprimé",
     * "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "title": "Discussion de test", "employees": [{ "uuid": "550e8400-e29b-41d4-a716-446655440000", "first_name": "John", "last_name": "Doe" }] }
     * }
     * @response 404 {
     * "success": false,
     * "message": "Discussion ou participant non trouvé."
     * }
     * @response 401 {
     * "success": false,
     * "message": "Non autorisé."
     * }
     * @response 422 {
     * "success": false,
     * "message": "Validation error",
     * "errors": {...}
     * }
     */
    public function removeParticipant(RemoveFromDiscussionRequest $request, Discussion $discussion)
    {
        $discussion = $this->service->removeParticipant($discussion, $request->validated()['employees']);
        return successResponse('Participant supprimé', new DiscussionResource($discussion));
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion des participants
     * Supprimer un ou plusieurs participants d'une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam employees array required Les UUIDs des employés à supprimer. Exemple: ["550e8400-e29b-41d4-a716-446655440001", "2d8833aa-9fab-4..."]
     * @response 200 {
     * "success": true,
     * "message": "Participant supprimé",
     * "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "title": "Discussion de test", "employees": [{ "uuid": "550e8400-e29b-41d4-a716-446655440000", "first_name": "John", "last_name": "Doe" }] }
     * }
     * @response 404 {
     * "success": false,
     * "message": "Discussion ou participant non trouvé."
     * }
     * @response 401 {
     * "success": false,
     * "message": "Non autorisé."
     * }
     * @response 422 {
     * "success": false,
     * "message": "Validation error",
     * "errors": {...}
     * }
     */
    public function removeParticipants(RemoveFromDiscussionRequest $request, Discussion $discussion,)
    {
        $discussion = $this->service->removeParticipant($discussion, $request->validated()['employees']);
        return successResponse('Participants supprimés', new DiscussionResource($discussion));
    }


    /**
     * @group Administration - Discussions
     * @subgroup Recherche
     * Rechercher des messages dans une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @queryParam query string required Terme de recherche dans les messages. Exemple: réunion
     * @response 200 { "success": true, "message": "Résultats de recherche", "data": [{ "uuid": "550e8400-e29b-41d4-a716-446655440000", "content": "Message de test", "sender": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "first_name": "John", "last_name": "Doe" }, "created_at": "2022-01-01T00:00:00.000000Z" } ] }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function searchMessages(SearchMessagesRequest $request, Discussion $discussion)
    {
        $messages = $this->service->searchMessages($discussion, $request->validated('query'));
        return successResponse('Résultats de recherche', $messages);
    }


    /**
     * @group Administration - Discussions
     * @subgroup Gestion
     * Archiver une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Discussion archivée", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "title": "Discussion de test", "employees": [{ "uuid": "550e8400-e29b-41d4-a716-446655440000", "first_name": "John", "last_name": "Doe" }] } }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function archive(Discussion $discussion)
    {
        $discussion = $this->service->archiveDiscussion($discussion);
        return successResponse('Discussion archivée', new DiscussionResource($discussion));
    }

    public function disable(Discussion $discussion) 
    {
        $discussion = $this->service->disableDiscussion($discussion);
        //personnaliser le message de reponse en fonction de l'etat de la discussion
        $message = $discussion->is_disabled ? 'Discussion désactivée' : 'Discussion activée';
        return successResponse($message, new DiscussionResource($discussion));
    }
    

}
