<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\FileManagement\Entities\Document;
use Modules\MailManagement\Entities\MailTreatment;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailTreatmentAttachment extends Model
{
    use HasFactory , HasUuid, TrackUser;

    protected $fillable = [
        'mail_treatment_id', 
        'file_path', 
        'file_name', 
        'file_size', 
        'file_type', 
        'created_by', 
        'updated_by'
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function mailTreatment(): BelongsTo
    {
        return $this->belongsTo(MailTreatment::class, 'mail_treatment_id');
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
