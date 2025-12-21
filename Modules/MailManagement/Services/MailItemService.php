<?php

namespace Modules\MailManagement\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\FileManagement\Services\DocumentService;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Emails\MailSubmittedNotification;
use Modules\MailManagement\Emails\MailTransmittedToAssistantNotification;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Enums\MailActionType;
use Modules\MailManagement\Enums\MailStatus;
use Modules\MailManagement\Repositories\Eloquent\MailAssignmentRepository;
use Modules\MailManagement\Repositories\Eloquent\MailItemRepository;
use Spatie\Permission\Models\Permission;

class MailItemService
{
    public function __construct(protected MailItemRepository $mail_repository, protected DocumentService $document_service, protected MailHistoryLogService $history_log_service, protected MailAssignmentRepository $mail_assignment_repository) {}

    public function getAllMails(Request $request)
    {
        return $this->mail_repository->all($request);
    }

    public function getAssignedToMeMails(Request $request)
    {
        return $this->mail_repository->getAssignedToMeMailItems($request);
    }

    protected function getPresidentAndPresidentInterimIds(): array
    {
        $presidentAndPresidentInterimIds = User::role(['president', 'interim-president'])->pluck('id')->toArray();

        return $presidentAndPresidentInterimIds;
    }

    /**
     * Envoie une notification aux présidents.
     */
    public function sendNotification(MailItem $mail_item)
    {
        $perm = Permission::findByName('assign_mailitems', 'api');
        $ids = User::permission($perm)->pluck('id')->toArray();

        $usersData = User::whereIn('id', $ids)->get();

        foreach ($usersData as $user) {
            if ($user->email) {
                Mail::to($user->email)->send(new MailSubmittedNotification($mail_item, $user));
            }
        }
    }

    public function getById(int $id): ?MailItem
    {
        $mail = $this->mail_repository->findById($id);

        return $mail->fresh([
            'attachments',
            'sender',
            'recipient',
            'historyLogs',
            'assignments',
            'assignments.employees',
            'assignments.departments',
            'assignments.groups',
            'assignments.creator',
            'assignments.editor',
            'treatments.creator',
            'treatments.editor',
            'mailNature',
            'creator',
            'editor',
            'returnedBy',
            'inResponseTo',
            'inResponseTo.sender',
            'inResponseTo.recipient',
            'deliveryDocumentAttachment',
            ''
        ]);
    }

    public function findEmployeeById(int $id): ?Employee
    {
        return $this->mail_repository->findEmployeeById($id);
    }

    protected function defaultStatusForCreate(?string $mailType): string
    {
        if ($mailType === 'outgoing') {
            return 'draft';
        }
        else {
            return 'indexed';
        }
    }

    public function createMail(array $data): MailItem
    {

        $generatedData = generateInternalReference($data['mail_type']);

        return DB::transaction(function () use ($data, $generatedData) {

            $data['year'] = now()->year;

            $data['internal_reference'] = $generatedData['reference'];
            $data['number'] = $generatedData['number'];

            if (isset($data['sender_uuid']) && !empty($data['sender_uuid'])) {
                $data['sender_id'] = $this->mail_repository->findContactByUuid($data['sender_uuid'])->id;
            }

            if (isset($data['recipient_uuid']) && !empty($data['recipient_uuid'])) {
                $data['recipient_id'] = $this->mail_repository->findContactByUuid($data['recipient_uuid'])->id;
            }

            if (isset($data['assigne_to_id']) && !empty($data['assigne_to_id'])) {
                $data['assigne_to_id'] = $this->mail_repository->findEmployeeById($data['assigne_to_id'])->id;
            }

            // Déterminer le statut par défaut si non fourni : mettre le status en draft, si l'utilisateur n'a pas la permission "create_mailitems"
            if (isset($data['mail_type']) && !empty($data['mail_type'])) {
                $data['status'] = $this->defaultStatusForCreate($data['mail_type']);
            }

            // Résoudre l’entrant auquel on répond (si présent)
            if (!empty($data['in_response_to_uuid'])) {
                $parent = $this->mail_repository->findByUuid($data['in_response_to_uuid']);
                $data['in_response_to_mail_id'] = $parent->id;

                // mail sortant => expéditeur = destinataire de l’entrant (souvent l’organisation),
                // destinataire = expéditeur de l’entrant (l’interlocuteur externe).
                if (($data['mail_type'] ?? null) === 'outgoing') {
                    $data['sender_id'] = $data['sender_id'] ?? $parent->recipient_id;
                    $data['recipient_id'] = $data['recipient_id'] ?? $parent->sender_id;
                }
            }

            $mail = $this->mail_repository->create($data);

            // Log création + statut initial
            $this->history_log_service->logAction(
                $mail,
                MailActionType::CREATED->value,
                ['initial_status' => $data['status']],
                'Courrier créé avec le statut initial: '.$data['status'].'.'
            );
            // Traçabilité de la réponse (si applicable)
            if (!empty($data['in_response_to_mail_id'])) {
                if (defined(MailActionType::class.'::REPLY_LINKED')) {
                    $this->history_log_service->logAction(
                        $mail,
                        MailActionType::REPLY_LINKED->value,
                        ['in_response_to_mail_id' => $data['in_response_to_mail_id']],
                        'Créé en réponse à un courrier entrant.'
                    );
                }
            }

            return $mail->fresh(['attachments', 'sender', 'recipient', 'historyLogs']);
        });
    }

    public function updateMail(MailItem $mail, array $data): MailItem
    {
        return DB::transaction(function () use ($mail, $data) {
            if (isset($data['sender_uuid']) && ! empty($data['sender_uuid'])) {
                $data['sender_id'] = $this->mail_repository->findContactByUuid($data['sender_uuid'])->id;
            }
            if (isset($data['recipient_uuid']) && ! empty($data['recipient_uuid'])) {
                $data['recipient_id'] = $this->mail_repository->findContactByUuid($data['recipient_uuid'])->id;
            }

            if (isset($data['assigne_to_uuid']) && ! empty($data['assigne_to_uuid'])) {
                $data['assigne_to_id'] = $this->mail_repository->findEmployeeById($data['assigne_to_uuid'])->id;
            }

            // Résoudre l’entrant auquel on répond (si présent)
            if (! empty($data['in_response_to_uuid'])) {
                $parent = $this->mail_repository->findByUuid($data['in_response_to_uuid']);
                $data['in_response_to_mail_id'] = $parent->id;

                // mail sortant => expéditeur = destinataire de l’entrant (souvent l’organisation),
                // destinataire = expéditeur de l’entrant (l’interlocuteur externe).
                if (($data['mail_type'] ?? null) === 'outgoing') {
                    $data['sender_id'] = $data['sender_id'] ?? $parent->recipient_id;
                    $data['recipient_id'] = $data['recipient_id'] ?? $parent->sender_id;
                }
            }

            $mail->update($data);

            // Log de la mise à jour du mail
            $this->history_log_service->logAction(
                $mail,
                MailActionType::UPDATED->value,
                [],
                'Courrier mis à jour.'
            );

            // Traçabilité de la réponse (si applicable)
            if (! empty($data['in_response_to_mail_id'])) {
                if (defined(MailActionType::class.'::REPLY_LINKED')) {
                    $this->history_log_service->logAction(
                        $mail,
                        MailActionType::UPDATED_REPLY_LINKED->value,
                        ['in_response_to_mail_id' => $data['in_response_to_mail_id']],
                        'Mise à jour en réponse à un courrier entrant.'
                    );
                }
            }

            return $mail->fresh(['attachments', 'sender', 'recipient', 'historyLogs', 'assignee', 'submittedBy']);
        });
    }

    public function deleteMail(MailItem $mail): bool
    {
        return DB::transaction(function () use ($mail) {

            return $this->mail_repository->delete($mail);
        });
    }

    public function findByReferenceCode(string $referenceCode): ?MailItem
    {
        $mail = $this->mail_repository->findByReferenceCode($referenceCode);

        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy', 'assignments']);
    }

    public function findByUuid(string $uuid): MailItem
    {
        $mail = $this->mail_repository->findByUuid($uuid);

        return $mail->fresh([
            'document',
            'attachments',
            'sender',
            'recipient',
            'historyLogs',
            'submittedBy',
            'assignments',
            'treatments.creator',
            'treatments.editor',
            'mailNature',
            'creator',
            'editor',
            'returnedBy',
            'assignments.employees',
            'assignments.departments',
            'assignments.groups',
            'inResponseTo',
            'inResponseTo.sender',
            'inResponseTo.recipient',
        ]);
    }

    public function findContactByUuid(string $uuid): Contact
    {
        return $this->mail_repository->findContactByUuid($uuid);
    }

    public function submitMail(MailItem $mail_item): MailItem
    {

        return DB::transaction(function () use ($mail_item) {

            if (! $mail_item->is_submitted) {
                $mail_item->update(
                    [
                        'is_submitted' => true,
                        'submit_date' => now(),
                        'submitted_by' => auth()->user()->id,
                        'status' => 'submitted',
                    ]
                );
                $this->sendNotification($mail_item);
            } else {
                $mail_item->update(
                    [
                        'is_submitted' => false,
                        'submit_date' => null,
                        'submitted_by' => null,
                        'status' => 'indexed',
                    ]
                );
            }

            return $mail_item->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy']);
        });
    }

    public function disableMail(MailItem $mail): MailItem
    {
        if ($mail->is_active) {
            $mail->update(
                ['is_active' => false]
            );
        } else {
            $mail->update(
                ['is_active' => true]
            );
        }

        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy']);
    }

    public function markAsRead(MailItem $mail): MailItem
    {
        if (! $mail->is_read) {
            $mail->update(['is_read' => true]);
        } else {
            $mail->update(['is_read' => false]);
        }

        // Log de la modification du statut de lecture
        $this->history_log_service->logAction(
            $mail,
            MailActionType::READ_STATUS_CHANGED->value,
            ['from' => $mail->is_read ? 'unread' : 'read', 'to' => $mail->is_read ? 'read' : 'unread'],
            'Statut de lecture modifié.'
        );

        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy']);
    }

    /**
     * Clôture définitivement le cycle de traitement d'un courrier.
     */
    public function closeMail(MailItem $mail_item, array $data): MailItem
    {

        $decision = isset($data['decision']) ?? null;

        $mail_item->update([
            'status' => 'completed',
            'decision' => $decision,
        ]);

        $this->history_log_service->logAction(
            $mail_item,
            MailActionType::CLOSED->value,
            [
                'reason' => $decision,
                'clôturé par '.auth()->user()->first_name.' '.auth()->user()->last_name,
                'clôturé le '.now()->format('Y-m-d H:i:s'),
            ],
            'Le courrier a été clôturé.'
        );

        return $mail_item;
    }

    public function sendMail(MailItem $mail_item, array $data): MailItem
    {
        $reference_code = $data['reference_code'] ?? null;
        if ($mail_item->status !== 'sent') {
            $mail_item->update([
                'reference_code' => $reference_code,
                'status' => 'sent',
                'date_sent' => now(),
                'send_at' => now(),
            ]);

            $this->history_log_service->logAction(
                $mail_item,
                MailActionType::SENT->value,
                [],
                'Le courriel a été envoyé.'
            );
        } else {
            $mail_item->update([
                'reference_code' => $reference_code,
                'date_sent' => null,
                'send_at' => null,
                'status' => 'completed',
            ]);
            $this->history_log_service->logAction(
                $mail_item,
                MailActionType::CANCELED_SENT->value,
                [],
                'L\'envoi du courriel a été annulé.'
            );
        }

        return $mail_item;
    }

    //returnToCorrector
    public function returnForCorrection(MailItem $mail_item, array $data): MailItem
    {
        $mailitem = $this->mail_repository->returnMailForCorrection($mail_item, $data);

        $this->history_log_service->logAction(
                $mail_item,
                MailActionType::RETURNED_FOR_CORRECTION->value,
                [
                    'return_reason' => $data['return_reason'],
                    'returned_by' => auth()->user()->first_name.' '.auth()->user()->last_name,
                    'returned_at' => now()->format('Y-m-d H:i:s'),
                ],
                'Le courriel a été retourné pour correction au créateur.'
        );
        return $mailitem;
    }

    /**
     * Retourne un courrier à l'affectateur précédent ou au président.
     */
    protected function getPresidentUser(): ?User
    {
        return User::permission('assign_mailitems')->first();
    }

    public function returnMail(MailItem $mailItem, array $data): MailItem
    {
        return DB::transaction(function () use ($mailItem, $data) {

            $currentUser = auth()->user();
            $currentEmployee = $currentUser->target;

            $decision = $data['decision'] ?? null;
            $returnToPresident = (bool) ($data['return_to_president'] ?? false);

            // 1) Identifier la dernière affectation adressée au currentEmployee
            $lastAssignmentToMe = $mailItem->assignments()
                ->where(function ($query) use ($currentEmployee) {
                    // a) Assigné directement
                    $query->whereHas('employees', function ($q) use ($currentEmployee) {
                        $q->where('employees.id', $currentEmployee->id);
                    });
                    // b) Assigné à mon département dont je suis responsable
                    if ($currentEmployee->department) {
                        $query->orWhereHas('departments', function ($q) use ($currentEmployee) {
                            $q->where('departments.id', $currentEmployee->department->id)
                                ->where('departments.responsible_id', $currentEmployee->id);
                        });
                    }
                    // c) Assigné à un groupe auquel j’appartiens
                    if ($currentEmployee->groups()->exists()) {
                        $ids = $currentEmployee->groups()->pluck('groups.id');
                        $query->orWhereHas('groups', fn ($q) => $q->whereIn('groups.id', $ids));
                    }
                })
                ->latest()
                ->first();

            // 2) Construire la destination du retour (listes d'IDs pivot)
            $employeeIds = $data['employees'] ?? [];
            $departmentIds = $data['departments'] ?? [];
            $groupIds = $data['groups'] ?? [];

            if ($returnToPresident) {
                $employeeIds = $this->getPresidentEmployeesIds();
            } elseif (empty($employeeIds) && empty($departmentIds) && empty($groupIds)) {
                if ($lastAssignmentToMe && $lastAssignmentToMe->created_by) {
                    $assigner = User::find($lastAssignmentToMe->created_by);
                    if ($assigner && ($assigner->target instanceof Employee)) {
                        $employeeIds = [$assigner->target->id];
                    } else {
                        // Fallback président
                        $employeeIds = $this->getPresidentEmployeesIds();
                    }
                } else {
                    // Fallback président
                    $employeeIds = $this->getPresidentEmployeesIds();
                }
            }

            // 3) Mettre à jour le courrier
            $mailItem->update([
                'status' => 'returned',
                'returned_at' => now(),
                'returned_by' => $currentUser->id,
                'decision' => $decision,
            ]);

            // 4) Clore l’affectation actuelle si trouvée
            if ($lastAssignmentToMe) {
                $lastAssignmentToMe->update([
                    'status' => 'returned',
                    'returned_at' => now(),
                    'returned_by' => $currentUser->id,
                ]);
            }

            // 5) Créer la nouvelle affectation (avec pivots via repo)
            $newAssignmentData = [
                'parent_id' => $lastAssignmentToMe?->id,
                'instructions' => 'Courrier retourné pour correction. Raison : '.($decision ?? 'Non spécifiée.'),
                'priority' => $mailItem->priority,
                'status' => 'assigned',
                'employees' => $employeeIds,
                'departments' => $departmentIds,
                'groups' => $groupIds,
                'created_by' => $currentUser->id,
            ];

            $this->mail_assignment_repository->create($newAssignmentData, $mailItem);

            // 6) Log historique
            $this->history_log_service->logAction(
                $mailItem,
                MailActionType::RETURNED->value,
                [
                    'reason' => $decision,
                    'returned_by' => $currentUser->first_name.' '.$currentUser->last_name,
                    'employees' => $employeeIds,
                    'departments' => $departmentIds,
                    'groups' => $groupIds,
                    'returned_at' => now()->format('Y-m-d H:i:s'),
                ],
                'Courrier retourné.'
            );

            return $mailItem->fresh([
                'document',
                'attachments',
                'sender',
                'recipient',
                'historyLogs',
                'submittedBy',
                'returnedBy',
                'assignments',
                'assignments.employees',
                'assignments.departments',
                'assignments.groups',
            ]);
        });
    }

    protected function getPresidentEmployeesIds(): array
    {
        return User::role(['president', 'interim-president'])
            ->get()
            ->filter(fn ($u) => $u->target instanceof Employee)
            ->map(fn ($u) => $u->target->id)
            ->values()
            ->all();
    }

    public function replyContext(MailItem $mail_item): array
    {
        // Charger les infos nécessaires
        $mail_item->loadMissing(['sender', 'recipient']);

        // Suggestions par défaut : destinataire = expéditeur de l’entrant ; expéditeur = destinataire de l’entrant
        $suggestedSubject = filled($mail_item->subject) ? 'Re: '.$mail_item->subject : null;

        $mail_item_data = [
            'subject' => $suggestedSubject,
            'content' => null,
            'in_response_to_uuid' => $mail_item->uuid,
            'sender_contact' => $mail_item->recipient ? [
                'uuid' => $mail_item->recipient->uuid,
                'type' => $mail_item->recipient->type,
                'full_name' => $mail_item->recipient->full_name,
                'first_name' => $mail_item->recipient->first_name,
                'last_name' => $mail_item->recipient->last_name,
                'email' => $mail_item->recipient->email ?? null,
            ] : null,
            'recipient_contact' => $mail_item->sender ? [
                'uuid' => $mail_item->sender->uuid,
                'type' => $mail_item->sender->type,
                'full_name' => $mail_item->sender->full_name,
                'first_name' => $mail_item->sender->first_name,
                'last_name' => $mail_item->sender->last_name,
                'email' => $mail_item->sender->email ?? null,
            ] : null,
            'suggested_dates' => [
                'mail_date' => now()->toDateString(),
                'date_sent' => now()->toDateString(),
            ],
        ];

        // Tu peux aussi renvoyer un “résumé” de l’entrant pour l’UI
        $original = [
            'uuid' => $mail_item->uuid,
            'subject' => $mail_item->subject,
            'reference' => $mail_item->internal_reference ?? $mail_item->reference_code,
            'sender' => $mail_item->sender,
            'recipient' => $mail_item->recipient,
            'mail_date' => optional($mail_item->mail_date)?->toDateString(),
        ];

        return [
            'mail_item_data' => $mail_item_data,
            'original_summary' => $original,
        ];
    }

    public function finaliseOutgoing(MailItem $mail_item, array $data): MailItem
    {
        return DB::transaction(function () use ($mail_item, $data) {

            $file = $data['delivery_document'] ?? null;

            $ref = isset($data['delivery_document_ref']) ? trim((string) $data['delivery_document_ref']) : null;
            $note = isset($data['delivery_document_note']) ? trim((string) $data['delivery_document_note']) : null;

            $date = null;
            if (! empty($data['delivery_document_date'])) {
                $date = $this->parseFinaliseDateOrNull($data['delivery_document_date']);
            }

            if ($mail_item->is_finalised) {
                throw new \DomainException('Ce courrier est déjà finalisé.');
            }

            $payload = [
                'delivery_document_ref' => $ref,
                'delivery_document_date' => $date,
                'delivery_document_note' => $note,
                'is_finalised' => true,
                'status' => MailStatus::FINALISED,
                'finalised_by' => Auth::id(),
                'finalised_at' => now(),
            ];

            $mail_item = $this->mail_repository->finaliseOutgoing($mail_item, $payload);

            $deliveryDocumentAttachment = null;
            if ($file) {
                $deliveryDocumentAttachment = $this->mail_repository->storeAttachmentFor($mail_item, $file);
                $mail_item->update([
                    'delivery_document_attachment_id' => $deliveryDocumentAttachment->id,
                ]);
            }

            $this->history_log_service->logAction(
                $mail_item,
                MailActionType::FINALIZED->value,
                [
                    'delivery_document_attachment_id' => $deliveryDocumentAttachment?->id,
                    'delivery_document_ref' => $mail_item->delivery_document_ref,
                    'delivery_document_date' => optional($mail_item->delivery_document_date)->toDateTimeString(),
                ],
                $mail_item->delivery_document_note ?? 'Courrier finalisé avec décharge.'
            );

            return $mail_item->fresh([
                'document',
                'attachments',
                'sender',
                'recipient',
                'historyLogs',
                'submittedBy',
                'assignments',
                'deliveryDocumentAttachment',
            ]);
        });
    }

    protected function parseFinaliseDateOrNull($value): ?Carbon
    {
        try {
            if ($value instanceof \DateTimeInterface) {
                return Carbon::instance($value);
            }
            foreach (['Y-m-d H:i:s', 'Y-m-d', 'd/m/Y H:i', 'd/m/Y'] as $fmt) {
                try {
                    return Carbon::createFromFormat($fmt, (string) $value);
                } catch (\Throwable $e) {
                    // on tente le format suivant
                }
            }

            return Carbon::parse((string) $value);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getDirectionAssistant(): array
    {
        // Permission côté guard "api" (adapte si besoin)
        $perm = Permission::findByName('create_mailitems', 'api');

        // On récupère les Users qui ont cette permission
        $assistantUsers = User::permission($perm)
            ->with('target')
            ->get();

        // On extrait les IDs employés rattachés à ces users
        return $assistantUsers
            ->filter(fn ($u) => $u->target instanceof Employee)
            ->map(fn ($u) => $u->target->id)
            ->unique()
            ->values()
            ->all();
    }

    public function transmitToAssistant(MailItem $mail_item): MailItem
    {

        $mail_item->update(['status' => 'indexed']);

        $this->history_log_service->logAction(
            $mail_item,
            'transmitted_to_assistant',
            [
                'status' => 'indexed',
            ],
            'Courrier transmis à l’assistant(e) de direction pour soumission.'
        );

        $this->sendNotificationToDirectionAssistant($mail_item);

        return $mail_item->fresh([
            'document',
            'attachments',
            'sender',
            'recipient',
            'historyLogs',
            'assignments',
            'assignments.employees',
        ]);
    }

    public function sendNotificationToDirectionAssistant(MailItem $mail_item)
    {
        $perm = Permission::findByName('create_mailitems', 'api');
        $ids = User::permission($perm)->pluck('id')->toArray();

        $usersData = User::whereIn('id', $ids)->get();

        foreach ($usersData as $user) {
            if ($user->email) {
                Mail::to($user->email)->send(new MailTransmittedToAssistantNotification($mail_item, $user));
            }
        }
    }

    public function addAttachments(MailItem $mail_item, array $data): MailItem
    {
        return DB::transaction(function () use ($mail_item, $data) {

            foreach ($data['groups'] as $group) {
                $type = $group['attachment_type'];
                $typeName = $group['attachment_type_name'];
                $file = $group['attachment'];

                $attachmentData = [
                    'attachments' => [$file],
                    'attachment_type' => $type,
                    'attachment_type_name' => $typeName,
                ];

                $this->mail_repository->addResponseAttachments($mail_item, $attachmentData);

                $this->history_log_service->logAction(
                    $mail_item,
                    MailActionType::ATTACHMENTS_ADDED->value,
                    [
                        'type' => $type,
                        'name' => $typeName,
                        'file' => $file->getClientOriginalName(),
                    ],
                    "Ajout de la pièce « {$typeName} »"
                );
            }

            return $mail_item->fresh(['attachments', 'historyLogs']);
        });
    }
}

