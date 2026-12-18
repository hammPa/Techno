<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Ambil nilai setting mentah.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever(self::cacheKey($key), function () use ($key, $default) {
            $setting = static::query()->where('key', $key)->first();

            return $setting?->value ?? $default;
        });
    }

    /**
     * Simpan nilai setting mentah.
     */
    public static function set(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget(self::cacheKey($key));
    }

    /**
     * Ambil setting yang disimpan sebagai JSON.
     */
    public static function getJson(string $key, array $default = []): array
    {
        $value = static::get($key);

        if (blank($value)) {
            return $default;
        }

        $decoded = json_decode((string) $value, true);

        return is_array($decoded) ? $decoded : $default;
    }

    /**
     * Simpan setting sebagai JSON.
     */
    public static function setJson(string $key, array $value): void
    {
        static::set($key, json_encode(array_values($value), JSON_UNESCAPED_UNICODE));
    }

    protected static function cacheKey(string $key): string
    {
        return 'setting.'.$key;
    }
}
