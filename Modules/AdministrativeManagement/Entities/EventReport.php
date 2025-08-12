<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\AdministrativeManagement\Entities\Event;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventReport extends Model
{
    use HasFactory,  HasUuid, TrackUser;

    protected $fillable = [
        'event_id', 'summary', 'agenda_items', 'decisions', 'participants_list',
        'satisfaction_rating', 'feedback_summary', 'follow_up_actions', 'tags',
        'document_path', 'attendance_sheet', 'created_by', 'updated_by', 'status'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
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

