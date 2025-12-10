<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class Site extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'code',
        'name',
        'type',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'latitude',
        'longitude',
        'start_date',
        'end_date',
        'status',
        'responsible_name',
        'is_active',
        'manager_id',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    
    public function getRouteKeyName()
    { 
        return 'uuid'; 
    }

    //manager_id
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function equipments()
    {
        return $this->hasMany(Equipment::class, 'current_site_id');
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
