<?php

namespace Modules\ProductManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Store;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\ProductManagement\Entities\StockRemovalDetail;

class StockRemoval extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'reference',
        'removal_date',
        'reason',
        'total_amount',
        'status',
        'store_id',
        'receiver_id',
        'receiver_type',
        'created_by',
        'updated_by',
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'removal_date' => 'date',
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

    /**
     * Récupère le modèle parent (client ou employé)
     *
     * @return MorphTo
     */
    public function receiver(): MorphTo
    {
        return $this->morphTo();
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function stock_removal_details()
    {
        return $this->hasMany(StockRemovalDetail::class);
    }
}
