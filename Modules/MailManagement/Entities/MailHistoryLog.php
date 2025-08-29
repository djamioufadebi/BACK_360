<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailHistoryLog extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['uuid', 'mail_id', 'action', 'done_by', 'done_at', 'remarks'];

    protected $casts = [
        'uuid' => 'string',
        'mail_id' => 'integer',
        'done_by' => 'integer',
        'done_at' => 'datetime',
        'action' => 'string',
    ];

    public function mail(): BelongsTo
    {
        return $this->belongsTo(MailItem::class, 'mail_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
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
