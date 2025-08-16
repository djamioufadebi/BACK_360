<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Services\MessagesService;
use Modules\AdministrativeManagement\Http\Requests\SendMessageRequest;
use Modules\AdministrativeManagement\Transformers\Message\MessagesResource;

class MessageController extends Controller
{
    protected MessagesService $service;

    public function __construct(MessagesService $service)
    {
        $this->service = $service;
    }

    //index
    //index
    public function index(Request $request)
    {
        try {
            $messages = $this->service->getAllMessages();
            return successResponse('Liste des messages', MessagesResource::collection($messages));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la récupération des messages: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * @group Administration - Messages
     * @subgroup Gestion des messages
     * Afficher un message
     * @authenticated
     * @urlParam message string required L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Détails du message", "data": {...} }
     */
    public function show(string $message)
    {
        try {
            $message = $this->service->findByUuid($message);
            return successResponse('Détails du message', new MessagesResource($message));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la récupération du message: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Message non trouvé.'], Response::HTTP_NOT_FOUND);
        }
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
    public function update(SendMessageRequest $request, string $message)
    {
        try {
            $updatedMessage = $this->service->updateMessage($message, $request->validated());
            return successResponse('Message mis à jour', new MessagesResource($updatedMessage));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour du message: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
    public function destroy(string $message)
    {
        try {
            $this->service->deleteMessage($message);
            return successResponse('Message supprimé', [], Response::HTTP_NO_CONTENT);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression du message: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Message non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

    public function markMessageAsRead(string $discussion, string $message)
    {
        try {
                $message = $this->service->markMessageAsRead($message);
                return successResponse('Message marqué comme lu', $message);
        } catch (\Throwable $e) {
                Log::error('Erreur lors de la marque comme lu du message: ' . $e->getMessage());
                return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getUnreadMessages(string $discussion)
    {
        try {
            $unreadMessages = $this->service->getUnreadMessages($discussion);
            return successResponse('Messages non lus', $unreadMessages);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la récupération des messages non lus: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function disableMessage(string $discussion, string $message)
    {
        try {
            $disabledMessage = $this->service->disableMessage($message);
            return successResponse('Message désactivé', new MessagesResource($disabledMessage));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la désactivation du message: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function enableMessage(string $discussion, string $message)
    {
        try {
            $enabledMessage = $this->service->enableMessage($message);
            return successResponse('Message activé', new MessagesResource($enabledMessage));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de l\'activation du message: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}
