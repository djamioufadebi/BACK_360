<?php

namespace Modules\VisitorManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visit extends Model
{
    use HasFactory, HasUuid, TrackUser;


    protected $fillable = [
        'visitor_id', 'employee_visited_id', 'purpose', 'checkin_time', 'checkout_time', 'status',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'checkin_time' => 'datetime',
        'checkout_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function visitor()
    {
        return $this->belongsTo(Visitor::class, 'visitor_id');
    }

    public function employeeVisited()
    {
        return $this->belongsTo(Employee::class, 'employee_visited_id');
    }

    public function badge()
    {
        return $this->hasOne(Badge::class, 'assigned_to_visit_id');
    }

    public function accessLogs()
    {
        return $this->hasMany(AccessLog::class, 'visit_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }


    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
    
}
