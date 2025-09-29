<?php

namespace Modules\InvoiceManagement\Entities;

use Carbon\Carbon;
use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\OrderManagement\Entities\Order;
use Modules\MailManagement\Entities\Contact;
use Modules\ClientManagement\Entities\Client;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\Payment;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Modules\InvoiceManagement\Entities\DeliveryNote;
use Modules\InvoiceManagement\Entities\InvoicesMecef;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        
        'client_id',
        'num_invoice',
        'invoice_date',
        'year',
        'number',
        'amount_received_form_client',
        'total_amount_ht',
        'taxe_amount',
        'total_amount_ttc',
        'discount',
        'subject',
        'sold_out_date',
        'is_sold_out',
        'data',
        'aib_amount',
        'taib',
        'cash_box_id',
        'bl_code',
        'register_at',
        'canceled_at',
        'country',
        'note',
        'is_avoir',
        'is_normalize',
        'is_archived',
        'payment_method',
        'created_by',
        'updated_by',
    ];

    /**
     * Casts des attributs.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'invoice_date' => 'datetime',
        'sold_out_date' => 'datetime',
        'register_at' => 'datetime',
        'canceled_at' => 'datetime',
        'is_sold_out' => 'boolean',
        'is_avoir' => 'boolean',
        'is_normalize' => 'boolean',
        'is_archived' => 'boolean',
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected function invoiceDate(): Attribute
    {
        return Attribute::make(
            set: fn($value) => Carbon::parse($value)->format('Y-m-d')
        );
    }

    /**
     * Obtient le nom de la colonne pour la résolution implicite du modèle de route.
     *
     * @return string
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function contact() 
    {
        // On spécifie la clé étrangère 'contact_id'
        return $this->belongsTo(Contact::class, 'contact_id');
    }


    // public function order()
    // {
    //     return $this->belongsTo(Order::class);
    // }


    public function cash_box()
    {
        return $this->belongsTo(CashBox::class, 'cash_box_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function emecef_detail()
    {
        return $this->hasOne(InvoicesMecef::class, 'invoice_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->orderByDesc('created_at');
    }

    public function delivery_note()
    {
        return $this->belongsTo(DeliveryNote::class);
    }
}
