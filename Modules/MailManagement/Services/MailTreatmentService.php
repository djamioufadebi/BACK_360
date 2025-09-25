<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
    public function __construct(protected MailTreatmentRepository $mail_treatment_repository, protected MailHistoryLogService $history_log_service, protected DocumentService $document_service) {}

    /**
     * Récupère tous les traitements d'un courrier
     *
     * @param MailAssignment $assignment
     * @return AnonymousResourceCollection
     */
    public function getAllMailTreatment(Request $request, MailAssignment $assignment) :AnonymousResourceCollection
    {
        return $this->mail_treatment_repository->all($request, $assignment);
    }

    public function storeTreatment(MailAssignment $assignment, array $data)
    {
        return DB::transaction(function () use ($assignment, $data) {
            // Créer l'enregistrement du traitement

            $data['mail_assignment_id'] = $assignment->id;

            $treatment = $this->mail_treatment_repository->create($data);

           
             // Gérer les pièces jointes si elles existent
             $attachmentCount = 0;
             if (!empty($data['attachments'])) {
                 foreach ($data['attachments'] as $file) {
                     // On utilise le DocumentService pour lier le fichier au traitement
                     $document = $this->document_service->createDocument($treatment, $file, 'mail_treatment_attachments');
                    if ($document) {
                        MailTreatmentAttachment::create([
                            'mail_treatment_id' => $treatment->id,
                            'file_path' => $document->document_path,
                            'file_name' => $document->document_title,
                            'file_size' => $document->document_size,
                            'file_type' => $document->document_type,
                        ]);
                    }
                    $attachmentCount++;
                 }
                 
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

            return $treatment->load('assignment', 'attachments'); 
       });
    }

    public function updateTreatment(MailTreatment $treatment, array $data): MailTreatment
    {

        return DB::transaction(function () use ($treatment, $data) {

                $data['mail_id'] = $treatment->mail_id;
                $data['mail_assignment_id'] = $treatment->mail_assignment_id;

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

    public function destroyTreatment(MailTreatment $treatment): MailTreatment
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
            return $treatment;
        });
    }

    public function validateTreatment(MailTreatment $treatment): MailTreatment
    {
        // Mettre à jour le statut de l'affectation
        $treatment->update([
            'status' => 'validated',
            'is_validated' => true,
            'validated_by' => auth()->user()->id,
            'validated_at' => now(),
        ]);

        // Mettre à jour le statut du courrier
        $treatment->mailItem->update([
            'status' => 'treated',
            'is_treated' => true,
            'treated_at' => now(),
        ]);

        // Logger l'action
        $this->history_log_service->logAction(
            $treatment->mailItem,
            MailActionType::VALIDATED->value,
            ['assignment_id' => $treatment->id],
            "Le traitement a été validé par {$treatment->user->full_name}."
        );
        
        return $treatment->load('attachments', 'assignment');
    }

    
}