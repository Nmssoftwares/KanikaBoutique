<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $guarded = [];

    public static function get(string $key, string $default = ''): string
    {
        $value = static::where('key', $key)->value('value');

        return $value === null ? $default : $value;
    }
}