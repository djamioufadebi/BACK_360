<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\MailManagement\Entities\MailTreatment;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailComment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['mail_treatment_id', 'comment', 'status', 'document_path', 'created_by', 'updated_by'];
    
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
