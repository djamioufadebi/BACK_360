<?php

namespace Modules\AbsenceManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\AbsenceManagement\Entities\AbsenceType;
use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AbsenceManagement\Entities\AbsenceAttachment;

class Absence extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'employee_id','absence_type_id',
        'start_date','end_date','periods','business_days',
        'reason','comment','contact_phone','destination','address_during_absence',
        'status','requested_at',
        'manager_id','manager_approved_at',
        'hr_id','hr_approved_at',
        'rejected_by','rejected_at','rejected_reason',
        'canceled_by','canceled_at',
        'justification_required','justification_received_at'
    ];

    protected $casts = [
        'start_date'=>'datetime',
        'end_date'=>'datetime',
        'periods'=>'array',
        'requested_at'=>'datetime',
        'manager_approved_at'=>'datetime',
        'hr_approved_at'=>'datetime',
        'rejected_at'=>'datetime',
        'canceled_at'=>'datetime',
        'justification_required'=>'bool',
        'justification_received_at'=>'datetime',
    ];

    public function getRouteKeyName(): string { return 'uuid'; }

    public function employee(): BelongsTo 
    { 
        return $this->belongsTo(Employee::class,'employee_id'); 
    }

    public function type(): BelongsTo     
    { 
        return $this->belongsTo(AbsenceType::class,'absence_type_id'); 
    }

    public function attachments(): HasMany
    { 
        return $this->hasMany(AbsenceAttachment::class,'absence_id'); 
    }

    public function manager(): BelongsTo 
    { 
        return $this->belongsTo(User::class,'manager_id'); 
    }

    public function hr(): BelongsTo      
    { 
        return $this->belongsTo(User::class,'hr_id'); 
    }

    //creator
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    //updater
    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Helper pour enregistrer un fichier via DocumentService
    public function addAttachment($uploadedFile)
    {
        $doc = app(DocumentService::class)
                ->createDocument($this, $uploadedFile, 'absence_attachments');

        return AbsenceAttachment::create([
            'absence_id' => $this->id,
            'file_path'  => $doc->document_path,
            'file_name'  => $doc->document_title,
            'file_type'  => $doc->document_type,
            'file_size'  => $doc->document_size,
        ]);
    }
}
