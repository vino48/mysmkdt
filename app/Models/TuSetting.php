<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TuSetting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'label'];

    public static function get(string $key, $default = null): ?string
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, $value): void
    {
        static::where('key', $key)->update(['value' => $value]);
    }

    public static function getGroup(string $group): array
    {
        return static::where('group', $group)->pluck('value', 'key')->toArray();
    }
}
