<?php

namespace Modules\VisitorManagement\Entities;

use App\Models\User;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\VisitorManagement\Entities\Visit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Visitor extends Model
{
    use HasFactory, HasUuid, TrackUser, SoftDeletes;

    protected $fillable = [
        'full_name', 
        'email', 
        'phone', 
        'organization', 
        'status', 
        'identity_doc_type', 
        'identity_number',
        'is_active',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // public function visits()
    // {
    //     return $this->hasMany(Visit::class, 'visitor_id');
    // }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function visits(): BelongsToMany
    {
        return $this->belongsToMany(
            Visit::class,
            'visit_visitor',
            'visitor_id',
            'visit_id'
        )->withTimestamps();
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
