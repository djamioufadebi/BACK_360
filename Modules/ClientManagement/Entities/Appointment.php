<?php

namespace Modules\ClientManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\ClientManagement\Entities\Prospecting;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'appointment_date',
        'prospecting_id',
        'place',
        'subject',
        'status',
        'is_active',
        'created_by',
        'updated_by'
    ];


    protected $casts = [
        'appointment_date' => 'datetime',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function prospecting()
    {
        return $this->belongsTo(Prospecting::class);
    }
}
