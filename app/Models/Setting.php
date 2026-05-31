<?php

namespace App\Models;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get($key, $default = null)
{
    try {
        $settings = app('settings');
    } catch (\Exception $e) {
        $settings = [];
    }

    return $settings[$key] ?? $default ?? 'light';
}

    public static function set($key, $value)
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget('settings');

        return $setting;
    }
}
