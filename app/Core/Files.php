<?php
declare(strict_types=1);

namespace MobiStock\Core;

use RuntimeException;

/**
 * Filesystem access for the running application.
 *
 * On a normal server this is just file_get_contents()/file_put_contents().
 * Under the WebAssembly runtime used for local development the repository is
 * mirrored into the PHP virtual filesystem instead of being memory-mapped, so
 * the adapter path can be supplied through APP_FS_ROOT.
 *
 * Application code never guesses: it asks this class.
 */
final class Files
{
    private static ?string $root = null;

    public static function root(): string
    {
        if (self::$root !== null) {
            return self::$root;
        }

        $candidate = (string) Config::get('APP_FS_ROOT', '');
        if ($candidate !== '' && is_dir($candidate)) {
            self::$root = rtrim($candidate, '/');
            return self::$root;
        }

        // Fall back to the nearest usable ancestor of the app directory.
        $dir = Config::root();
        $probe = $dir . '/app';
        if (is_dir($probe)) {
            self::$root = $dir;
            return self::$root;
        }

        foreach (['/workspace', '/app', '/var/www/html'] as $guess) {
            if (is_dir($guess . '/app')) {
                self::$root = $guess;
                return self::$root;
            }
        }

        self::$root = $dir;
        return self::$root;
    }

    public static function path(string $relative): string
    {
        return self::root() . '/' . ltrim($relative, '/');
    }

    public static function exists(string $relative): bool
    {
        return is_file(self::path($relative));
    }

    public static function get(string $relative): string
    {
        $file = self::path($relative);
        $contents = @file_get_contents($file);
        if ($contents === false) {
            throw new RuntimeException('Cannot read ' . $relative . ' (looked at ' . $file . ')');
        }
        return $contents;
    }

    public static function put(string $relative, string $contents): void
    {
        $file = self::path($relative);
        $dir = dirname($file);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('Cannot create directory ' . $dir);
        }
        if (@file_put_contents($file, $contents) === false) {
            throw new RuntimeException('Cannot write ' . $relative);
        }
    }
}
