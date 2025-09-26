<?php

namespace Modules\ProductManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Supply;
use Modules\ProductManagement\Entities\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\ProductManagement\Entities\SupplyAllocation;

class SupplyDetail extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'supply_id',
        'product_id',
        'quantity',
        'unit_price',
        'sub_total',
        'created_by',
        'updated_by',
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'quantity' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Obtenir le nom de la colonne pour la résolution implicite du modèle de route.
     * C'est la méthode clé pour le Route Model Binding par UUID.
     *
     * @return string
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
    

    public function supply()
    {
        return $this->belongsTo(Supply::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function allocations()
    {
        return $this->hasMany(SupplyAllocation::class);
    }

   
}
