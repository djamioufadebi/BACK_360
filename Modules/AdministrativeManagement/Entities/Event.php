<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AdministrativeManagement\Entities\EventReport;
use Modules\AdministrativeManagement\Entities\EventRecipient;

class Event extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title', 'description', 'type', 'status', 'location', 'start_time',
        'end_time', 'duration_minutes', 'participants_limit', 'host_id',
        'event_tags', 'created_by', 'updated_by', 'status', 'is_started', 'is_published', 'is_active',
        'is_archived', 'archived_by', 'archived_at'
    ];

    protected $casts = [
        'event_tags' => 'array',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'archived_at' => 'datetime',

        'host_id' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
        'is_started' => 'boolean',
        'is_published' => 'boolean',
        'is_active' => 'boolean',
        'is_archived' => 'boolean',
        'archived_by' => 'integer',

    ];

    /**
     * Relation avec les destinataires de l'événement.
     */
    public function recipients(): HasMany
    {
        return $this->hasMany(EventRecipient::class, 'event_id', 'uuid');
    }

    /*public function recipients()
    {
        return $this->belongsToMany(Employee::class, 'event_recipients', 'event_id', 'employee_id');
    }*/

    public function host()
    {
        return $this->belongsTo(Employee::class, 'host_id');
    }

    public function reports()
    {
        return $this->hasMany(EventReport::class, 'event_id');
    }

    // Relation avec employees pour archived_by (facultatif)
    public function archivedBy()
    {
        return $this->belongsTo(Employee::class, 'archived_by');
    }

    /**
     * Obtenir le nom de la colonne pour la résolution implicite du modèle de route.
     * C'est la méthode clé pour le Route Model Binding par UUID.
     *
     * @return string
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

}
