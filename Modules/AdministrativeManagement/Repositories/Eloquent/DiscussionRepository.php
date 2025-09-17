<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Access\AuthorizationException;
use Modules\FileManagement\Services\DocumentService;
use Modules\AdministrativeManagement\Entities\Message;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\Discussion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Entities\MessageAttachment;
use Modules\AdministrativeManagement\Repositories\Contracts\DiscussionInterface;
use Modules\AdministrativeManagement\Transformers\Discussion\DiscussionResource;

class DiscussionRepository implements DiscussionInterface
{

    public function __construct(
        protected DocumentService $document_service
    ) {}

    public function all(Request $request): AnonymousResourceCollection
    {
        $user = auth()->user();

        if (!$user) {
            throw new AuthorizationException('Utilisateur non authentifié.', 401);
        }

        $user->loadMissing('roles');
        $isAdmin = $user->hasAnyRole(['admin', 'super_admin']);

        $query = Discussion::with(['employees', 'messages', 'messages.attachments'])
            ->orderBy('created_at', 'desc');

        if (!$isAdmin) {
            if (!$user->target) {
                throw new AuthorizationException('Accès non autorisé : aucun profil employé associé.', 403);
            }

            $employeeId = $user->target->id;
            $query->whereHas('employees', function ($q) use ($employeeId) {
                $q->where('employees.id', $employeeId);
            });
        }

        $allowedFields = [
            'title',
            'created_by',
            'description',
            'status',
            'is_active',
            'updated_by',
            'is_archived',
            'archived_at'
        ];

        $discussions = customMultipleResearch(
            $query,
            $request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page']),
            $allowedFields,
            'id'
        );

        return DiscussionResource::collection($discussions);
    }

    // public function all(Request $request): AnonymousResourceCollection
    // {
    //     //afficher les discussions des employés connectés, On renvoie les discussions auxquelles l'employé connecté est participant
    //     $query = Discussion::with(['employees', 'messages', 'messages.attachments'])
    //     ->whereHas('employees', function ($query) {
    //         $query->where('employees.id', auth()->user()->target->id);
    //     })
    //     ->orderBy('created_at', 'desc');    

    //     $discussions = customMultipleResearch(
    //         $query,
    //         $request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page']),
    //         ['title', 'created_by', 'description', 'status', 'is_active', 'updated_by', 'is_archived', 'archived_at'],
    //         'id'
    //     );

    //     return DiscussionResource::collection($discussions);
    // }

    public function create(array $data): Discussion
    {
        return Discussion::create($data);
    }

    public function findByUuid($uuid): Discussion
    {
        $discussion = Discussion::where('uuid', $uuid)->first();
        if (!$discussion) {
            throw new ModelNotFoundException('Discussion non trouvée.');
        }
        return $discussion;
    }

    public function findById($id): Discussion
    {
        $discussion = Discussion::where('id', $id)->first();
        if (!$discussion) {
            throw new ModelNotFoundException('Discussion non trouvée.');
        }
        return $discussion;
    }

    public function findMessageByUuid($uuid): Message
    {
        $message = Message::with(['attachments'])->where('uuid', $uuid)->first();
        if (!$message) {
            throw new ModelNotFoundException('Message non trouvé.');
        }
        return $message;
    }

    public function update(Discussion $discussion, array $data): Discussion
    {
        $discussion->update($data);
        return $discussion->refresh();
    }


    public function delete(Discussion $discussion): bool
    {
        return DB::transaction(function () use ($discussion) {
            // Supprimer les pièces jointes et leurs documents associés
            $messages = $discussion->messages()->with('attachments.document')->get();
            foreach ($messages as $message) {
                foreach ($message->attachments as $attachment) {
                    $document = $attachment->document()->first();
                    if ($document) {
                        $this->document_service->deleteDocument($document, 'messages_attachments');
                    }
                    $attachment->delete();
                }
                // Supprimer les documents polymorphiques liés aux messages
                $messageDocument = $message->document()->first();
                if ($messageDocument) {
                    $this->document_service->deleteDocument($messageDocument, 'messages_attachments');
                }
                $message->delete();
            }

            // Détacher les participants (table pivot employee_discussion)
            $discussion->employees()->detach();

            // Supprimer la discussion
            $discussion->delete();

            return true;
        });
    }




}
