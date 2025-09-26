<?php

namespace Modules\InvoiceManagement\Transformers;

use Modules\HRManagement\Entities\Employee;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class CashBoxResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        // Convertit le contenu en une collection Laravel
        $employee_ids = collect($this->assignment)->flatten()->toArray();
        if (empty($employee_ids)) {
            $employees = collect();
        } else {
            $employees = Employee::whereIn('id', $employee_ids)->get();
        }

        return [
            'uuid' => $this->uuid,
            'code' => $this->code,
            'name' => $this->name,
            'balance' => round($this->balance),
            'type' => $this->type,
            'country' => $this->country,
            'assignment' => EmployeeResource::collection($employees),
            'status' => $this->status,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
