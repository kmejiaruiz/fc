<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'status',
        'default_currency',
        'billing_currency',
        'exchange_rate',
        'website',
        'phone',
        'address',
        'email',
        'tax_id',
    ];
}
