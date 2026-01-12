<?php

namespace Modules\MailManagement\Entities;

use Carbon\Carbon;
use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;
use Modules\FileManagement\Entities\Document;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\MailNature;
use Modules\MailManagement\Support\DocumentTypes;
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
        'return_reason',
        'confidentiality',
        'sender_id',
        'is_submitted',
        'submission_deadline',
        'submit_date',
        'submitted_by',
        'recipient_id',
        'date_sent',
        'date_received',
        'content',
        'status',
        'is_treated',
        'treatment_date',
        'returned_at',
        'returned_by',
        'mail_date',
        'internal_reference',
        'mail_nature_id',
        'year',
        'decision',
        'number',
        'send_at',
        'created_by',
        'updated_by',
        'in_response_to_mail_id',
        'delivery_document_attachment_id',
        'delivery_document_ref',
        'delivery_document_date',
        'delivery_document_note',
        'finalized_by',
        'is_finalized',
        'finalized_at'
    ];

    protected $casts = [
        'date_sent' => 'datetime',
        'date_received' => 'datetime',
        'mail_date' => 'datetime',
        'send_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'submission_deadline' => 'datetime',
        'is_submitted' => 'boolean',
        'submit_date' => 'datetime',
        'is_treated' => 'boolean',
        'treatment_date' => 'datetime',
        'returned_at' => 'datetime',
        'delivery_document_date' => 'datetime',
        'finalized_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        // On écoute l'événement 'creating'
        static::creating(function ($mailItem) {
            // Avant de sauvegarder, on calcule et on assigne la deadline de soumission.
            $mailItem->submission_deadline = $mailItem->calculateSubmissionDeadline();
        });
    }

    protected $appends = ['effective_treatment_deadline'];

    public function getEffectiveTreatmentDeadlineAttribute()
    {
        $min = $this->assignments()
            ->where('status', '!=', 'completed')
            ->min('deadline');

        return $min ? Carbon::parse($min) : null;
    }


    public function mailNature()
    {
        return $this->belongsTo(MailNature::class, 'mail_nature_id');
    }

    public function calculateSubmissionDeadline(): ?Carbon
    {
        switch ($this->priority) {
            case 'urgent':
                return now()->addHours(1);
            case 'very_important':
                return now()->addHours(12);
            case 'important':
                return now()->addHours(24);
            default:
                return now()->addHours(24);
        }
    }

    public function isAssignedTo(?User $user): bool
    {
        if (is_null($user) || is_null($user->target)) {
            return false; // Si pas d'utilisateur ou de profil employé, il ne peut pas être assigné
        }

        $employeeId = $user->target->id;

        // On cherche s'il existe au moins UNE affectation pour ce courrier qui correspond à nos critères
        return $this->assignments()->where(function ($assignmentQuery) use ($employeeId) {

            // Condition 1 : L'employé est-il directement dans la liste des assignés ?
            $assignmentQuery->whereHas('employees', function ($employeeQuery) use ($employeeId) {
                $employeeQuery->where('employees.id', $employeeId);
            })
            
            // OU Condition 2 : L'employé est-il le responsable d'un des départements assignés ?
            ->orWhereHas('departments', function ($departmentQuery) use ($employeeId) {
                // On suppose ici que votre table 'departments' a une colonne 'responsible_id'
                $departmentQuery->where('responsible_id', $employeeId);
            });
            
        })->exists(); 
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'recipient_id');
    }

    public function treatments(): HasMany
    {
        return $this->hasMany(MailTreatment::class);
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }


    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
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

    public function deliveryDocumentAttachment()
    {
        return $this->belongsTo(MailAttachment::class, 'delivery_document_attachment_id');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function inResponseTo() 
    {
        return $this->belongsTo(self::class, 'in_response_to_mail_id');
    }

    public function responses() 
    {
        return $this->hasMany(self::class, 'in_response_to_mail_id');
    }

}
