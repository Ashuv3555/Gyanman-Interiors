<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['group', 'key', 'value'];

    public static function cacheKey(): string
    {
        return 'site_settings_all';
    }

    /**
     * Get all settings as a nested [group][key] => value array (cached).
     */
    public static function allGrouped(): array
    {
        return Cache::rememberForever(static::cacheKey(), function () {
            $settings = [];
            foreach (static::all() as $setting) {
                $decoded = json_decode($setting->value, true);
                $settings[$setting->group][$setting->key] = (json_last_error() === JSON_ERROR_NONE && !is_scalar($decoded))
                    ? $decoded
                    : $setting->value;
            }
            return $settings;
        });
    }

    public static function get(string $group, string $key, $default = null)
    {
        $all = static::allGrouped();
        return $all[$group][$key] ?? $default;
    }

    public static function set(string $group, string $key, $value): void
    {
        $encoded = is_array($value) ? json_encode($value) : $value;
        static::updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['value' => $encoded]
        );
        static::flushCache();
    }

    public static function flushCache(): void
    {
        Cache::forget(static::cacheKey());
    }
}
