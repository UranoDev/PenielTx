<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /**
     * Get or set setting values.
     *
     * @param  string|array|null  $key
     * @param  mixed  $default
     * @return mixed|Setting
     */
    function setting($key = null, $default = null)
    {
        if (is_null($key)) {
            return app(Setting::class);
        }

        if (is_array($key)) {
            Setting::set($key);

            return null;
        }

        return Setting::get($key, $default);
    }
}
