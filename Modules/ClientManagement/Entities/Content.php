<?php

namespace Modules\ClientManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Content extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'type',
        'title',
        'content',
        'summary',
        'image_path',
        'tags',
        'status',
        'created_by',
        'updated_by',
        'url_link',
        'views_count',
        'published_at',
    ];

    protected $casts = [
        'content' => 'array',
        'tags' => 'array',
        'published_at' => 'datetime',
    ];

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
