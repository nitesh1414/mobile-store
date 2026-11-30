<?php
declare(strict_types=1);

namespace MobiStock\Core;

/**
 * Session wrapper: PHP's native session store with hardened cookie flags,
 * plus flash messages and CSRF token handling.
 */
final class Session
{
    private static bool $started = false;

    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            // Secure cookies require HTTPS; behind a TLS-terminating proxy the
            // app sees plain HTTP, so this must follow the request, not the host.
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => $https,
            ]);
            session_name('mobistock_session');
            @session_start();
        }
        self::$started = true;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function regenerate(): void
    {
        self::start();
        if (session_status() === PHP_SESSION_ACTIVE) {
            @session_regenerate_id(true);
        }
    }

    public static function destroy(): void
    {
        self::start();
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            @session_destroy();
        }
        self::$started = false;
    }

    /** Queue a one-shot message shown on the next rendered page. */
    public static function flash(string $type, string $message): void
    {
        self::start();
        $queue = $_SESSION['_flash'] ?? [];
        $queue[] = ['type' => $type, 'message' => $message];
        $_SESSION['_flash'] = $queue;
    }

    /** @return list<array{type:string,message:string}> */
    public static function takeFlash(): array
    {
        self::start();
        $queue = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return is_array($queue) ? $queue : [];
    }

    public static function csrfToken(): string
    {
        self::start();
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['_csrf'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        self::start();
        $expected = (string) ($_SESSION['_csrf'] ?? '');
        return $expected !== '' && is_string($token) && hash_equals($expected, $token);
    }
}
