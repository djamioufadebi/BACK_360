<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Services\MessagesService;
use Modules\AdministrativeManagement\Transformers\Message\MessagesResource;
use Modules\AdministrativeManagement\Http\Requests\Message\UpdateMessagesRequest;


class MessageController extends Controller
{


    public function __construct(protected MessagesService $service) {}

    //index
    public function index(Request $request)
    {

        $messages = $this->service->getAllMessages($request);
        return successResponse('Liste des messages', MessagesResource::collection($messages));
    }


    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Afficher un message
     * @authenticated
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Détails du message", "data": {...} }
     */
    public function show(Message $message)
    {
        $message = $this->service->findByUuid($message);
        return successResponse('Détails du message', new MessagesResource($message));
    }

    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Mettre à jour un message
     * @authenticated
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam content string nullable Nouveau contenu. Exemple: Message modifié
     * @response 200 { "success": true, "message": "Message mis à jour", "data": {...} }
     */
    public function update(UpdateMessagesRequest $request, Message $message)
    {
        $updatedMessage = $this->service->updateMessage($message, $request->validated());
        return successResponse('Message mis à jour', new MessagesResource($updatedMessage));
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
    public function destroy(Message $message)
    {
        $this->service->deleteMessage($message);
        return successResponse('Message supprimé', [], Response::HTTP_NO_CONTENT);
    }

    public function markMessageAsRead(Message $message)
    {
        $message = $this->service->markMessageAsRead($message);
        return successResponse('Message marqué comme lu', $message);
    }

    /*public function getUnreadMessages(Message $message)
    {
        $unreadMessages = $this->service->getUnreadMessages($message);
        return successResponse('Messages non lus', $unreadMessages);
    }*/

    public function disableMessage(Message $message)
    {
        $disabledMessage = $this->service->disableMessage($message);
        return successResponse('Message désactivé', new MessagesResource($disabledMessage));
    }

    public function enableMessage(Message $message)
    {
        $enabledMessage = $this->service->enableMessage($message);
        return successResponse('Message activé', new MessagesResource($enabledMessage));
    }
}
