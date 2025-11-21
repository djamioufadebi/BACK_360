<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Mpociot\Reflection\DocBlock\Location;
use Modules\FileManagement\Entities\Document;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\FleetAndAssetManagement\Entities\Anomaly;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\LogbookEntry;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;
use Modules\FleetAndAssetManagement\Entities\EquipmentMovement;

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
        'metadata',
        'is_active',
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
    
    public function location()
    { 
        return $this->belongsTo(Location::class,'location_id'); 
    }

    public function logbookEntries() 
    { 
        return $this->hasMany(LogbookEntry::class); 
    }

    public function anomalies() 
    { 
        return $this->hasMany(Anomaly::class); 
    }

    public function currentHolder()
    { 
        return $this->belongsTo(User::class,'current_holder_id');
    }

    public function assignments()
    { 
        return $this->hasMany(EquipmentAssignment::class); 
    }

    public function maintenancePlans()
    { 
        return $this->hasMany(MaintenancePlan::class); 
    }

    public function movements() 
    { 
        return $this->hasMany(EquipmentMovement::class); 
    }

    public function maintenanceJobs() 
    { 
        return $this->hasMany(MaintenanceJob::class); 
    }


    

    public function document(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

    // public function documents()
    // { 
    //     return $this->morphMany(Document::class, 'target'); 
    // }


}
