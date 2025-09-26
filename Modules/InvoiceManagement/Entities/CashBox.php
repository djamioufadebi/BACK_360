<?php

namespace Modules\InvoiceManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\HRManagement\Entities\Employee;

class CashBox extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'code',
        'name',
        'balance',
        'type',
        'country',
        'assignment',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'assignment' => 'array',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Crée un accesseur pour récupérer les employés assignés.
     *
     * @return Attribute
     */
    protected function employees(): Attribute
    {
        return new Attribute(
            get: fn () => Employee::whereIn('id', $this->assignment ?? [])->get(),
        );
    }

}
