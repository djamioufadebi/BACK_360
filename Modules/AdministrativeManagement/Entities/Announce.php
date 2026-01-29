<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\FileManagement\Entities\Document;

class Announce extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'priority',
        'category',
        'visibility_scope',
        'target_departments',
        'published_by',
        'publish_at',
        'expiration_date',
        'is_archived',
        'file_path',
        'is_cancelled',
        'observation',
        'created_by',
        'updated_by',
        'status',
        'is_published',
        'is_active',
        'is_archived',
        'cancelled_at',
    ];

    protected $casts = [
        'publish_at' => 'datetime',
        'target_departments' => 'array',
        'expiration_date' => 'datetime',
        'is_published' => 'boolean',
        'is_active' => 'boolean',
        'is_cancelled' => 'boolean',
        'is_archived' => 'boolean',
        'cancelled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function publishedBy()
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function document(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
    

}
