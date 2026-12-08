<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $fillable = [
        'name',
        'native_name',
        'code',
        'is_default',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * @param  Builder<Language>  $query
     * @return Builder<Language>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active')->orderBy('sort_order');
    }

    public static function defaultCode(): string
    {
        // once(): translate() falls back to this for every field of every row.
        $code = once(fn () => static::where('is_default', true)->value('code'));

        return is_string($code) ? $code : (string) config('app.fallback_locale');
    }

    /** The language the public API was asked for (?lang=si), else the default. */
    public static function requested(): string
    {
        return request()->string('lang')->toString() ?: static::defaultCode();
    }

    /**
     * Validation rules for a translatable field: one entry per language, the default one required.
     * Inactive languages are included too, so their saved translations are not lost on update.
     *
     * @return array<string, string>
     */
    public static function rules(string $field, string $rule, bool $required = true): array
    {
        $languages = static::orderBy('sort_order')->get(['code', 'is_default']);
        $rules = [$field => ($required ? 'required' : 'nullable').'|array:'.$languages->implode('code', ',')];

        foreach ($languages as $language) {
            $rules["$field.$language->code"] = ($required && $language->is_default ? 'required' : 'nullable').'|'.$rule;
        }

        return $rules;
    }
}
