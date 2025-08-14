<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Repositories\DiscussionRepository;

class DiscussionService
{
    protected DiscussionRepository $repository;

    public function __construct(DiscussionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createDiscussion(array $data)
    {
        try {
            $discussion = $this->repository->create($data);
            $this->repository->syncEmployees($discussion->uuid, $data['employee_ids']);
            return $discussion->load('employees');
        } catch (Exception $e) {
            Log::error('Erreur lors de la création de la discussion: ' . $e->getMessage());
            throw new Exception('Impossible de créer la discussion.');
        }
    }

    public function getMessages(string $discussionUuid)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            return $discussion->messages;
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des messages: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les messages.');
        }
    }

    public function sendMessage(string $discussionUuid, array $data)
    {
        try {
            $discussion = $this->repository->findByUuid($discussionUuid);
            if (!$discussion) {
                throw new Exception('Discussion non trouvée.');
            }
            $data['sender_id'] = auth()->id();
            $message = $this->repository->createMessage($discussionUuid, $data);
            if (isset($data['attachments'])) {
                $this->repository->attachFiles($message->id, $data['attachments']);
            }
            return $message->load('attachments');
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'envoi du message: ' . $e->getMessage());
            throw new Exception('Impossible d\'envoyer le message.');
        }
    }
}
