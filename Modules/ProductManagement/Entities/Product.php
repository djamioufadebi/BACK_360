<?php

namespace Modules\ProductManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Illuminate\Database\Eloquent\Model;
use Modules\FileManagement\Entities\Document;
use Modules\OrderManagement\Entities\TreatmentLog;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, HasSlug, HasUuid, TrackUser;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'category_id',
        'reference',
        'stock_alert',
        'ugs',
        'name',
        'price',
        'partner_price',
        'description',
        'config_code',
        'slug',
        'image_path',
        'is_highlighted_product',
        'is_active',
        'is_customizable',
        'meta_title',
        'meta_description',
        'group_tax',
        'created_by',
        'updated_by',
        'config_code',
        'location',
        'is_in_catalog'
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'is_highlighted_product' => 'boolean',
        'is_active' => 'boolean',
        'is_customizable' => 'boolean',
        'is_in_catalog' => 'boolean',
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
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    /**
     * category
     *
     * @return void
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * caracteristics
     *
     * @return void
     */
    public function caracteristics()
    {
        return $this->hasMany(OtherCaracteristic::class);
    }

    /**
     * tags
     *
     * @return void
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_tag', 'product_id', 'tag_id');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

    public function stores()
    {
        return $this->belongsToMany(Store::class, 'product_store', 'product_id', 'store_id')
            // Indique que la colonne 'stock' est sur la table pivot car c'est un champ supplémentaire dans celle-ci
            // Donc récupérer sa velur quand on accède à cette relation
            ->withPivot('stock')
            // created_at et updated_at sur la table pivot
            ->withTimestamps();
    }

    public function supplies()
    {
        return $this->hasMany(Supply::class);
    }

    public function stockRemovals()
    {
        return $this->hasMany(StockRemoval::class);
    }

    // public function treatment_logs()
    // {
    //     return $this->hasMany(TreatmentLog::class, 'product_id', 'id');
    // }
}
