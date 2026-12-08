<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property array<string, string|null> $title
 * @property array<string, string|null>|null $excerpt
 * @property array<string, string|null>|null $content
 * @property string|null $slug
 * @property string|null $category
 * @property bool $featured
 * @property string|null $cover_image
 * @property Carbon $published_at
 * @property string $status
 */
class News extends Model
{
    use HasTranslations;

    public const CATEGORIES = ['announcement', 'programme', 'upcoming', 'notice'];

    /** @var list<string> */
    protected array $translatable = ['title', 'excerpt', 'content'];

    protected $fillable = [
        'slug',
        'title',
        'excerpt',
        'content',
        'category',
        'featured',
        'cover_image',
        'published_at',
        'status',
    ];

    protected $casts = [
        'published_at' => 'date',
        'featured' => 'boolean',
    ];

    protected static function booted(): void
    {
        // A blank slug is made from the default-language title, made unique with -2, -3...
        static::saving(function (News $news) {
            if ($news->slug) {
                return;
            }
            $base = Str::slug($news->translate('title', Language::defaultCode()) ?? '') ?: 'news';
            $slug = $base;
            for ($i = 2; static::where('slug', $slug)->whereKeyNot($news->getKey())->exists(); $i++) {
                $slug = "$base-$i";
            }
            $news->slug = $slug;
        });
    }

    /**
     * @param  Builder<News>  $query
     * @return Builder<News>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
