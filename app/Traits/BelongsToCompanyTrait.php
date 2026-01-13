<?php

namespace App\Traits;

use App\Models\Scopes\CompanyScope;

trait BelongsToCompanyTrait
{
    protected static function booted(): void
    {
        static::addGlobalScope(new CompanyScope);

        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->company_id) {
                $model->company_id = auth()->user()->company_id;
            }
        });
    }
}
