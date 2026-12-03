<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, $default = null): ?string
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    /**
     * Christmas theme is on from Dec 1 to Jan 6 (Africa/Lagos), unless the
     * christmas_theme_enabled setting is '0'. Setting it to 'force' keeps it on all year.
     */
    public static function christmasActive(): bool
    {
        static $active = null;
        if ($active !== null) return $active;
        try {
            $flag = static::get('christmas_theme_enabled', '1');
        } catch (\Throwable $e) {
            $flag = '1';
        }
        if ($flag === '0') return $active = false;
        if ($flag === 'force') return $active = true;
        $now = now('Africa/Lagos');
        return $active = ($now->month === 12) || ($now->month === 1 && $now->day <= 6);
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
