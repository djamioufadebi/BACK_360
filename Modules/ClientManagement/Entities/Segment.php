<?php

namespace Modules\ClientManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Segment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title',
        'description',
        'clients_concerned',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'clients_concerned' => 'array',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName()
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

    
    
}
