<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * @property array<string, mixed> $metadata
 */
class SliderSlide extends Model
{
    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['alt_text'];

    protected $fillable = [
        'id',
        'type',
        'media_path',
        'alt_text',
        'screen_size',
        'order',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'media_url',
    ];

    /**
     * @param  Builder<SliderSlide>  $query
     * @return Builder<SliderSlide>
     */
    public function scopeOfScreenSize(Builder $query, string $screenSize): Builder
    {
        return $query->where('screen_size', $screenSize);
    }

    /**
     * @param  Builder<SliderSlide>  $query
     * @return Builder<SliderSlide>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * @param  Builder<SliderSlide>  $query
     * @return Builder<SliderSlide>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }

    /**
     * Get media URL attribute
     */
    public function getMediaUrlAttribute(): string
    {
        return $this->media_path ? Storage::url($this->media_path) : '';
    }

    /**
     * Get formatted date attribute
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('F j, Y') : '';
    }
}
