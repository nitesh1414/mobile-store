<?php
declare(strict_types=1);

namespace MobiStock\Core;

/**
 * Store settings, loaded once per request.
 *
 * Values in the settings table win; the .env file is the fallback so a fresh
 * install still has a store name before anything is saved. Keeping this in one
 * class means the sidebar, the login screen and the printed invoice can never
 * disagree about the shop's name.
 */
final class Settings
{
    /** @var array<string, string>|null */
    private static ?array $values = null;

    /** @return array<string, string> */
    public static function all(): array
    {
        if (self::$values !== null) {
            return self::$values;
        }

        self::$values = [];
        try {
            foreach (Database::select('SELECT `key`, `value` FROM settings') as $row) {
                self::$values[(string) $row['key']] = (string) $row['value'];
            }
        } catch (\Throwable) {
            // No table yet (first boot, or the database is unreachable):
            // fall back to the environment so pages still render.
            self::$values = [];
        }

        return self::$values;
    }

    /** A stored setting, then the env var of the same name upper-cased. */
    public static function get(string $key, string $default = ''): string
    {
        $all = self::all();
        if (isset($all[$key]) && $all[$key] !== '') {
            return $all[$key];
        }

        $env = strtoupper($key);
        $value = Config::get($env);
        if ($value === null || $value === false || $value === '') {
            return $default;
        }
        return is_bool($value) ? ($value ? '1' : '0') : (string) $value;
    }

    /** The shop name, which every screen uses. */
    public static function storeName(): string
    {
        return self::get('store_name', 'MobiStock');
    }

    /** Reset the cache (used after saving settings within the same request). */
    public static function reset(): void
    {
        self::$values = null;
    }
}
