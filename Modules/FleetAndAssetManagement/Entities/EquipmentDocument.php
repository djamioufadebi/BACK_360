<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\FileManagement\Entities\Document;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class EquipmentDocument extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'equipment_id',
        'document_id',
        'document_type',
        'title',
        'file_path',
        'file_name',
        'status',
        'expires_at',
        'reminder_days_before',
        'created_by',
        'updated_by',

    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function getRouteKeyName()
    { 
        return 'uuid'; 
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}
