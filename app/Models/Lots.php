<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lots extends Model
{
    use HasFactory;

    protected $table = 'lots';

    protected $fillable = [
        'variant_id',
        'initial_quantity',
        'available_quantity',
        'unit_cost',
        'total_cost',
        'entry_date',
        'base_unit',
    ];

    protected $casts = [
        'initial_quantity' => 'decimal:2',
        'available_quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'entry_date' => 'date',
    ];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'base_unit', 'code');
    }
}
