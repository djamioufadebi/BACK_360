<?php

namespace Modules\MailManagement\Services;

use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Enums\MailActionType;
use Modules\MailManagement\Entities\MailTreatment;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\FileManagement\Services\DocumentService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\MailProcessingRepository;

class MailProcessingService 
{
    public function __construct(protected MailProcessingRepository $mail_processing_repository, protected MailHistoryLogService $history_log_service, protected DocumentService $document_service) {}
    
    /**
     * Récupère tous les traitements d'un courrier
     *
     * @param MailAssignment $assignment
     * @return AnonymousResourceCollection
     */
    public function getAllMailAssignments(MailAssignment $assignment) :AnonymousResourceCollection
    {
        return $this->mail_processing_repository->getAllMailAssignments($assignment);
    }

    /**
     * Enregistre un traitement sur un courrier
     *
     * @param MailAssignment $assignment
     * @param array $data
     * @return MailTreatment
     */
    public function storeTreatment(MailAssignment $assignment, array $data)
    {
        return DB::transaction(function () use ($assignment, $data) {
            // Créer l'enregistrement du traitement
            
            
            $treatment = MailTreatment::create([
                'mail_id' => $assignment->mail_id,
                'mail_assignment_id' => $assignment->id,
                'user_id' => auth()->id(),
                'comment' => $data['comment'],
            ]);

            $this->mail_processing_repository->storeTreatment($assignment, $data);
           
             // Gérer les pièces jointes si elles existent
             $attachmentCount = 0;
             if (!empty($data['attachments'])) {
                 foreach ($data['attachments'] as $file) {
                     // On utilise le DocumentService pour lier le fichier au traitement
                     $this->document_service->createDocument($treatment, $file, 'mail_treatments_attachments');
                 }
                 $attachmentCount = count($data['attachments']);
             }

            // Logger cette action dans l'historique global du courrier
            $this->history_log_service->logAction(
                $assignment->mailItem,
                MailActionType::TREATMENT_STORED->value,
                [
                    'treatment_id' => $treatment->id,
                    'assignment_id' => $assignment->id,
                    'attachments_added' => $attachmentCount,
                ],
                "Nouveau traitement ajouté par " . auth()->user()->first_name . " avec {$attachmentCount} pièce(s) jointe(s)."
            );

            return $treatment;

        });
    }

    public function startProcessing(MailAssignment $assignment): void
    {
        // Mettre à jour le statut de l'affectation
        $assignment->update(['status' => 'in_progress']);
        
        // Logger l'action
        $this->history_log_service->logAction(
            $assignment->mailItem,
            MailActionType::PROCESSING_STARTED->value,
            ['assignment_id' => $assignment->id],
            "Le traitement a été démarré par {$assignment->assignedTo->full_name}."
        );
    }

    public function completeProcessing(MailAssignment $assignment): void
    {
        // Mettre à jour le statut de l'affectation
        $assignment->update(['status' => 'completed']);

        // Logger l'action
        $this->history_log_service->logAction(
            $assignment->mailItem,
            MailActionType::PROCESSED->value,
            ['assignment_id' => $assignment->id],
            "Le traitement a été complété par {$assignment->assignedTo->full_name}."
        );
    }

    public function addComment(MailAssignment $assignment, string $comment): void
    {
        $this->mail_processing_repository->addComment($assignment, $comment);
        // Ici, on ne change pas le statut, on logge juste le commentaire
        $this->history_log_service->logAction(
            $assignment->mailItem,
            MailActionType::COMMENT_ADDED->value,
            [
                'assignment_id' => $assignment->id,
                'comment' => $comment
            ],
            "Nouveau commentaire de {$assignment->assignedTo->full_name}."
        );
    }


    public function validateTreatment(MailTreatment $treatment): void
    {
        // Mettre à jour le statut de l'affectation
        $treatment->update([
            'status' => 'validated',
        ]);

        // Mettre à jour le statut du courrier
        $treatment->mailItem->update([
            'status' => 'validated',
        ]);
        //mettre à jour le traitement

        $treatment->update([
            'status' => 'validated',
        ]);

        // Logger l'action
        $this->history_log_service->logAction(
            $treatment->mailItem,
            MailActionType::VALIDATED->value,
            ['assignment_id' => $treatment->id],
            "Le traitement a été validé par {$treatment->user->full_name}."
        );
        
        
    }

}