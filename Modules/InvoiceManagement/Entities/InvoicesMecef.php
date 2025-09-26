<?php

namespace Modules\InvoiceManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\InvoiceManagement\Entities\Invoice;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvoicesMecef extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'emcef_qrCode',
        'emcef_dateTime',
        'emcef_codeMECeFDGI',
        'emcef_counters',
        'emcef_nim',
    ];


    protected $casts = [
        'emcef_json' => 'array',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
