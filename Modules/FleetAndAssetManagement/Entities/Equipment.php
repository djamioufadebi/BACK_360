<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;

class Equipment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'equipment_type_id',
        'location_id',
        'current_holder_id',
        'name',
        'brand',
        'model',
        'serial_number',
        'registration_number',
        'status',
        'purchase_date',
        'warranty_until',
        'hours_counter',
        'odometer',
        'metadata','
        is_active',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $casts = [
        'metadata'=>'array',
        'purchase_date'=>'date',
        'warranty_until'=>'date',
        'is_active'=>'boolean',
        'created_at'=>'datetime',
        'updated_at'=>'datetime'
    ];

    public function getRouteKeyName()
    { 
        return 'uuid'; 
    }

    public function type()
    { 
        return $this->belongsTo(EquipmentType::class,'equipment_type_id'); 
    }
    
    // public function location(){ return $this->belongsTo(\Modules\Fleet\Entities\Location::class,'location_id'); }
    // public function currentHolder(){ return $this->belongsTo(\App\Models\User::class,'current_holder_id'); }
    // public function assignments(){ return $this->hasMany(EquipmentAssignment::class); }
    // public function maintenanceOrders(){ return $this->hasMany(MaintenanceOrder::class); }
    // public function documents(){ return $this->morphMany(\Modules\Fleet\Entities\Document::class,'documentable'); }
    // public function usageLogs(){ return $this->hasMany(UsageLog::class); }
}
