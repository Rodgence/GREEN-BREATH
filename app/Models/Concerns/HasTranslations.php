<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    public function getTranslation(string $field, ?string $locale = null, ?string $fallback = null): ?string
    {
        $locale ??= app()->getLocale();
        $fallback ??= config('app.fallback_locale', 'en');

        $value = $this->getAttribute($field);

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : [$fallback => $value];
        }

        if (! is_array($value)) {
            return null;
        }

        return $value[$locale] ?? $value[$fallback] ?? (count($value) ? reset($value) : null);
    }

    public function t(string $field, ?string $locale = null): string
    {
        return (string) ($this->getTranslation($field, $locale) ?? '');
    }

    public function getTranslationList(string $field, ?string $locale = null): array
    {
        $value = $this->getAttribute($field);

        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        if (! is_array($value)) {
            return [];
        }

        $locale ??= app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');

        if (array_key_exists($locale, $value) || array_key_exists($fallback, $value)) {
            $list = $value[$locale] ?? $value[$fallback] ?? [];

            return is_array($list) ? array_values(array_filter($list, fn ($item) => filled($item))) : [];
        }

        return array_values(array_filter($value, fn ($item) => is_string($item) && filled($item)));
    }

    public function translationExists(string $field, string $locale): bool
    {
        $value = $this->getAttribute($field);

        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        return is_array($value) && filled($value[$locale] ?? null);
    }

    public function translationStatus(string $locale): string
    {
        $fields = $this->translatable ?? [];

        if ($fields === []) {
            return 'unknown';
        }

        $filled = collect($fields)->filter(fn ($field) => $this->translationExists($field, $locale))->count();

        return match (true) {
            $filled === 0 => 'missing',
            $filled < count($fields) => 'partial',
            default => 'complete',
        };
    }

    public function setTranslation(string $field, string $locale, ?string $value): static
    {
        $current = $this->getAttribute($field);

        if (is_string($current)) {
            $current = json_decode($current, true) ?: [];
        }

        $current = is_array($current) ? $current : [];
        $current[$locale] = $value;

        $this->setAttribute($field, $current);

        return $this;
    }
}
