<?php

namespace Modules\MailManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class MailNature extends Model
{
        use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'uuid',
        'parent_id',
        'code',
        'name',
        'default_sla_hours',
        'is_active',
        'position',
        'description',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MailNature::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(MailNature::class, 'parent_id')->orderBy('position');
    }

    public function mailItem(): HasMany
    {
        return $this->hasMany(MailItem::class);
    }
    
    
}
