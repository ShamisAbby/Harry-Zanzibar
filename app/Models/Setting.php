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
     * Read a setting value, cached for 1 hour. Falls back to $default when
     * the key doesn't exist yet.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember('setting_'.$key, 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();

            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Write a setting value and immediately bust its cache entry so the next
     * get() call (e.g. right after an admin saves a form) reads fresh data.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget('setting_'.$key);
    }
}
