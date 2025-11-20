<?php

namespace Modules\ClientManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Modules\ClientManagement\Entities\Message;
use Modules\ClientManagement\Entities\ClientMessage;
use Modules\ClientManagement\Services\MessageService;
use Modules\ClientManagement\Http\Requests\MessageRequest;
use Modules\ClientManagement\Transformers\MessageResource;
use Modules\ClientManagement\Http\Requests\UpdateMessageRequest;

/**
 * @group Gestion des Messages
 *
 * Ces points de terminaisons permettent de gérer les Messages avec les clients.
 */
class MessageController extends Controller
{
    public function __construct(protected MessageService $message_service) {}

    /**
     * Obtenir tous les messages
     *
     * Ce point de terminaison permet d'accéder à la liste des messages.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $messages = $this->message_service->getAllMessages($request);

        return successResponse('Liste des messages', MessageResource::collection($messages));
    }

    /**
     * Créer un message
     *
     * Ce point de terminaison permet à l'employée de créer un message.
     *
     */
    public function store(MessageRequest $request)
    {
        $validated = $request->validated();
        $message = $this->message_service->createMessage($validated);
        return createdResponse('Message enregistré avec succès', new MessageResource($message));
    }

    /**
     * Obtenir le détail d'un message
     *
     * Ce point de terminaison permet d'avoir le détail d'un message.
     *
     * @authenticated
     *
     */
    public function show(ClientMessage $message)
    {
        return successResponse('Détail message', new MessageResource($message));
    }


    /**
     * Obtenir la mise à jour d'un message
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'un message.
     *     
     */
    public function update(UpdateMessageRequest $request, ClientMessage $message)
    {
        Log::info($request->validated());
        $message = $this->message_service->updateMessage($message, $request->validated());
        return successResponse('Message mis à jour avec succès', new MessageResource($message));
    }

    /**
     * Obtenir la suppression d'un message
     *
     * Ce point de terminaison permet de supprimer un message.
     *
     * @authenticated
     */
    public function destroy(ClientMessage $message)
    {
        $this->message_service->deleteMessage($message);
        return successResponse('Message supprimé avec succès');
    }

    /**
     * Publier un message
     *
     * Ce point de terminaison permet de publier un message.
     *
     * @authenticated
     *
     */
    public function publish(ClientMessage $message)
    {
        $message = $this->message_service->publishMessage($message);
        return successResponse('Message publié avec succès', new MessageResource($message));
    }

   
}
