<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const CACHE_KEY = 'sampein.settings.all';

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => self::clearCache());
        static::deleted(fn () => self::clearCache());
    }

    /**
     * @return array<string, mixed>
     */
    public static function allCached(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addHours(6), function (): array {
            return self::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = self::allCached();

        return $settings[$key] ?? $default;
    }

    public static function getBool(string $key, bool $default = false): bool
    {
        $value = self::getValue($key);
        if ($value === null) {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    public static function getInt(string $key, int $default = 0): int
    {
        $value = self::getValue($key);
        if ($value === null || $value === '') {
            return $default;
        }

        return (int) $value;
    }

    public static function setValue(string $key, mixed $value, ?string $type = null, ?string $group = null, ?string $label = null): self
    {
        $storedValue = is_bool($value) ? ($value ? '1' : '0') : ($value !== null ? (string) $value : null);

        $attributes = ['value' => $storedValue];
        if ($type !== null) {
            $attributes['type'] = $type;
        }
        if ($group !== null) {
            $attributes['group'] = $group;
        }
        if ($label !== null) {
            $attributes['label'] = $label;
        }

        return self::query()->updateOrCreate(['key' => $key], $attributes);
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
