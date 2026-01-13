<?php

namespace App\Models;

use App\Traits\BelongsToCompanyTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Entity extends Model implements HasMedia
{
    use BelongsToCompanyTrait;
    use InteractsWithMedia;
    use LogsActivity;
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'type',
        'name',
        'identification_type',
        'identification_number',
        'email',
        'phone',
        'address',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->useLogName('Entidad')
            ->setDescriptionForEvent(function (string $eventName) {
                return match ($eventName) {
                    'created' => 'Se creó una entidad',
                    'updated' => 'Se actualizó una entidad',
                    'deleted' => 'Se eliminó una entidad',
                    default => "Se ejecutó una acción sobre la entidad: {$eventName}",
                };
            })
            ->dontSubmitEmptyLogs();
    }

    public function roles(): HasMany
    {
        return $this->hasMany(EntityRole::class);
    }
}
