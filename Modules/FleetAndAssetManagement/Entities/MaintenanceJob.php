<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\MailManagement\Entities\Contact;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Entities\MaintenancePlan;

class MaintenanceJob extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'equipment_id',
        'maintenance_plan_id',
        'title',
        'type',
        'started_at',
        'ended_at',
        'workshop',
        'technician_id',
        'cost',
        'downtime_hours',
        'description',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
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

    public function maintenancePlan()
    {
        return $this->belongsTo(MaintenancePlan::class, 'maintenance_plan_id');
    }

    public function technician()
    {
        return $this->belongsTo(Contact::class, 'technician_id');
    }
}
