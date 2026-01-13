<?php

namespace App\Models;

use App\Traits\BelongsToCompanyTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Serie extends Model
{
    use BelongsToCompanyTrait;
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'name',
        'prefix',
    ];

    public function prefix(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value, 'UTF-8'),
        );
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
