<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $guarded = [];

    public static function get($key, $default = '')
    {
        return cache()->rememberForever("content_$key", function () use ($key, $default) {
            return optional(static::where('key', $key)->first())->value ?? $default;
        });
    }

    protected static function booted()
    {
        static::saved(fn ($c) => cache()->forget("content_{$c->key}"));
    }
}