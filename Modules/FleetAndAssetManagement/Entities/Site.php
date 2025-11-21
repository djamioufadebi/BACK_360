<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Site extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'code',
        'name',
        'type',
        'address',
        'city',
        'latitude',
        'longitude',
        'start_date',
        'end_date',
        'status',
        'manager_id',
        'created_by',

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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
