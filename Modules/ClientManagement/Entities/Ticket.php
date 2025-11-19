<?php

namespace Modules\ClientManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\ClientManagement\Entities\Client;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'reference',
        'priority',
        'department_id',
        'object',
        'description',
        'client_id',
        'status',
        'created_by',
        'updated_by',
        'treated_by'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function executor()
    {
        return $this->belongsTo(Employee::class, 'treated_by');
    }
}
