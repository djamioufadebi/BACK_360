<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AdministrativeManagement\Entities\Contact;
use Modules\AdministrativeManagement\Entities\MailAssignment;
use Modules\AdministrativeManagement\Entities\MailAttachment;
use Modules\AdministrativeManagement\Entities\MailHistoryLog;

class MailItem extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'uuid',
        'subject',
        'reference_code',
        'mail_type',
        'priority',
        'confidentiality',
        'sender_id',
        'recipient_id',
        'date_sent',
        'date_received',
        'content',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'uuid' => 'string',
        'sender_id' => 'integer',
        'recipient_id' => 'integer',
        'date_sent' => 'datetime',
        'date_received' => 'datetime',
        'priority' => 'string',
        'confidentiality' => 'string',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'recipient_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MailAttachment::class, 'mail_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(MailAssignment::class, 'mail_id');
    }

    public function historyLogs(): HasMany
    {
        return $this->hasMany(MailHistoryLog::class, 'mail_id');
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
