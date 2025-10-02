<?php

namespace Modules\TaskManagement\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Traits\TrackUser;
use App\Traits\HasUuid;

class Comment extends Model
{
    use HasFactory, HasUuid, TrackUser;
    
    protected $fillable = [
        'body',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'body' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];



    /**
     * Get the parent commentable model (task, etc.).
     */
    public function commentable(): MorphTo
    {
        return $this->morphTo();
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
