<?php

namespace Modules\ClientManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\FileManagement\Entities\Document;
use Modules\ClientManagement\Entities\Segment;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClientMessage extends Model
{
     use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'sent_at',
        'object',
        'content',
        'recipients',
        'segment_id',
        'is_published',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'recipients' => 'json',
        'is_published' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Un message est créé par un utilisateur.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Obtenez toutes les pièces jointes pour le message.
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

    public function document(): MorphMany
    {
        return $this->documents();
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function segment()
    {
        return $this->belongsTo(Segment::class);
    }
}
