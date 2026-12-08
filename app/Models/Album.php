<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string|null $cover_image_url
 * @property array<string, mixed> $metadata
 */
class Album extends Model
{
    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['title', 'description'];

    protected $fillable = [
        'id',
        'title',
        'description',
        'cover_image',
        'type',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'formatted_date',
        'images_count',
    ];

    /**
     * Get all images for this album
     */
    /** @return HasMany<AlbumImage, $this> */
    public function images(): HasMany
    {
        return $this->hasMany(AlbumImage::class)->orderBy('order');
    }

    /**
     * @param  Builder<Album>  $query
     * @return Builder<Album>
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * @param  Builder<Album>  $query
     * @return Builder<Album>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Get formatted date attribute
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('F j, Y') : '';
    }

    /**
     * Get images count attribute
     */
    public function getImagesCountAttribute(): int
    {
        return $this->images()->count();
    }
}
