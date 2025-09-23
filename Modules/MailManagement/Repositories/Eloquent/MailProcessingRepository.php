<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Entities\MailTreatment;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\FileManagement\Services\DocumentService;
use Modules\MailManagement\Transformers\MailTreatmentResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Http\Resources\MailAssignmentResource;

class MailProcessingRepository 
{
    public function __construct(protected DocumentService $document_service) {}
    
    public function getAllMailAssignments(MailAssignment $assignment): AnonymousResourceCollection
    {
        return MailTreatmentResource::collection($assignment->mailItem->assignments);
    }

    public function storeTreatment(MailAssignment $assignment, array $data)
    {
        return DB::transaction(function () use ($assignment, $data) {
        $treatment = MailTreatment::create([
            'mail_id' => $assignment->mail_id,
            'mail_assignment_id' => $assignment->id,
            'user_id' => auth()->id(),
            'comment' => $data['comment'],
        ]);

            // Gérer les pièces jointes si elles existent
            $attachmentCount = 0;
            if (!empty($data['attachments'])) {
                foreach ($data['attachments'] as $file) {
                    // On utilise le DocumentService pour lier le fichier au traitement
                    $this->document_service->createDocument($treatment, $file, 'mail_treatments_attachments');
                }
                $attachmentCount = count($data['attachments']);
            }   

            return $treatment;
        });
        
    }

    public function validateTreatment(MailTreatment $treatment)
    {
        return DB::transaction(function () use ($treatment) {
            $treatment->update([
                'status' => 'validated',
            ]);
            return $treatment;
        });
    }


    public function addComment(MailAssignment $assignment, string $comment): void
    {
        
    }

}