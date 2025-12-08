<?php

namespace Modules\VisitorManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Visit extends Model
{
    use HasFactory, HasUuid, TrackUser, SoftDeletes;

    protected $fillable = [
      'employee_visited_id', 'badge_id', 'purpose', 'notes',
        'checkin_time', 'checkout_time', 'status', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'checkin_time' => 'datetime',
        'checkout_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function visitors(): BelongsToMany
    {
        return $this->belongsToMany(
            Visitor::class,
            'visit_visitor',
            'visit_id',
            'visitor_id'
        )->withTimestamps();
    }

    public function employeeVisited()
    {
        return $this->belongsTo(Employee::class, 'employee_visited_id');
    }

    public function badge()
    {
        return $this->belongsTo(Badge::class, 'badge_id');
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
