<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Mpociot\Reflection\DocBlock\Location;
use Modules\HRManagement\Entities\Employee;
use Modules\FileManagement\Entities\Document;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\FleetAndAssetManagement\Entities\Site;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\FleetAndAssetManagement\Entities\Anomaly;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Modules\FleetAndAssetManagement\Entities\LogbookEntry;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;
use Modules\FleetAndAssetManagement\Entities\EquipmentStock;
use Modules\FleetAndAssetManagement\Entities\EquipmentMovement;

class Equipment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $table = 'equipments';

    protected $fillable = [
        'code',
        'equipment_type_id',
        'current_site_id',
        'current_holder_id',
        'department_id',
        'driver_id',
        'name',
        'brand',
        'model',
        'serial_number',
        'registration_number',
        'status',
        'characteristic',
        'metadata',
        'is_active',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $casts = [
        'metadata'=>'array',
        'characteristic'=>'array',
        'is_active'=>'boolean',
        'created_at'=>'datetime',
        'updated_at'=>'datetime'
    ];

    public function getRouteKeyName()
    { 
        return 'uuid'; 
    }

    public function equipmentType()
    { 
        return $this->belongsTo(EquipmentType::class,'equipment_type_id'); 
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function site()
    { 
        return $this->belongsTo(Site::class,'current_site_id'); 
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
        return $this->belongsTo(Employee::class,'current_holder_id');
    }

    public function driver()
    { 
        return $this->belongsTo(Employee::class,'driver_id');
    }

    public function department()
    { 
        return $this->belongsTo(Department::class,'department_id');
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

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

    public function stock(): HasOne
    {
        return $this->hasOne(EquipmentStock::class);
    }

    public function currentStock(): HasOne
    {
        return $this->hasOne(EquipmentStock::class)->latestOfMany();
    }

    //creator
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }


}
