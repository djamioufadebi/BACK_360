<?php

namespace Modules\InvoiceManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\ClientManagement\Entities\Client;
use Modules\MailManagement\Entities\Contact;
use Modules\OrderManagement\Entities\Order;

class Proforma extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        // 'order_id',
        'client_id',
        'num_proforma',
        'year',
        'number',
        'date_proforma',
        'status',
        'total_amount_ht',
        'taxe_amount',
        'total_amount_ttc',
        'discount',
        'condition_payment',
        'notes',
        'subject',
        'access_token',
        'data',
        'country',
        'taib',
        'aib_amount',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date_proforma' => 'datetime',
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    // public function order()
    // {
    //     return $this->belongsTo(Order::class);
    // }

    public function client()
    {
        return $this->belongsTo(Contact::class, 'client_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // public function invoice()
    // {
    //     return $this->hasOne(Invoice::class, 'order_id', 'order_id');
    // }
}
