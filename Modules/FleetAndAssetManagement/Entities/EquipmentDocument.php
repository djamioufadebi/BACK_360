<?php

namespace Modules\FleetAndAssetManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;

class EquipmentDocument extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [];
    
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
}
