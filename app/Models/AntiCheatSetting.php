<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntiCheatSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * @param  array<string, mixed>  $defaults
     * @return array<string, mixed>
     */
    public static function allWithDefaults(array $defaults): array
    {
        $stored = static::query()->pluck('value', 'key')->all();
        $result = $defaults;

        foreach ($defaults as $key => $default) {
            if (array_key_exists($key, $stored)) {
                $result[$key] = static::castValue($stored[$key], $default);
            }
        }

        return $result;
    }

    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(
                ['key' => $key],
                ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value],
            );
        }
    }

    protected static function castValue(mixed $value, mixed $default): mixed
    {
        if (is_bool($default)) {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        if (is_int($default)) {
            return (int) $value;
        }

        return $value;
    }
}
