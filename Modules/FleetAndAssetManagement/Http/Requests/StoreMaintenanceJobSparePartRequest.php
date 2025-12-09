<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\FleetAndAssetManagement\Entities\SparePart;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;

class StoreMaintenanceJobSparePartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        // $hasMaintenanceJob = $this->has('maintenance_job_uuid');

        // if ($hasMaintenanceJob) {
        //     $maintenanceJob = MaintenanceJob::where('uuid', $this->maintenance_job_uuid)->first();
        //     $this->merge([
        //         'maintenance_job_id' => $maintenanceJob->id ?? null,
        //     ]);
        // }

        $hasSparePart = $this->has('spare_part_uuid');

        if ($hasSparePart) {
            $sparePart = SparePart::where('uuid', $this->spare_part_uuid)->first();
            $this->merge([
                'spare_part_id' => $sparePart->id ?? null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            // 'maintenance_job_id' => 'required|exists:maintenance_jobs,id',
            'spare_part_id' => 'required|exists:spare_parts,id',
            'description' => 'nullable',
            'quantity' => 'required|numeric|min:0.01',
            'unit_price' => 'required|numeric|min:0',
            'total_price' => 'nullable|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            // 'maintenance_job_id.exists' => 'La plannification de maintenance n\'existe pas',
            'spare_part_id.exists' => 'Le composant n\'existe pas',
            'quantity.min' => 'La quantité doit être supérieure à 0',
            'unit_price.min' => 'Le prix unitaire doit être supérieur à 0',
        ];
    }
}