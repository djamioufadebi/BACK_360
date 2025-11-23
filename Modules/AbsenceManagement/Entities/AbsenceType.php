<?php

namespace Modules\AbsenceManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\AbsenceManagement\Entities\Absence;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AbsenceType extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'name',
        'code',
        'description',
        'requires_manager_approval',
        'requires_hr_approval',
        'justification_policy',               
        'justification_threshold_hours',      
        'affects_leave_balance',              
        'allow_fraction',                     
        'exclude_weekends',
        'exclude_holidays',
        'max_days_per_request',
        'max_days_per_year',
        'default_duration_days',
        'requires_replacement',
        'is_active',
        'metadata',
        'attachments_natures',
        'justify_required',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'requires_manager_approval'=>'boolean',
        'requires_hr_approval'=>'boolean',
        'affects_leave_balance'=>'boolean',
        'allow_fraction'=>'boolean',
        'exclude_weekends'=>'boolean',
        'exclude_holidays'=>'boolean',
        'requires_replacement'=>'boolean',
        'is_active'=>'boolean',
        'justify_required'=>'boolean',
        'metadata'=>'array',
        'attachments_natures'=>'array',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',

    ];

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    //creator
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    //updater
    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Route key name
    public function getRouteKeyName(): string 
    { 
        return 'uuid'; 
    }
    

}
