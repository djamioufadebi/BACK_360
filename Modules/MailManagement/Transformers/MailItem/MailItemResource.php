<?php

namespace Modules\MailManagement\Transformers\MailItem;

use Modules\MailManagement\Enums\MailStatus;
use Modules\MailManagement\Enums\MailItemType;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\MailManagement\Enums\MailItemPriority;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\MailManagement\Enums\MailItemConfidentiality;
use Modules\MailManagement\Transformers\MailNatureResource;
use Modules\MailManagement\Transformers\MailTreatmentResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\MailManagement\Services\MailProcessingMetricsService;
use Modules\MailManagement\Transformers\MailAssignment\MailAssignmentResource;
use Modules\MailManagement\Transformers\MailAttachment\MailAttachmentResource;
use Modules\MailManagement\Transformers\MailHistoryLog\MailHistoryLogResource;

class MailItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {

        $user = auth()->user();
        // $can_treat = $this->canBeTreatedBy($user);
        // $can_return = $this->canReturnForCorrection($user);
        // $can_close = $this->canBeClosedBy($user);

        $metricsSrv = app(MailProcessingMetricsService::class);
        $metrics = $metricsSrv->compute($this->resource, $this->whenLoaded('historyLogs') ? $this->historyLogs : null);
        return [
            'uuid' => $this->uuid,
            'subject' => $this->subject,
            'reference_code' => $this->reference_code,
            'internal_reference' => $this->internal_reference,
            'status' => $this->status,
            'status_label' => MailStatus::getLabel($this->status),
            'mail_type' => $this->mail_type,
            'mail_type_label' => MailItemType::getLabel($this->mail_type),
            'in_response_to_mail_id' => $this->in_response_to_mail_id,
            'in_response_to' => $this->whenLoaded('inResponseTo', function () {
                return [
                    'uuid'      => $this->inResponseTo?->uuid,
                    'subject'   => $this->inResponseTo?->subject,
                    'mail_type' => $this->inResponseTo?->mail_type,
                    'mail_type_label' => MailItemType::getLabel($this->inResponseTo?->mail_type),
                    'reference_code' => $this->inResponseTo?->reference_code,
                    'internal_reference' => $this->inResponseTo?->internal_reference,
                    'priority' => $this->inResponseTo?->priority,
                    'priority_label' => MailItemPriority::getLabel($this->inResponseTo?->priority),
                    'confidentiality' => $this->inResponseTo?->confidentiality,
                    'confidentiality_label' => MailItemConfidentiality::getLabel($this->inResponseTo?->confidentiality),
                    'sender' => ContactResource::make($this->inResponseTo?->sender),
                    'recipient' => ContactResource::make($this->inResponseTo?->recipient),
                    'mail_date' => $this->inResponseTo?->mail_date
                ];
            }),
            'priority' => $this->priority,
            'priority_label' => MailItemPriority::getLabel($this->priority),
            'confidentiality' => $this->confidentiality,
            'confidentiality_label' => MailItemConfidentiality::getLabel($this->confidentiality),
            'sender'  => ContactResource::make($this->whenLoaded('sender')),
            'recipient'  => ContactResource::make($this->whenLoaded('recipient')),
            'mail_date' => $this->mail_date,
            'date_sent' => $this->date_sent,
            'date_received' => $this->date_received,
            'recipient_uuid' => $this->recipient_uuid,
            'in_response_to_uuid' => $this->in_response_to_uuid,
            'content' => $this->content,
            'decision' => $this->decision,
            'return_reason' => $this->return_reason,
            'returned_at' => $this->returned_at?->format('Y-m-d H:i:s'),
            'returned_by' => UserResource::make($this->whenLoaded('returnedBy')),
            // 'can_treat' => $can_treat,
                // 'can_return' => $can_return,
                // 'can_close' => $can_close,
            'is_archived' => $this->is_archived,
            'is_submitted' => $this->is_submitted,
            'submission_deadline' => $this->submission_deadline,
            'submit_date' => $this->submit_date,
            'mail_nature' => $this->whenLoaded('mailNature', fn() => MailNatureResource::make($this->whenLoaded('mailNature'))),
            'submitted_by' => UserResource::make($this->whenLoaded('submittedBy')),
            'attachments' => $this->whenLoaded('attachments', fn() => MailAttachmentResource::collection($this->attachments)),
            'history_logs' => $this->whenLoaded('historyLogs', fn() => MailHistoryLogResource::collection($this->historyLogs)),
            'assignments' => $this->whenLoaded('assignments', fn() => MailAssignmentResource::collection($this->assignments)),
            'treatments' => $this->whenLoaded('treatments', fn() => MailTreatmentResource::collection($this->treatments)),
            // --- NEW: fenêtre & durée de traitement calculées depuis l’historique
            'processing_started_at'       => $metrics['processing_started_at'],
            'processing_completed_at'     => $metrics['processing_completed_at'],
            'processing_duration_seconds' => $metrics['processing_duration_seconds'],
            'processing_duration_human'   => $metrics['processing_duration_human'],

            'is_finalized'  => (bool) $this->is_finalized,
            'finalized_by'  => $this->finalized_by,
            'finalized_at'  => optional($this->finalized_at)?->format('Y-m-d H:i:s'),

            'delivery_document_ref'  => $this->delivery_document_ref,
            'delivery_document_date' => optional($this->delivery_document_date)?->format('Y-m-d H:i:s'),
            'delivery_document_note' => $this->delivery_document_note,

            'delivery_document_attachment' => $this->whenLoaded('deliveryDocumentAttachment', function () {
                return [
                    'file_name' => $this->deliveryDocumentAttachment?->file_name,
                    'file_path' => $this->deliveryDocumentAttachment?->file_path,
                ];
            }),


            'response_attachments' => $this->whenLoaded('attachments', function () {
                return $this->attachments
                    ->filter(fn($att) => filled($att->attachment_type_name)) 
                    ->groupBy('attachment_type_name') 
                    ->map(function ($items) {
                        $first = $items->first();
                        return [
                            'type'      => $first->attachment_type,      
                            'type_name' => $first->attachment_type_name,
                            'files'     => MailAttachmentResource::collection($items),
                        ];
                    })->values();
            }),

            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
