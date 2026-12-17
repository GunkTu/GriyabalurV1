<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Key/value settings that apply immediately (not part of the versioned page content). */
class Setting extends Model
{
    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $guarded = [];

    public static function read(string $key, mixed $default = null): mixed
    {
        $row = static::query()->find($key);

        return $row ? json_decode($row->value, true) : $default;
    }

    public static function write(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => json_encode($value, JSON_UNESCAPED_UNICODE)]);
    }
}
