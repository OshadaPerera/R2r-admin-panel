<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $slug
 * @property array<string, string|null> $title
 * @property array<string, string|null>|null $description
 * @property string|null $image
 * @property int $order
 * @property string $status
 */
class Programme extends Model
{
    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['title', 'description'];

    protected $fillable = ['slug', 'title', 'description', 'image', 'order', 'status'];

    /**
     * @param  Builder<Programme>  $query
     * @return Builder<Programme>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
