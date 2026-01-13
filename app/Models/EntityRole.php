<?php

namespace App\Models;

use App\Traits\BelongsToCompanyTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EntityRole extends Model
{
    use BelongsToCompanyTrait;
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'name',
    ];
}
