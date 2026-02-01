<?php

namespace Modules\ProductManagement\Entities;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\ProductManagement\Entities\Supply;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\ProductManagement\Entities\StockRemoval;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\ProductManagement\Entities\StockAdjustment;
use Modules\FleetAndAssetManagement\Entities\EquipmentStock;

class Store extends Model
{
    use HasFactory, HasUuid;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'reference',
        'location',
        'phone',
        'country',
        'created_by',
        'updated_by',
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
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
    
    public function assignedEmployees()
    {
        return $this->belongsToMany(Employee::class, 'store_employee', 'store_id', 'employee_id')
            ->withTimestamps();
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_store', 'store_id', 'product_id')
            // Indique que la colonne 'stock' est sur la table pivot car c'est un champ supplémentaire dans celle-ci
            // Donc récupérer sa velur quand on accède à cette relation
            ->withPivot('stock')
            ->withTimestamps();
    }

    public function supplies()
    {
        return $this->hasMany(Supply::class);
    }

    public function equipmentStocks(): HasMany
    {
        return $this->hasMany(EquipmentStock::class);
    }

    public function stockRemovals()
    {
        return $this->hasMany(StockRemoval::class);
    }

    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class);
    }
}
