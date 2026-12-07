<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = Cache::rememberForever('settings', fn () => static::query()->pluck('value', 'key')->all());

        $value = $settings[$key] ?? null;

        if ($value === null) {
            return $default;
        }

        if (is_array($value) && array_key_exists('value', $value) && count($value) === 1) {
            return $value['value'];
        }

        return $value;
    }

    public static function put(string $key, mixed $value, string $group = 'general', string $type = 'text'): self
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            ['value' => ['value' => $value], 'group' => $group, 'type' => $type],
        );

        Cache::forget('settings');

        return $setting;
    }

    public static function allGrouped(): array
    {
        return static::query()->orderBy('group')->orderBy('key')->get()
            ->groupBy('group')
            ->map(fn ($items) => $items->mapWithKeys(fn ($item) => [$item->key => static::get($item->key)])->all())
            ->all();
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('settings'));
        static::deleted(fn () => Cache::forget('settings'));
    }
}
