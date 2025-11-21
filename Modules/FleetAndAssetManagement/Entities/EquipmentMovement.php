<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\FleetAndAssetManagement\Entities\Site;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class EquipmentMovement extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $table = 'equipment_movements';

    protected $fillable = [
        'equipment_id',
        'from_site_id',
        'to_site_id',
        'driver_id',
        'started_at',
        'ended_at',
        'purpose',
        'odometer_start',
        'odometer_end',
        'horameter_start',
        'horameter_end',
        'fuel_used',
        'notes',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'fuel_used' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName()
    {
        return 'uuid';
    }


    public function equipment()
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    public function fromSite()
    {
        return $this->belongsTo(Site::class, 'from_site_id');
    }

    public function toSite()
    {
        return $this->belongsTo(Site::class, 'to_site_id');
    }

    public function driver()
    {
        return $this->belongsTo(Employee::class, 'driver_id');
    }



    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
