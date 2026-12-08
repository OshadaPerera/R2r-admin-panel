<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Review extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'name',
        'message',
        'rating',
        'status',
    ];

    /**
     * Get the activity log options for the model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'message', 'status'])
            ->setDescriptionForEvent(fn (string $eventName) => $eventName === 'deleted'
                    ? "Review #{$this->id} was marked as deleted"
                    : "Review #{$this->id} was {$eventName}")
            ->dontLogIfAttributesChangedOnly(['deleted_by'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * @param  Builder<Review>  $query
     * @return Builder<Review>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
