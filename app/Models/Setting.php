<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;

/**
 * A value edited in Admin > Settings. The key is a path under config('shop'), such as
 * "site.phone" or "home.features", and the saved value replaces the default there.
 */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    public const CACHE_KEY = 'shop.settings';

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['value' => 'json'];
    }

    /**
     * All saved values keyed by path. Empty until the settings table exists.
     *
     * @return array<string, mixed>
     */
    public static function overrides(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn (): array => self::query()->pluck('value', 'key')->all());
        } catch (QueryException) {
            return [];
        }
    }

    /**
     * Copy the saved values over the defaults in config('shop').
     */
    public static function applyToConfig(): void
    {
        foreach (self::overrides() as $key => $value) {
            config(['shop.'.$key => $value]);
        }
    }

    /**
     * @param  array<string, mixed>  $values  Values keyed by path, e.g. ['site.phone' => '+91 98...'].
     */
    public static function store(array $values): void
    {
        foreach ($values as $key => $value) {
            self::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget(self::CACHE_KEY);
        self::applyToConfig();
    }
}
