<?php

namespace Modules\VisitorManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\VisitorManagement\Entities\Visit;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Badge extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['badge_code', 'name', 'status', 'is_active', 'assigned_to_visit_id', 'issued_at', 'created_at', 'updated_at', 'created_by', 'updated_by'];

    protected $casts = [
        'issued_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function visit()
    {
        return $this->belongsTo(Visit::class, 'assigned_to_visit_id');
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
