<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group', 'name', 'description'];

    /**
     * Cast the setting value to its correct php type.
     */
    public function castValue()
    {
        if (is_null($this->value)) {
            return null;
        }

        return match ($this->type) {
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $this->value,
            'json' => json_decode($this->value, true),
            default => $this->value,
        };
    }

    /**
     * Get a setting value by key, with permanent caching.
     */
    public static function get(string $key, $default = null)
    {
        return Cache::rememberForever("settings.{$key}", function () use ($key, $default) {
            $setting = self::where('key', $key)->first();

            return $setting ? $setting->castValue() : $default;
        });
    }

    /**
     * Set/update a setting value by key, and clear its cache.
     */
    public static function set($key, $value = null): void
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                self::set($k, $v);
            }

            return;
        }

        $setting = self::where('key', $key)->first();

        $formattedValue = is_array($value) ? json_encode($value) : $value;

        if ($setting) {
            $setting->value = $formattedValue;
            $setting->save();
        } else {
            self::create([
                'key' => $key,
                'value' => $formattedValue,
                'type' => is_array($value) ? 'json' : (is_bool($value) ? 'boolean' : 'string'),
                'group' => 'general',
            ]);
        }

        Cache::forget("settings.{$key}");
    }
}
