<?php

namespace Modules\VisitorManagement\Entities;

use App\Models\User;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Concerns\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AccessZone extends Model
{
    use HasFactory, HasUuids, TrackUser;

    protected $fillable = ['name', 'description', 'status', 'is_active'];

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
