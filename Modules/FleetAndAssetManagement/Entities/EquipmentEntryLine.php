<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\EquipmentEntry;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class EquipmentEntryLine extends Model
{
    use HasFactory, HasUuid, TrackUser;
    
    protected $fillable = [
        'equipment_entry_id', 'equipment_id', 'quantity', 'batch_number', 'expiry_date', 'comment',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'expiry_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function entry(): BelongsTo
    {
        return $this->belongsTo(EquipmentEntry::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    
    public function getRouteKeyName()
    { 
        return 'uuid'; 
    }


}
