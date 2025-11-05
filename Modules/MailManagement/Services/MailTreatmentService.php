<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Enums\MailActionType;
use Modules\MailManagement\Entities\MailTreatment;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\FileManagement\Services\DocumentService;
use Modules\MailManagement\Services\MailHistoryLogService;
use Modules\MailManagement\Entities\MailTreatmentAttachment;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\MailTreatmentRepository;

class MailTreatmentService
{
    use DynamicQueryTrait;
    public function __construct(protected MailTreatmentRepository $mail_treatment_repository, protected MailHistoryLogService $history_log_service, protected DocumentService $document_service) {}

    /**
     * Récupère tous les traitements d'un courrier
     *
     * @param MailItem $mail_item
     * @return AnonymousResourceCollection
     */
    public function getAllMailTreatment(Request $request, MailItem $mail_item): AnonymousResourceCollection
    {
        return $this->mail_treatment_repository->all($request, $mail_item);
    }

    // public function storeTreatment(MailItem $mail_item, array $data)
    // {
    //     return DB::transaction(function () use ($mail_item, $data) {

    //         $data['mail_item_id'] = $mail_item->id;
    //         $treatment = $this->mail_treatment_repository->create($data);

    //         // Gérer les pièces jointes si elles existent
    //         $attachmentCount = 0;
    //         if (isset($data['attachments']) && !empty($data['attachments'])) {
    //             Log::info("Tu es ici");
    //             foreach ($data['attachments'] as $file) {
    //                 Log::info('Tu es ici aussi' . $file);
    //                 $document = $this->document_service->createDocument($treatment, $file, 'mail_treatment_attachments');
    //                 if ($document) {
    //                     MailTreatmentAttachment::create([
    //                         'mail_treatment_id' => $treatment->id,
    //                         'file_path' => $document->document_path,
    //                         'file_name' => $document->document_title,
    //                         'file_size' => $document->document_size,
    //                         'file_type' => $document->document_type,
    //                     ]);
    //                 }
    //                 $attachmentCount++;
    //             }
    //         }

    //         // Mettre à jour le statut du courrier en cours de traitement dès que le premier traitement est ajouté
    //         $mail_item->update([
    //             'status' => 'in_progress',
    //         ]);


    //         // Logger cette action dans l'historique global du courrier
    //         $this->history_log_service->logAction(
    //             $mail_item,
    //             MailActionType::TREATMENT_STORED->value,
    //             [
    //                 'treatment_id' => $treatment->id,
    //                 'mail_item_id' => $mail_item->id,
    //                 'attachments_added' => $attachmentCount,
    //             ],
    //             "Nouveau traitement ajouté par " . auth()->user()->first_name . " avec {$attachmentCount} pièce(s) jointe(s)."
    //         );

    //         return $treatment->load('assignment', 'attachments', 'creator');
    //     });
    // }

    public function storeTreatment(MailItem $mail_item, array $data)
    {
        return DB::transaction(function () use ($mail_item, $data) {
            $mail = MailItem::whereKey($mail_item->id)->lockForUpdate()->firstOrFail();

            $isFirstTreatment = !$mail->treatments()->exists();

            $data['mail_item_id'] = $mail->id;
            $treatment = $this->mail_treatment_repository->create($data);

            $attachmentCount = 0;
            if (!empty($data['attachments'])) {
                foreach ($data['attachments'] as $file) {
                    $document = $this->document_service->createDocument($treatment, $file, 'mail_treatment_attachments');
                    if ($document) {
                        MailTreatmentAttachment::create([
                            'mail_treatment_id' => $treatment->id,
                            'file_path'  => $document->document_path,
                            'file_name'  => $document->document_title,
                            'file_size'  => $document->document_size,
                            'file_type'  => $document->document_type,
                        ]);
                    }
                    $attachmentCount++;
                }
            }

            if ($isFirstTreatment && $mail->status !== 'in_progress' && $mail->status !== 'completed') {
                $mail->update([
                    'status' => 'in_progress',
                    'processing_started_at' => now(),
                ]);
            }

            $this->history_log_service->logAction(
                $mail,
                MailActionType::TREATMENT_STORED->value,
                [
                    'treatment_id'       => $treatment->id,
                    'mail_item_id'       => $mail->id,
                    'attachments_added'  => $attachmentCount,
                    'is_first_treatment' => $isFirstTreatment,
                ],
                "Nouveau traitement ajouté par " . auth()->user()->first_name . " avec {$attachmentCount} pièce(s) jointe(s)."
            );

            return $treatment->load('assignment', 'attachments', 'creator');
        });
    }


    public function updateTreatment(MailTreatment $treatment, array $data): MailTreatment
    {

        return DB::transaction(function () use ($treatment, $data) {

            $data['mail_item_id'] = $treatment->mail_item_id;

            $this->mail_treatment_repository->update($treatment, $data);

            // Gérer les pièces jointes si elles existent
            $attachmentCount = 0;
            // Gestion du document
            $existingDocument = $treatment->documents()->first();

            if (isset($data['attachments']) && $data['attachments']) {
                foreach ($data['attachments'] as $attachment) {
                    $document = $this->document_service->updateDocument(
                        $existingDocument,
                        $treatment,
                        $attachment,
                        'mail_treatment_attachments'
                    );
                    MailTreatmentAttachment::create([
                        'mail_treatment_id' => $treatment->id,
                        'file_path' => $document->document_path,
                        'file_name' => $document->document_title,
                        'file_size' => $document->document_size,
                        'file_type' => $document->document_type,
                    ]);
                }
                $attachmentCount++;
            } elseif ($existingDocument) {
                $this->document_service->deleteDocument($existingDocument, 'mail_treatment_attachments');
                MailTreatmentAttachment::where('mail_treatment_id', $treatment->id)->delete();
            }
            // Ici, on ne change pas le statut, on logge juste le commentaire
            $this->history_log_service->logAction(
                $treatment->mailItem,
                MailActionType::COMMENT_ADDED->value,
                [
                    'assignment_id' => $treatment->id,
                    'comment' => $data['comment']
                ],
                "Nouveau commentaire de {$treatment->user->first_name} {$treatment->user->last_name}."
            );
            return $treatment->load('document', 'assignment');
        });
    }

    public function showTreatment(MailTreatment $treatment): MailTreatment
    {
        return $this->mail_treatment_repository->showTreatment($treatment);
    }

    public function destroyTreatment(MailTreatment $treatment): bool
    {

        return DB::transaction(function () use ($treatment) {
            $this->mail_treatment_repository->destroy($treatment);

            $attachments = MailTreatmentAttachment::where('mail_treatment_id', $treatment->id)->get();
            foreach ($attachments as $attachment) {
                $document = $attachment->document()->first();
                if ($document) {
                    $this->document_service->deleteDocument($document, 'mail_treatment_attachments');
                }
                $attachment->delete();
            }
            $treatmentDocument = $treatment->document()->first();
            if ($treatmentDocument) {
                $this->document_service->deleteDocument($treatmentDocument, 'mail_treatment_attachments');
            }
            // Ici, on ne change pas le statut, on logge juste le commentaire
            $this->history_log_service->logAction(
                $treatment->mailItem,
                MailActionType::COMMENT_DELETED->value,
                [
                    'assignment_id' => $treatment->id,
                ],
                "Commentaire supprimé par {$treatment->user->first_name} {$treatment->user->last_name}."
            );
            return true;
        });
    }


    public function submitTreatmentForValidation(MailTreatment $treatment): MailTreatment
    {
        return $this->forwardTreatment($treatment);
    }

    public function forwardTreatment(MailTreatment $treatment): MailTreatment
    {

        $treatment->update([
            'status' => 'pending_validation',
        ]);

        $this->history_log_service->logAction(
            $treatment->mailItem,
            MailActionType::TREATMENT_FORWARDED->value,
            ['treatment_id' => $treatment->id],
            "Le traitement a été transmis pour validation."
        );

        return $treatment;
    }

    public function validateTreatment(MailTreatment $treatment, array $data): MailTreatment
    {
        return DB::transaction(function () use ($treatment, $data) {

            $validation_comment = isset($data['validation_comment']) ? $data['validation_comment'] : null;
            // Mettre à jour le statut de l'affectation
            $treatment->update([
                'status' => 'validated',
                'is_validated' => true,
                'validated_at' => now(),
                'validation_comment' => $validation_comment,
            ]);

            // Mettre à jour le statut du courrier
            $treatment->mailItem->update([
                'status' => 'completed',
                'decision' => $validation_comment,
            ]);

            $this->history_log_service->logAction(
                $treatment->mailItem,
                MailActionType::TREATMENT_VALIDATED->value,
                ['treatment_id' => $treatment->id, 'validation_comment' => $validation_comment],
                "Le traitement a été validé."
            );

            return $treatment->load('attachments', 'assignment', 'mailItem');
        });
    }

    public function returnTreatment(MailTreatment $treatment, array $data): MailTreatment
    {
        // Mettre à jour le statut de l'affectation

        return DB::transaction(function () use ($treatment, $data) {

            $return_comment = isset($data['return_comment']) ? $data['return_comment'] : null;

            $treatment->update([
                'status' => 'returned',
                'is_returned' => true,
                'returned_at' => now(),
                'return_comment' => $return_comment,
            ]);

            // Mettre à jour le statut du courrier
            $treatment->mailItem->update([
                'status' => 'in_progress',
            ]);

            $this->history_log_service->logAction(
                $treatment->mailItem,
                MailActionType::TREATMENT_RETURNED->value,
                ['treatment_id' => $treatment->id],
                "Le traitement a été retourné."
            );

            return $treatment->load('assignment', 'mailItem');
        });
    }
}
