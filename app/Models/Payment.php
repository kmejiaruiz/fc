<?php

namespace App\Models;

use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Traits\BelongsToCompanyTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use BelongsToCompanyTrait;
    use HasUuids;
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'invoice_id',
        'user_id',
        'number',
        'serie',
        'original_currency',
        'original_amount',
        'currency',
        'amount',
        'balance',
        'method',
        'bank_account_id',
        'reference',
        'date',
        'type',
        'status',
        'canceled_at',
        'canceled_by',
        'cancellation_reason',
    ];

    protected $casts = [
        'status' => PaymentStatusEnum::class,
        'type' => PaymentTypeEnum::class,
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
                    PaymentTypeEnum::PAGO => 'P',
                    PaymentTypeEnum::REVERSION => 'R',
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
            get: fn () => $this->status === PaymentStatusEnum::PAGADO
        );
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function canceller()
    {
        return $this->belongsTo(User::class, 'canceled_by');
    }
}
