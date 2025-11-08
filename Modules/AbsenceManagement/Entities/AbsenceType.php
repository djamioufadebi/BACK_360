<?php

namespace Modules\AbsenceManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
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
        'is_active',
        'metadata'
    ];

    protected $casts = [
        'requires_manager_approval'=>'boolean',
        'requires_hr_approval'=>'boolean',
        'affects_leave_balance'=>'boolean',
        'allow_fraction'=>'boolean',
        'exclude_weekends'=>'boolean',
        'exclude_holidays'=>'boolean',
        'is_active'=>'boolean',
        'metadata'=>'array',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];

    public function getRouteKeyName(): string { return 'uuid'; }
    

}
