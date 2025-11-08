<?php

namespace Modules\AbsenceManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\FileManagement\Entities\Document;
use Modules\AbsenceManagement\Entities\Absence;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class AbsenceAttachment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'absence_id',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function absence() 
    { 
        return $this->belongsTo(Absence::class,'absence_id'); 
    }

    public function document() 
    { 
        return $this->belongsTo(Document::class,'document_id');
    }
    
    public function safeDeleteDocument(): void
    {
        $docSvc = app(\Modules\FileManagement\Services\DocumentService::class);
        // si tu relies à Document polymorphique, supprime aussi côté storage
        $docSvc->deletePhysical($this->file_path ?? null);
        $this->delete();
    }
}
