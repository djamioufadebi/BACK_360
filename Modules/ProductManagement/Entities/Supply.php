<?php

namespace Modules\ProductManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\SupplyDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supply extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'reference',
        'supply_date',
        'supplier',
        'total_amount',
        'status',
        'store_id',
        'created_by',
        'updated_by',
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'supply_date' => 'date',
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

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function supply_details()
    {
        return $this->hasMany(SupplyDetail::class);
    }
}
