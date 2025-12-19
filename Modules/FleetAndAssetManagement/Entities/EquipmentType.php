<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Entities\PropertiesCategory;

class EquipmentType extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'name',
        'description',
        'properties_category_id',
        'characteristic',
        'is_active',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $casts = [
        'characteristic'=>'array',
        'is_active'=>'boolean',
        'created_at'=>'datetime',
        'updated_at'=>'datetime'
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

    public function equipments()
    { 
        return $this->hasMany(Equipment::class,'equipment_type_id'); 
    }

    public function propertiesCategory()
    {
        return $this->belongsTo(PropertiesCategory::class);
    }
}
