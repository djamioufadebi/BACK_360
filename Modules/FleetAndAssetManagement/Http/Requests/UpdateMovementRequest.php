<?php

namespace Modules\FleetAndAssetManagement\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\FleetAndAssetManagement\Enums\PurposeType;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class UpdateMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        // Récupération de l'équipement
        $equipment = Equipment::where('uuid', $this->input('equipment_uuid'))->firstOrFail();
        $this->merge(['equipment_id' => $equipment->id]);

        $user = $this->user();
        $isCurrentDriver = $equipment->driver_id && $equipment->driver?->user?->id === $user->id;
        $mustChooseDriver = $user->hasPermissionTo('view_input_driver');

        // LOGIQUE TERRAIN INOV26
        if ($isCurrentDriver && !$mustChooseDriver) {
            $this->merge([
                'driver_id' => $equipment->driver_id,
                'driver_uuid' => $equipment->driver?->uuid
            ]);
        }

        // Conversion UUID → ID
        if ($this->filled('driver_uuid') && !$this->has('driver_id')) {
            $driver = Employee::where('uuid', $this->input('driver_uuid'))->first();
            $this->merge(['driver_id' => $driver?->id]);
        }

        if ($this->filled('from_site_uuid')) {
            $site = Site::where('uuid', $this->input('from_site_uuid'))->first();
            $this->merge(['from_site_id' => $site?->id]);
        }

        if ($this->filled('to_site_uuid')) {
            $site = Site::where('uuid', $this->input('to_site_uuid'))->first();
            $this->merge(['to_site_id' => $site?->id]);
        }
    }

    public function rules(): array
    {
        $equipment = Equipment::find($this->input('equipment_id'));
        $user = $this->user();
        $isCurrentDriver = $equipment?->driver?->user?->id === $user?->id;
        $hasViewInputPermission = $user->hasPermissionTo('view_input_driver');

        // Est-ce un moyen roulant ? : driver_id existe dans la base
        $isRollingEquipment = !is_null($equipment?->driver_id);

        // Conducteur obligatoire UNIQUEMENT si :
        // - C'est un moyen roulant
        // - ET l'utilisateur n'est PAS le conducteur actuel
        // - OU il a la permission view_input_driver 
        $driverRequired = $isRollingEquipment && ($hasViewInputPermission || !$isCurrentDriver);

        return [
            'equipment_id' => 'required|exists:equipments,id',
            'from_site_id' => 'nullable|exists:sites,id',
            'to_site_id'   => 'nullable|exists:sites,id',

            'driver_id' => [
                $driverRequired ? 'required' : 'nullable',
                'exists:employees,id'
            ],

            'purpose' => ['required', Rule::in(['transfer', 'maintenance', 'rental', 'repair', 'test', 'other'])],
            'started_at' => 'nullable|date',
            'ended_at' => 'nullable|date|after_or_equal:started_at',
            'odometer_start' => 'nullable|numeric',
            'odometer_end' => 'nullable|numeric|gte:odometer_start',
            'horameter_start' => 'nullable|numeric',
            'horameter_end' => 'nullable|numeric|gte:horameter_start',
            'fuel_used' => 'nullable|numeric',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'driver_id.required' => 'Vous devez sélectionner le conducteur responsable du déplacement (véhicule roulant).',
            'purpose.required' => 'Le motif du déplacement est obligatoire.',
            'ended_at.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
            'odometer_end.gte' => 'L\'odometre de fin doit être supérieur ou égal à l\'odometre de début.',
            'horameter_end.gte' => 'L\'horamètre de fin doit être supérieur ou égal à l\'horamètre de début.',
        ];
    }
}
