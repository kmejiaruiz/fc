<?php

namespace App\Models;

use App\Enums\InvoiceStatusEnum;
use App\Enums\InvoiceTypeEnum;
use App\Traits\BelongsToCompanyTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use BelongsToCompanyTrait;
    use HasUuids;
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'user_id',
        'serie_id',
        'entity_id',
        'type',
        'number',
        'serie',
        'date',
        'currency',
        'subtotal',
        'discount',
        'base',
        'taxes',
        'total',
        'status',
        'notes',
        'exchange_rate',
        'canceled_at',
        'canceled_by',
        'cancellation_reason',
    ];

    protected $casts = [
        'type' => InvoiceTypeEnum::class,
        'status' => InvoiceStatusEnum::class,
    ];

    protected $appends = [
        'code',
        'is_valid',
    ];

    public function uniqueIds()
    {
        return ['uuid'];
    }

    protected function code(): Attribute
    {
        return Attribute::make(
            get: function () {
                $type = match ($this->type) {
                    InvoiceTypeEnum::VENTA => 'F',
                    InvoiceTypeEnum::COMPRA => 'C',
                    default => 'X',
                };

                $parts = array_filter([
                    $type,
                    $this->serie,
                    str_pad($this->number, 6, '0', STR_PAD_LEFT),
                ]);

                return implode('-', $parts);
            }
        );
    }

    protected function isValid(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status !== InvoiceStatusEnum::ANULADO
        );
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    public function canceller()
    {
        return $this->belongsTo(User::class, 'canceled_by');
    }
}
