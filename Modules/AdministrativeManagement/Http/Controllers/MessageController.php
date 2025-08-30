<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Entities\Message;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Services\MessagesService;
use Modules\AdministrativeManagement\Transformers\Message\MessageResource;
use Modules\AdministrativeManagement\Http\Requests\Message\SendMessageRequest;
use Modules\AdministrativeManagement\Http\Requests\Message\UpdateMessagesRequest;


class MessageController extends Controller
{

    public function __construct(protected MessagesService $message_service) {}

    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Obtenir tous les messages d'une discussion
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @queryParam per_page int nullable Nombre de messages par page. Exemple: 10
     * @response 200 { "success": true, "message": "Liste des messages", "data": [{ "uuid": "550e8400-e29b-41d4-a716-446655440000", "content": "Message de test", "sender": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "first_name": "John", "last_name": "Doe" }, "created_at": "2022-01-01T00:00:00.000000Z", "attachments": [{ "uuid": "550e8400-e29b-41d4-a716-446655440000", "path": "/uploads/file.pdf" }] }] }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     * @response 404 { "success": false, "message": "Messages non trouvés." }
     */
    public function index(Request $request, Discussion $discussion)
    {
        $messages = $this->message_service->getAllMessagesForDiscussion($discussion, $request);
        return successResponse('Liste des messages', MessageResource::collection($messages));
    }

    /**
     * @group Administration - Messages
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
     * "discussion_id": "550e8400-e29b-41d4-a716-446655440000",
     * "content": "Message de test",
     * "sender": {
     * "uuid": "550e8400-e29b-41d4-a716-446655440000",
     * "first_name": "John",
     * "last_name": "Doe"
     * },
     * "created_at": "2022-01-01T00:00:00.000000Z"
     * } }
     */
    public function store(SendMessageRequest $request, Discussion $discussion)
    {
        $message = $this->message_service->sendMessage($discussion, $request->validated());
        Log::info($message);
        return successResponse('Message envoyé', new MessageResource($message));
    }

    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Mettre à jour un message
     * @authenticated
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam content string nullable Nouveau contenu. Exemple: Message modifié
     * @bodyParam attachments array nullable Nouveaux chemins des pièces jointes. Exemple: ["/uploads/file2.pdf"]
     * @response 200 { "success": true, "message": "Message mis à jour", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "content": "Message modifié", "sender": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "first_name": "John", "last_name": "Doe" }, "created_at": "2022-01-01T00:00:00.000000Z" } }
     * @response 404 { "success": false, "message": "Message non trouvé." }
     */
    public function update(UpdateMessagesRequest $request, Message $message)
    {
        $updatedMessage = $this->message_service->updateMessage($message, $request->validated());
        return successResponse('Message mis à jour', new MessageResource($updatedMessage));
    }



    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Afficher un message
     * @authenticated
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Détails du message", "data": {...} }
     * @response 404 { "success": false, "message": "Message non trouvé." }
     */
    public function show(Discussion $discussion, Message $message)
    {
        if ($discussion->id !== $message->discussion_id) {
            throw new ModelNotFoundException('Message non trouvé.');
        }
        $message = $this->message_service->findByUuid($message->uuid);
        return successResponse('Détails du message', new MessageResource($message));
    }

    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Supprimer un message
     * @authenticated
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 204
     * @response 404 { "success": false, "message": "Message non trouvé." }
     */
  
    public function destroy(Discussion $discussion, Message $message)
    {
        if ($discussion->id !== $message->discussion_id) {
            throw new ModelNotFoundException('Message non trouvé.');
        }
        $this->message_service->deleteMessage($message);
        return successResponse('Message supprimé');
    }


    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Obtenir les messages non lus
     * @authenticated
     * @urlParam discussion string required L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Messages non lus", "data": [{...}] }
     * @response 404 { "success": false, "message": "Discussion non trouvée." }
     */
    public function getUnreadMessages(Discussion $discussion)
    {
        $unreadMessages = $this->message_service->getUnreadMessages($discussion);
        return successResponse('Messages non lus', MessageResource::collection($unreadMessages));
    }

    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Marquer un message comme lu
     * @authenticated
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Message marqué comme lu", "data": {...} }
     * @response 404 { "success": false, "message": "Message non trouvé." }
     */
    public function markMessageAsRead(Discussion $discussion, Message $message)
    {
        if ($discussion->id !== $message->discussion_id) {
            throw new ModelNotFoundException('Message non trouvé.');
        }
        $message = $this->message_service->markMessageAsRead($message);
        $customMessage = $message->read_at ? 'Message marqué comme lu' : 'Message marqué comme non lus';
        return successResponse($customMessage, new MessageResource($message));
    }

    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Désactiver un message
     * @authenticated
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Message désactivé", "data": {...} }
     * @response 404 { "success": false, "message": "Message non trouvé." }
     */
    public function disable(Discussion $discussion, Message $message)
    {
        if ($discussion->id !== $message->discussion_id) {
            throw new ModelNotFoundException('Message non trouvé.');
        }
        $disabledMessage = $this->message_service->disableMessage($message);
        $customMessage = $disabledMessage->is_active ? 'Message désactivé' : 'Message activé';
        return successResponse($customMessage, new MessageResource($disabledMessage));
    }


}
