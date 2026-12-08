<?php

namespace App\Models\Concerns;

use App\Models\Language;

/**
 * Translatable columns are JSON objects keyed by language code: {"en": "...", "si": "..."}.
 * The using model lists them in `protected array $translatable`.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(array_fill_keys($this->translatable, 'array'));
    }

    /** The value in $locale (default: the app locale), falling back to the default language. */
    public function translate(string $field, ?string $locale = null): ?string
    {
        $values = $this->getAttribute($field);
        if (! is_array($values)) {
            return null;
        }

        $value = $values[$locale ?? app()->getLocale()] ?? $values[Language::defaultCode()] ?? null;

        return is_string($value) ? $value : null;
    }

    /**
     * Translatable fields reduced to $locale; 'all' keeps every translation ({"en": ..., "si": ...}).
     *
     * @return array<string, mixed>
     */
    public function toLocalizedArray(?string $locale): array
    {
        $data = $this->toArray();
        if ($locale === 'all') {
            return $data;
        }

        foreach ($this->translatable as $field) {
            $data[$field] = $this->translate($field, $locale);
        }

        return $data;
    }
}
