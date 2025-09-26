<?php

namespace Modules\ProductManagement\Entities;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherCaracteristic extends Model
{
    use HasFactory, HasUuid;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'product_id',
        'label',
        'type_label',
        'value',
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'value' => 'array',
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
     * product
     *
     * @return void
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
