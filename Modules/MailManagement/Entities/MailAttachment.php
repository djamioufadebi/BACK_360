<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailAttachment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['uuid', 'mail_id', 'file_path', 'file_name'];

    protected $casts = [
        'uuid' => 'string',
        'mail_id' => 'integer',
        'file_path' => 'string',
        'file_name' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
