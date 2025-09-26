<?php

namespace Modules\ProductManagement\Http\Controllers;


use Illuminate\Routing\Controller;
use Modules\ProductManagement\Enums\UnitManagement;
use Modules\ProductManagement\Transformers\UnitManagementResource;

class UnitManagementController extends Controller
{
    public function unitsManagement()
    {
        $units = UnitManagement::toArray();

        $formatted_units = [];
        foreach ($units as $value => $label) {
            $formatted_units[] = ['value' => $value, 'label' => $label];
        }

        return successResponse('Liste des unités de gestion', UnitManagementResource::collection($formatted_units));
    }
}
