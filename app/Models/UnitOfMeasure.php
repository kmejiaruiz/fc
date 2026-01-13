<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitOfMeasure extends Model
{
    use HasFactory;

    protected $table = 'units_of_measure';

    protected $primaryKey = 'code';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'code',
        'name',
        'base_factor',
    ];

    protected $casts = [
        'base_factor' => 'decimal:6',
    ];

    public function lots(): HasMany
    {
        return $this->hasMany(Lots::class, 'base_unit', 'code');
    }
}
