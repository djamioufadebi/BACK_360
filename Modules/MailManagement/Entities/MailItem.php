<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;
use Modules\FileManagement\Entities\Document;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\MailTreatment;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Entities\MailAttachment;
use Modules\MailManagement\Entities\MailHistoryLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class MailItem extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
         'subject',
        'reference_code',
        'mail_type',
        'priority',
        'confidentiality',
        'sender_id',
        'is_submitted',
        'submit_date',
        'submitted_by',
        'recipient_id',
        'date_sent',
        'date_received',
        'assigne_to_id',
        'content',
        'status',
        'mail_date',
        'internal_reference',
        'year',
        'number',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'date_sent' => 'datetime',
        'date_received' => 'datetime',
        'mail_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_submitted' => 'boolean',
        'submit_date' => 'datetime',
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
        return $this->hasMany(MailAssignment::class);
    }
    
    /**
     * Obtenir tous les employés assignés à cette affectation.
     */
    public function employees()
    {
        return $this->morphedByMany(Employee::class, 'assignable');
    }

    /**
     * Obtenir tous les départements assignés à cette affectation.
     */
    public function departments()
    {
        return $this->morphedByMany(Department::class, 'assignable');
    }

    public function treatments(): HasMany
    {
        return $this->hasMany(MailTreatment::class, 'mail_id');
    }

    public function historyLogs(): HasMany
    {
        return $this->hasMany(MailHistoryLog::class, 'mail_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigne_to_id');
    }

    public function document(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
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
