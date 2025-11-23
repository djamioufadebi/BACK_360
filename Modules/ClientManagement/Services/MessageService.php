<?php

namespace Modules\ClientManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Exceptions\BusinessRuleException;
use Modules\ClientManagement\Entities\Message;
use Modules\ClientManagement\Entities\Segment;
use Modules\ClientManagement\Emails\MessageMail;
use Modules\ClientManagement\Entities\ClientMessage;
use Modules\FileManagement\Services\DocumentService;
use Modules\ClientManagement\Repositories\Eloquent\ClientRepository;
use Modules\ClientManagement\Repositories\Eloquent\MessageRepository;

class MessageService
{
    public function __construct(
        protected MessageRepository $message_repository,
        protected ClientRepository $client_repository,
        protected DocumentService $document_service
    ) {}

    public function getAllMessages(Request $request)
    {
        return $this->message_repository->getAll($request);
    }

    public function getMessageByUuid($uuid): ClientMessage
    {
        return $this->message_repository->findByUuid($uuid);
    }

    public function getAppointmentById($id): ClientMessage
    {
        return $this->message_repository->findById($id);
    }

    public function createMessage($data): ClientMessage
    {
        return DB::transaction(function () use ($data) {
            $recipients = [];

            if (isset($data['segment_id'])) {
                $segment = Segment::find($data['segment_id']);
                if ($segment) {
                    $clients = $this->client_repository->getClientsBySegment($segment);
                    $recipients = array_merge($recipients, $clients->pluck('id')->toArray());
                }
            }

            if (isset($data['recipients'])) {
                $recipients = array_merge($recipients, (array)$data['recipients']);
            }

            $message_data = [
                'object' => $data['object'],
                'content' => $data['content'],
                'recipients' => array_unique($recipients),
                'segment_id' => $data['segment_id'] ?? null,
            ];

            $message = $this->message_repository->create($message_data);

            if (isset($data['attachments'])) {
                if (is_string($data['attachments'])) {
                    $data['attachments'] = [];
                } else {
                    foreach ($data['attachments'] as $file) {
                        $this->document_service->createDocument(
                            $message,
                            $file,
                            'message_attachments'
                        );
                    }
                }
            }

            return $message->fresh();
        });
    }

    public function publishMessage(ClientMessage $message): ClientMessage
    {
        if ($message->is_published) {
            throw new BusinessRuleException("Le message a déjà été publié.");
        }

        // On récupère les destinataires et les pièces jointes
        $recipients = $message->recipients;
        $attachments = $message->documents()->get()->all();

        // Boucle sur les destinataires pour envoyer les e-mails
        foreach ($recipients as $recipient_id) {
            $client = $this->client_repository->getClientById($recipient_id);
            if ($client) {
                $client_name = $client->first_name . ' ' . $client->last_name;

                Mail::to($client->email)->queue(
                    new MessageMail(
                        $message->object,
                        $message->content,
                        $attachments,
                        //$mailAttachments->all(),
                        $client_name
                    )
                );
            }
        }


        DB::transaction(function () use ($message) {
            $message->update([
                'is_published' => true,
                'sent_at' => now()
            ]);
        });

        return $message->fresh();
    }


    public function updateMessage(ClientMessage $message, array $data): ClientMessage
    {
        return DB::transaction(function () use ($message, $data) {

            $recipients = [];

            if (isset($data['segment_id'])) {
                $segment = Segment::find($data['segment_id']);
                if ($segment) {
                    $clients = $this->client_repository->getClientsBySegment($segment);
                    $recipients = array_merge($recipients, $clients->pluck('id')->toArray());
                }
            }

            if (isset($data['recipients'])) {
                $recipients = array_merge($recipients, (array)$data['recipients']);
            }

            // Si des destinataires sont fournis, mettre à jour le tableau final
            if (!empty($recipients)) {
                $data['recipients'] = array_unique($recipients);
            }

            $this->message_repository->update($message, $data);

            if (isset($data['attachments'])) {
                if (is_string($data['attachments'])) {
                    $data['attachments'] = [];
                }
                $this->syncAttachmentFiles($message, $data['attachments']);
            }

            return $message->refresh();
        });
    }


    public function deleteMessage(ClientMessage $message): bool
    {
        return DB::transaction(function () use ($message) {
            if ($message->is_published) {
                throw new BusinessRuleException("Ce message est déjà publié et ne peut pas être supprimé.");
            }

            if ($message->documents) {
                foreach ($message->documents as $document) {
                    $this->document_service->deleteDocument($document);
                }
            }

            return $this->message_repository->delete($message);
        });
    }

    private function syncAttachmentFiles(ClientMessage $message, $new_documents_data)
    {
        // Indexer les documents existants
        $existing_documents = $message->documents->keyBy('uuid');

        // Initialiser un tableau pour stocker les uuids des documents qui doivent être conservés.
        $documents_uuids_to_keep = [];

        foreach ($new_documents_data as $document_data) {

            if ($document_data instanceof UploadedFile) {
                $new_file = $document_data; // Le fichier est l'élément lui-même
                $document_uuid = null; // Pas d'UUID pour une nouvelle image de cette façon

            } elseif (is_array($document_data)) {
                $document_uuid = $document_data['uuid'] ?? null;
                $new_file = $document_data['document_path'] ?? null;
            } else {
                // Gérer les cas inattendus
                Log::warning('Données d\'image inattendues', ['data' => $document_data]);
                // Passer à la prochaine itération
                continue;
            }


            // Vérifier si le document existe déjà et si son uuid est fourni.
            if ($document_uuid && $existing_documents->has($document_uuid)) {
                // Ajouter le uuid du document à la liste de ceux à conserver.
                $documents_uuids_to_keep[] = $document_uuid;
            } elseif ($new_file instanceof \Illuminate\Http\UploadedFile) {

                // C'est un nouveau document à créer 
                $this->document_service->createDocument(
                    $message,
                    $new_file,
                    'message_attachments'
                );
            }
        }

        // Identifier les documents existants qui n'ont pas été traités
        // Ces documents sont considérés comme "supprimés" implicitement par l'utilisateur.
        $documents_to_delete = $existing_documents->filter(function ($doc) use ($documents_uuids_to_keep) {
            return !in_array($doc->uuid, $documents_uuids_to_keep);
        });

        // Si des documents doivent être supprimés
        if ($documents_to_delete->isNotEmpty()) {
            // Les supprimer un par un via le service de documents.
            foreach ($documents_to_delete as $doc) {
                $this->document_service->deleteDocument($doc);
            }
        }
    }
}
