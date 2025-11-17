<?php

namespace Modules\AbsenceManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AbsenceManagement\Enums\AbsenceStatus;
use Modules\AccessManagement\Transformers\UserResource;

class AbsenceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request): array
    {
        $employee = $this->whenLoaded('employee');
        $type     = $this->whenLoaded('type');

        return [
            'uuid'          => $this->uuid,

            'employee' => $this->when($employee, [
                'id'        => $employee?->id,
                'uuid'      => $employee?->uuid,
                'matricule' => $employee?->matricule ?? null,
                'first_name'=> $employee?->first_name,
                'last_name' => $employee?->last_name,
                'full_name' => trim(($employee?->first_name ?? '').' '.($employee?->last_name ?? '')),
                'email'     => $employee?->email,
                'phone'     => $employee?->phone ?? null,
                'department'=> $employee?->department?->name ?? null,
            ]),

            'type' => $this->when($type, new AbsenceTypeResource($this->type)),

            // Fenêtre + fractionnement
            'start_date'    => $this->start_date?->format('Y-m-d H:i:s'),
            'periods'       => $this->when($this->periods, $this->periods),
            'business_days' => $this->whenNotNull($this->business_days),
            'requested_days' => $this->whenNotNull($this->requested_days),
            'end_date'      => $this->end_date?->format('Y-m-d H:i:s'),
            'return_date'   => $this->return_date?->format('Y-m-d'),

            // Métadonnées de contenu
            'reason'                 => $this->when($this->reason, $this->reason),
            'comment'                => $this->when($this->comment, $this->comment),
            'contact_phone'          => $this->when($this->contact_phone, $this->contact_phone),
            'destination'            => $this->when($this->destination, $this->destination),
            'address_during_absence' => $this->when($this->address_during_absence, $this->address_during_absence),

            // Statut & jalons
            'status'        => $this->status,
            'status_label'  => AbsenceStatus::getLabel($this->status),
            'requested_at'  => $this->requested_at?->format('Y-m-d H:i:s'),

            // Approvals
            'manager' => $this->when($this->manager, [
                'id'         => $this->manager?->id,
                'first_name' => $this->manager?->first_name,
                'last_name'  => $this->manager?->last_name,
                'email'      => $this->manager?->email,
            ]),
            'manager_approved_at' => $this->manager_approved_at?->format('Y-m-d H:i:s'),

            'hr' => $this->when($this->hr, [
                'id'         => $this->hr?->id,
                'first_name' => $this->hr?->first_name,
                'last_name'  => $this->hr?->last_name,
                'email'      => $this->hr?->email,
            ]),
            'hr_approved_at' => $this->hr_approved_at?->format('Y-m-d H:i:s'),

            'replacement' => $this->when($this->replacement, [
                'id'         => $this->replacement?->id,
                'first_name' => $this->replacement?->first_name,
                'last_name'  => $this->replacement?->last_name,
                'email'      => $this->replacement?->email,
            ]),

            // Rejet / Annulation
            'rejected_by'     => $this->rejected_by,
            'rejected_at'     => $this->rejected_at?->format('Y-m-d H:i:s'),
            'rejected_reason' => $this->when($this->rejected_reason, $this->rejected_reason),
            'canceled_by' => $this->canceled_by,
            'canceled_at' => $this->canceled_at?->format('Y-m-d H:i:s'),

            'justification_required'     => (bool) $this->justification_required,
            'justification_received_at'  => $this->justification_received_at?->format('Y-m-d H:i:s'),

            'attachments' => AbsenceAttachmentResource::collection(
                $this->whenLoaded('attachments') ?? collect()
            ),
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

}
