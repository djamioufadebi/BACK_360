<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\FileManagement\Entities\Document;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailTreatment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'mail_item_id',
        'mail_assignment_id',
        'user_id',
        'comment',
        'status',
    ];

    public function mailItem(): BelongsTo
    {
        return $this->belongsTo(MailItem::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(MailAssignment::class, 'mail_assignment_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * C'est ici la clé : chaque traitement peut avoir plusieurs documents.
     * On réutilise notre système de gestion de fichiers !
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
