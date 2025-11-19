<?php

namespace Modules\ClientManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\OrderManagement\Entities\Order;
use Modules\ClientManagement\Entities\Ticket;
use Modules\FileManagement\Entities\Document;
use Modules\InvoiceManagement\Entities\Proforma;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Modules\InvoiceManagement\Entities\DeliveryNote;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\OrderManagement\Entities\TemporaryCustom;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * class Client
 */
class Client extends Model
{
    use HasFactory, HasUuid, TrackUser;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'last_name',
        'first_name',
        'phone1',
        'phone2',
        'email',
        'address',
        'type_client',
        'ifu',
        'rccm',
        'country',
        'social_reason',
        'logo',
        'category',
        'status',
        'created_by',
        'updated_by',
    ];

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

    /**s
     * Obtenir l'utilisateur associé au client
     *
     * @return MorphOne
     */
    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'target');
    }

    public function proformas()
    {
        return $this->hasMany(Proforma::class, 'client_id');
    }

    // public function orders()
    // {
    //     return $this->hasMany(Order::class);
    // }

    public function delivery_notes()
    {
        return $this->hasMany(DeliveryNote::class, 'client_id');
    }

    // public function temporary_customs()
    // {
    //     return $this->hasMany(TemporaryCustom::class);
    // }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'target');
    }

    public function document(): MorphMany
    {
        return $this->documents();
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class, 'client_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'client_id');
    }

    
}
