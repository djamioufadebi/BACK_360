<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AdministrativeManagement\Entities\EventReport;

class Event extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title', 'description', 'type', 'status', 'location', 'start_time',
        'end_time', 'duration_minutes', 'participants_limit', 'host_id',
        'event_tags', 'created_by', 'updated_by', 'status'
    ];

    protected $casts = [
        'event_tags' => 'array',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'created_by' => 'integer',
        'updated_by' => 'integer',

    ];

    public function recipients()
    {
        return $this->belongsToMany(Employee::class, 'event_recipients', 'event_id', 'employee_id');
    }

    public function host()
    {
        return $this->belongsTo(Employee::class, 'host_id');
    }

    public function reports()
    {
        return $this->hasMany(EventReport::class, 'event_id');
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
