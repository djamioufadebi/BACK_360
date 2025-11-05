<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\FileManagement\Entities\Document;
use Modules\MailManagement\Entities\MailComment;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\MailManagement\Entities\MailTreatmentAttachment;

class MailTreatment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'mail_assignment_id',
        'mail_item_id',
        'comment',
        'status',
        'is_validated',
        'validated_at',
        'is_returned',
        'returned_at',
        'return_comment',
        'validation_comment',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'is_validated' => 'boolean',
        'validated_at' => 'datetime',
        'is_returned' => 'boolean',
        
        'returned_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(MailAssignment::class, 'mail_assignment_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MailTreatmentAttachment::class, 'mail_treatment_id');
    }

    public function mailItem(): BelongsTo
    {
        return $this->belongsTo(MailItem::class, 'mail_item_id');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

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
