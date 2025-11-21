<?php

namespace Modules\FleetAndAssetManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EquipmentType extends Model
{
    use HasFactory;

    protected $fillable = ['uuid','name','category','default_maintenance_interval_hours','default_maintenance_interval_days','metadata'];
    protected $casts = ['metadata'=>'array'];

    public function getRouteKeyName(){ return 'uuid'; }

    public function equipments(){ return $this->hasMany(Equipment::class,'equipment_type_id'); }
}
