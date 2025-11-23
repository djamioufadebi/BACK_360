<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\HRManagement\Entities\Employee;

class EquipmentAssignment extends Model
{
    use HasFactory, HasUuid, TrackUser;
    
    protected $table = 'equipment_assignments';

    protected $fillable = [
        'equipment_id',
        'assignable_type',
        'assignable_id',
        'assigned_at',
        'returned_at',
        'horameter_start',
        'horameter_end',
        'odometer_start',
        'odometer_end',
        'notes',
        'created_by',
        'updated_by',
        'returned_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'returned_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function equipment()
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    // Polymorphisme
    public function assignable()
    {
        return $this->morphTo();
    }

    public function returnedBy()
    {
        return $this->belongsTo(Employee::class, 'returned_by');
    }
    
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
}
