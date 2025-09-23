<?php

namespace Modules\VisitorManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\VisitorManagement\Entities\Visit;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AccessZone extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'name', 'description', 'status', 'is_active', 'created_by', 'updated_by', 'created_at', 'updated_at'
    ];

    protected $casts = [    
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function accessLogs()
    {
        return $this->hasMany(AccessLog::class, 'zone_id');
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
