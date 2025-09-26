<?php

namespace Modules\InvoiceManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\InvoiceManagement\Entities\CashBox;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\InvoiceManagement\Entities\OperationCategory;

class CashBoxOperation extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'description',
        'operation_date',
        'amount',
        'cash_box_id',
        'operation_category_id',
        'type',
        'after_balance',
        'payment_method',
        'justify_document_path',
        'created_by',
        'updated_by',
    ];
    
    protected $casts = [
        'operation_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function cash_box()
    {
        return $this->belongsTo(CashBox::class, 'cash_box_id');
    }

    public function operation_category()
    {
        return $this->belongsTo(OperationCategory::class, 'operation_category_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

}
