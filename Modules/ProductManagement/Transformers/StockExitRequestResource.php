<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\ProductManagement\Transformers\StoreResource;
use Modules\ProductManagement\Enums\StockExitRequestStatus;
use Modules\FleetAndAssetManagement\Transformers\SiteResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\ProductManagement\Transformers\StockExitRequestItemResource;
use Modules\ProductManagement\Transformers\StockExitRequestListResource;

class StockExitRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $isValidationRequest = !is_null($this->stock_exit_request_id);
        return [
            'uuid' => $this->uuid,
            'reference' => $this->reference,
            'beneficiary' => new EmployeeResource($this->beneficiary),
            'store' => new StoreResource($this->whenLoaded('store')),
            'destination_site' => new SiteResource($this->whenLoaded('destinationSite')),
            'other_destination' => $this->destination,
            'beneficiary_name' => $this->beneficiary_name,
            'reason' => $this->reason,
            'project_code' => $this->project_code,
            'decision' => $this->decision,
            'observations' => $this->observations,
            'approver' => new UserResource($this->whenLoaded('approver')),
            'rejectedBy' => new UserResource($this->whenLoaded('rejectedBy')),
            'approved_at' => $this->approved_at,
            'rejected_at' => $this->rejected_at,
            'status' => $this->status,
            'status_label' => StockExitRequestStatus::getLabel($this->status),
            'rejection_reason' => $this->rejection_reason,
            'is_validation_request' => $isValidationRequest,
            // Items avec les deux quantités quand c'est une validation
            // 'items' => $this->whenLoaded('items', function () use ($isValidationRequest) {
            //     return $this->items->map(function ($item) use ($isValidationRequest) {
            //         $base = [
            //             'product' => [
            //                 'uuid' => $item->product->uuid ?? null,
            //                 'name' => $item->product->name ?? 'Produit inconnu',
            //                 'reference' => $item->product->reference ?? null,
            //                 'image_path' => $item->product->image_path ?? null,
            //             ],
            //             'requested_quantity' => (float) $item->requested_quantity,
            //             'comment' => $item->comment,
            //             'batch_number' => $item->batch_number,
            //             'expiry_date' => $item->expiry_date?->format('Y-m-d'),
            //         ];

            //         // Ajouter la quantité préparée uniquement pour les demandes de validation
            //         if ($isValidationRequest) {
            //             $base['prepared_quantity'] = (float) ($item->prepared_quantity ?? $item->delivered_quantity ?? 0);
            //             $base['delivered_quantity'] = (float) ($item->delivered_quantity ?? null);
            //         }

            //         return $base;
            //     });
            // }),
            'items' => StockExitRequestItemResource::collection(
                $this->whenLoaded('items')
            ),
            'parent_request' => $this->whenLoaded('parentRequest') ? new StockExitRequestResource($this->whenLoaded('parentRequest')) : null,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
