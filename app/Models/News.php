<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property array<string, string|null> $title
 * @property array<string, string|null>|null $excerpt
 * @property array<string, string|null>|null $content
 * @property string|null $cover_image
 * @property Carbon $published_at
 * @property string $status
 */
class News extends Model
{
    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['title', 'excerpt', 'content'];

    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'cover_image',
        'published_at',
        'status',
    ];

    protected $casts = [
        'published_at' => 'date',
    ];

    /**
     * @param  Builder<News>  $query
     * @return Builder<News>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
