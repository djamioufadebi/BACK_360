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

class LogbookEntry extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'equipment_id',
        'driver_id',
        'log_date',
        'site_id',
        'destination',
        'work_performed',
        'odometer_start',
        'odometer_end',
        'horameter_start',
        'horameter_end',
        'fuel_added_liters',
        'fuel_price_per_liter',
        'fuel_cost',
        'metadata',
        'observations',
        'anomaly_reported',
        'signature',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',

    ];

    protected $casts = [
        'log_date' => 'datetime',
        'metadata' => 'array',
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

    public function driver()
    {
        return $this->belongsTo(Employee::class, 'driver_id');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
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
