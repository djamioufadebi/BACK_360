<?php

namespace Modules\FleetAndAssetManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;

class MaintenancePlan extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'equipment_id',
        'equipment_type_id',
        'name',
        'type',
        'every_value',
        'every_unit',
        'next_due_km',
        'next_due_hours',
        'next_due_date',
        'last_done_at',
        'last_done_km',
        'last_done_hours',
        'is_active',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'next_due_date' => 'date',
        'last_done_at' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function getRouteKeyName()
    { 
        return 'uuid'; 
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    public function equipment_type()
    {
        return $this->belongsTo(EquipmentType::class, 'equipment_type_id');
    }
}
