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
    private static bool $active = false;

    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        // Starting a session sets a cookie, so it cannot happen once anything
        // has been written. The old code simply skipped the start in that case
        // but still reported success: $_SESSION then behaved as a plain array,
        // the CSRF token was regenerated on every request, and every form
        // submission failed verification forever. Data can still be written to
        // the buffer, so clear it and carry on.
        if (PHP_SAPI !== 'cli' && headers_sent($file, $line)) {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            ob_start();
        }

        if (PHP_SAPI !== 'cli') {
            // Secure cookies require HTTPS; behind a TLS-terminating proxy the
            // app sees plain HTTP, so this must follow the request, not the host.
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

            // Scope the cookie to the install directory. A "/" path is fine at
            // a domain root but wrong under /LIVEpro/mobile-app: the browser
            // would send it to unrelated applications on the same host, and
            // any of them starting a session can clobber it. Keep a trailing
            // slash so it behaves as a directory prefix.
            $cookiePath = self::cookiePath();
            session_name('mobistock_session');

            // The name must be known before the cookie is inspected below.
            self::dropShadowedCookie();

            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => $cookiePath,
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => $https,
            ]);

            // On a shared host the default session directory may be shared with
            // other applications too. Keeping our files to ourselves avoids a
            // second app's garbage collector deleting an in-flight session.
            //
            // The directory is created by bootstrap.php, never here: changing
            // the save path at request time is rejected by some SAPI builds
            // (the WebAssembly one aborts the process outright). If the
            // directory is missing we simply use PHP's default.
            $own = \MobiStock\Core\Config::root('/storage/sessions');
            if (is_dir($own) && is_writable($own) && ini_get('session.save_path') !== $own) {
                ini_set('session.save_path', $own);
            }

            if (!@session_start()) {
                // Do not pretend: a session that could not start cannot store
                // the CSRF token, and silent failure here shows up much later
                // as an unexplained 419 on every form.
                error_log('MobiStock: session_start() failed (save_path='
                    . (string) ini_get('session.save_path') . ')');
            }

            // Marks a session this browser actually carried over. Its absence
            // on a POST means the token came from a session that no longer
            // exists, which AuthController reports instead of failing silently.
            self::$active = session_status() === PHP_SESSION_ACTIVE;

            if (self::$active && !isset($_SESSION['_started_at'])) {
                $_SESSION['_started_at'] = time();
            }
        }

        if (PHP_SAPI === 'cli') {
            self::$active = session_status() === PHP_SESSION_ACTIVE;
        }
        self::$started = true;
    }

    /**
     * Cookie scope for this installation: the install directory with a
     * trailing slash, or "/" at a domain root. Exposed so /health can report
     * it — a cookie path that does not match the address bar is the classic
     * cause of "signed in, then immediately logged out".
     */
    public static function cookiePath(): string
    {
        $base = \MobiStock\Core\Request::basePath();
        return $base === '' ? '/' : $base . '/';
    }

    /**
     * Recover from a shadowed session cookie.
     *
     * A cookie scoped to "/" is sent to every path on the host. If this install
     * previously set one — or another PHP app on the same host did — the
     * browser sends both cookies and PHP reads whichever appears FIRST in the
     * header. When that is the stale one, its session file is long gone, the
     * CSRF token cannot match, and sign-in silently bounces back to the form
     * with no explanation. $_COOKIE holds only the winning value, so the
     * duplicate is invisible from PHP except in the raw header.
     *
     * When a duplicate is present we cannot tell which one PHP honoured, so we
     * expire both and start a clean session: a fresh cookie beats a correct
     * diagnosis of an unreadable one. Normal requests (a single cookie) are
     * untouched.
     */
    private static function dropShadowedCookie(): void
    {
        if (PHP_SAPI === 'cli' || headers_sent()) {
            return;
        }

        $name = (string) session_name();
        $header = (string) ($_SERVER['HTTP_COOKIE'] ?? '');
        $seen = 0;

        foreach (explode(';', $header) as $pair) {
            $eq = strpos($pair, '=');
            if ($eq !== false && trim(substr($pair, 0, $eq)) === $name) {
                $seen++;
            }
        }

        if ($seen < 2) {
            return;
        }

        $own = self::cookiePath();

        // Expire every scope the duplicate could have been issued under.
        foreach (array_unique(['/', rtrim($own, '/'), rtrim(dirname($own), '/')]) as $scope) {
            if ($scope === '' || $scope === '.') {
                continue;
            }
            setcookie($name, '', [
                'expires'  => time() - 3600,
                'path'     => $scope === '/' ? '/' : $scope . '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        // And do not resume whichever one PHP picked.
        unset($_COOKIE[$name]);
        session_id('');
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

        // No token issued at all: the session did not survive the round trip,
        // so there is nothing to compare against. authFailed() reports that
        // case separately because the remedy is completely different.
        if (($_SESSION['_csrf'] ?? '') === '') {
            return false;
        }

        $expected = (string) $_SESSION['_csrf'];
        if (is_string($token) && hash_equals($expected, $token)) {
            return true;
        }

        // The session carried a token, but not the one the form submitted. If
        // this browser is presenting several session cookies, PHP may have
        // picked a different one on this request; those duplicates are expired
        // on the next request, after which the form works. Record why, so the
        // banner can say "try again" rather than "expired".
        if (self::hasDuplicateCookie()) {
            $_SESSION['_csrf_shadow'] = true;
        }

        return false;
    }

    /** False when PHP refused to start a session for this request. */
    public static function isActive(): bool
    {
        self::start();
        return self::$active;
    }

    /** True when the browser sent more than one cookie under our session name. */
    public static function hasDuplicateCookie(): bool
    {
        $name = (string) session_name();
        $seen = 0;
        foreach (explode(';', (string) ($_SERVER['HTTP_COOKIE'] ?? '')) as $pair) {
            $eq = strpos($pair, '=');
            if ($eq !== false && trim(substr($pair, 0, $eq)) === $name) {
                $seen++;
            }
        }
        return $seen > 1;
    }

    /** True when this request started a session PHP had no cookie for. */
    public static function isFreshSession(): bool
    {
        self::start();
        return !isset($_SESSION['_started_at']);
    }
}
