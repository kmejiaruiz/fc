<?php

namespace App\Models;

use App\Enums\StatusEnum;
use App\Traits\BelongsToCompanyTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccount extends Model
{
    use BelongsToCompanyTrait;
    use SoftDeletes;

    protected $fillable = [
        'number',
        'bank_name',
        'holder',
        'currency',
        'status',
    ];

    protected $casts = [
        'status' => StatusEnum::class,
    ];

    protected function bankName(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value, 'UTF-8')
        );
    }

    protected function holder(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value, 'UTF-8')
        );
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
