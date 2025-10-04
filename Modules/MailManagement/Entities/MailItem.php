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
        'is_treated',
        'treatment_date',
        'mail_date',
        'internal_reference',
        'year',
        'decision',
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
        'is_treated' => 'boolean',
        'treatment_date' => 'datetime',
    ];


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

    public function canBeTreatedBy(?User $user): bool
    {
        $user = auth()->user();

        $employee = $user->target;


        // Si aucun utilisateur n'est connecté, il ne peut rien faire.
        if (is_null($user) || is_null($employee)) {
            return false;
        }

        // Le statut du courrier doit être "traitable".
        if (!in_array($this->status, ['assigned', 'in_progress'])) {
            return false;
        }

        // On récupère la dernière affectation active pour ce courrier.
        $activeAssignment = $this->assignments()->where('status', '!=', 'completed')->latest()->first();

        // S'il n'y a pas d'affectation active, personne ne peut le traiter.
        if (!$activeAssignment) {
            return false;
        }
        
        // L'utilisateur est-il directement assigné à cette affectation ?
        $isAssignedAsEmployee = $activeAssignment->employees()
                                ->where('employees.id', $user->target->id)
                                ->exists();

        if ($isAssignedAsEmployee) {
            return true; // L'utilisateur est assigné, il a le droit.
        }

        // L'utilisateur est-il le responsable d'un département assigné ?
        $isResponsibleForDepartment = $activeAssignment->departments()
                                ->where('responsible_id', $user->target->id)
                                ->exists();
        
        if ($isResponsibleForDepartment) {
            return true; // L'utilisateur est responsable, il a le droit.
        }
        
        // Si aucune des conditions n'est remplie, l'utilisateur n'a pas le droit.
        return false;
    }

    public function canReturnForCorrection(?User $user): bool
    {
        if ((!$user)) {
            return false;
        }

        // Règle 1 : Le statut doit être en cours de traitement.
        if (!in_array($this->status, ['in_progress', 'assigned'])) {
            return false;
        }

        // Règle 2 : L'utilisateur doit être le créateur du courrier (le supérieur) ou l'auteur du dernier traitement.
        $lastTreatmentAuthorId = $this->treatments()->latest()->value('created_by');

        // Règle 3 : Le créateur du courrier (le supérieur) ou l'auteur du dernier traitement peuvent le retourner.
        return $user->id === $this->created_by || $user->id === $lastTreatmentAuthorId;
    }

   
    public function canBeClosedBy(?User $user): bool
    {
        if (is_null($user)) {
            return false;
        }

        // Règle 1 : Le courrier ne doit pas déjà être terminé.
        if ($this->status === 'completed') {
            return false;
        }

        // Règle 2 : L'utilisateur doit avoir un rôle d'autorité (Président ou Assistante).
        if (!$user->hasRole(['president', 'director-assistant', 'interim-president'])) {
            return false;
        }

        // Règle 3 : Il doit y avoir au moins un traitement qui a été validé.
        return $this->treatments()->where('status', 'validated')->exists();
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
