<?php
declare(strict_types=1);

namespace MobiStock\Core;

/**
 * Configuration, loaded from .env (or the environment) with sane defaults.
 *
 * Deliberately tiny: one JSON-ish env file, no framework, no Composer
 * requirement. `config/app.php` documents every key.
 */
final class Config
{
    /** @var array<string, mixed> */
    private static array $values = [];
    private static bool $loaded = false;
    private static string $root = '';

    public static function boot(string $root): void
    {
        if (self::$loaded) {
            return;
        }
        self::$root = rtrim($root, '/');
        $env = self::$root . '/.env';
        if (is_file($env)) {
            self::loadEnvFile($env);
        }
        self::$loaded = true;
    }

    public static function root(string $append = ''): string
    {
        return self::$root . ($append !== '' ? '/' . ltrim($append, '/') : '');
    }

    private static function loadEnvFile(string $path): void
    {
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (!str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (strlen($value) >= 2
                && (($value[0] === '"' && str_ends_with($value, '"'))
                    || ($value[0] === "'" && str_ends_with($value, "'")))) {
                $value = substr($value, 1, -1);
            }
            self::$values[$key] = $value;
            if (getenv($key) === false) {
                putenv("$key=$value");
            }
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::$values[$key] ?? getenv($key);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }
        return match (strtolower((string) $value)) {
            'true', '(true)'   => true,
            'false', '(false)' => false,
            'null', '(null)'   => null,
            default            => $value,
        };
    }

    public static function int(string $key, int $default = 0): int
    {
        $value = self::get($key, $default);
        return is_numeric($value) ? (int) $value : $default;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        return (bool) self::get($key, $default);
    }
}
