<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $name
 * @property array<string, string|null> $role
 * @property array<string, string|null>|null $bio
 * @property string|null $photo
 * @property int $order
 * @property string $status
 */
class CommitteeMember extends Model
{
    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['role', 'bio'];

    protected $fillable = ['name', 'role', 'bio', 'photo', 'order', 'status'];

    /**
     * @param  Builder<CommitteeMember>  $query
     * @return Builder<CommitteeMember>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
