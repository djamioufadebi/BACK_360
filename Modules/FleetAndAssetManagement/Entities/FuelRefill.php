<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\FileManagement\Entities\Document;
use Modules\MailManagement\Entities\Contact;

class FuelRefill extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'equipment_id',
        'date',
        'liters',
        'price_per_liter',
        'quantity',
        'unit',
        'fuel_type',
        'unit_price',
        'total_cost',
        'currency',
        'payment_method',
        'vendor_name',
        'receipt_metadata',
        'is_bulk_purchase',
        'notes',
        'cost',
        'supplier_id',
        'odometer_at_refill',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'receipt_path',
    ];

    protected $casts = [
        'date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'receipt_metadata' => 'array',
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'is_bulk_purchase' => 'boolean',
    ];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Contact::class, 'supplier_id');
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function document(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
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
