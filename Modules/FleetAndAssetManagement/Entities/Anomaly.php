<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Entities\LogbookEntry;

class Anomaly extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'equipment_id',
        'logbook_entry_id',
        'reported_by',
        'reported_at',
        'anomaly_date',
        'title',
        'description',
        'severity',
        'status',
        'resolved_at',
        'resolved_by',
        'created_by',
        'updated_by',   
        'created_at',
        'updated_at',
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

    public function logbook_entry()
    {
        return $this->belongsTo(LogbookEntry::class, 'logbook_entry_id');
    }

    public function reported_by()
    {
        return $this->belongsTo(Employee::class, 'reported_by');
    }

    public function resolved_by()
    {
        return $this->belongsTo(Employee::class, 'resolved_by');
    }

}
