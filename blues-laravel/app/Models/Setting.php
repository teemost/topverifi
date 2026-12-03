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

    /** Christmas discount percent (default 10) while the Christmas theme is active, else 0. */
    public static function christmasDiscountPercent(): float
    {
        if (!static::christmasActive()) return 0.0;
        try {
            if (static::get('christmas_discount_enabled', '1') === '0') return 0.0;
            $pct = (float) static::get('christmas_discount_percent', '10');
        } catch (\Throwable $e) {
            $pct = 10.0;
        }
        return max(0.0, min(90.0, $pct));
    }

    /** Apply the Christmas discount to a price. */
    public static function xmasPrice($amount): float
    {
        $pct = static::christmasDiscountPercent();
        return round((float) $amount * (1 - $pct / 100), 2);
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
