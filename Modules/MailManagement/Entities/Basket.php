<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\MailManagement\Entities\BasketFavorite;
use Modules\MailManagement\Entities\BasketVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Basket extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'uuid',
        'code',
        'label',
        'description',
        'color',
        'icon',
        'type',
        'owner_id',
        'scope',
        'filter_mode',
        'filter_json',
        'filter_sql',
        'options',
        'is_active',
        'order_index',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'filter_json' => 'array',
        'options'     => 'array',
        'is_active'   => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
    public function visibilities()
    {
        return $this->hasMany(BasketVisibility::class);
    }
    public function favorites()
    {
        return $this->hasMany(BasketFavorite::class);
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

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

}
