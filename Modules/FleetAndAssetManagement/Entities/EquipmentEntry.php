<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\ProductManagement\Entities\Store;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\EquipmentEntryLine;

class EquipmentEntry extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'reference', 'store_id', 'entry_date', 'comment', 'status',
        'validated_at', 'validated_by', 'approved_at', 'approved_by', 
        'rejected_at', 'rejected_by', 'executed_at', 'executed_by', 'rejected_reason'
    ];

    protected $casts = [
        'entry_date' => 'date',
        'validated_at' => 'datetime',
        'rejected_at' => 'datetime',
        'approved_at' => 'datetime',
        'executed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }


    public function lines(): HasMany
    {
        return $this->hasMany(EquipmentEntryLine::class, 'equipment_entry_id');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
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
