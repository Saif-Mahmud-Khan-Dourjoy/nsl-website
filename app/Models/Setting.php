<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Key/value site copy edited in the admin. Read with Setting::lookup('tech.text', $default):
 * all settings are loaded with one query per request, and a missing or empty key gives $default.
 */
class Setting extends Model
{
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['key', 'value'];

    // Container key for this request's loaded settings (a fresh app, so a fresh copy, per request and test).
    private const LOADED = 'settings.loaded';

    public static function lookup(string $key, ?string $default = null): ?string
    {
        if (! app()->bound(self::LOADED)) {
            app()->instance(self::LOADED, static::query()->pluck('value', 'key')->all());
        }

        $value = app(self::LOADED)[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    /** @param array<string, string|null> $values */
    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        app()->forgetInstance(self::LOADED);
    }
}
