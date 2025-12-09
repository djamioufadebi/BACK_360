<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\MailManagement\Entities\Contact;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SparePart extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'code',
        'name',
        'reference',
        'brand',
        'unit',
        'unit_price',
        'stock_quantity',
        'min_stock_alert',
        'supplier_id',
        'photo_url',
        'status',
        'created_by',
        'updated_by',
    ];
    
   
    public function getRouteKeyName()
    { 
        return 'uuid'; 
    }

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function supplier()
    {
        return $this->belongsTo(Contact::class, 'supplier_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    //maintenance job spare parts
    public function maintenanceJobSpareParts()
    {
        return $this->hasMany(MaintenanceJobSparePart::class);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
